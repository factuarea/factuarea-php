<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Client;

use Brick\DateTime\LocalDate;
use Closure;
use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Request\RequestOverrides;
use Factuarea\Sdk\Custom\Request\RequestOverridesClient;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Components\Security;
use Factuarea\Sdk\Models\Errors\ErrorThrowable;
use Factuarea\Sdk\Models\Operations;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * Documents above the plan limit, seat prices by tier and the welcome discount of
 * a managed account, as they travel and as they are read. It also pins what the
 * overlays keep working: the calls published before these fields existed.
 * Mocked Guzzle transport, as in {@see HttpBehaviourTest}: no real network.
 */
final class SeatPricingAndDocumentOverageTest extends TestCase
{
    private const ACCOUNT = '01931b3e-7c4a-7f2e-9a8b-4d6e7f8a9b0a';

    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    private const RESOURCE = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a02';

    private const THRESHOLD_EVENT = 'account.document_quota_threshold_crossed';

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    private function sdkWith(Response $response): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create(new MockHandler([$response]));
        $stack->push(Middleware::history($this->history));

        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_live_secret123'))
            ->setClient(new RequestOverridesClient(new IdempotencyClient(new Client(['handler' => $stack]))))
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    /** @param  array<string, mixed>  $data */
    private static function data(array $data, int $status = 200): Response
    {
        return new Response($status, ['Content-Type' => 'application/json'], (string) json_encode(['data' => $data]));
    }

    /**
     * Performs a call against a rejection, for the cases where only the outgoing
     * request matters.
     *
     * @param  Closure(Factuarea): mixed  $call
     */
    private function sent(Closure $call): RequestInterface
    {
        $sdk = $this->sdkWith(new Response(422, ['Content-Type' => 'application/json'], (string) json_encode(['error' => [
            'type' => 'invalid_request_error',
            'code' => 'parameter_invalid',
            'message' => 'Rejected.',
            'request_id' => 'req_abc123',
        ]])));

        try {
            $call($sdk);
            $this->fail('Expected a typed ErrorThrowable.');
        } catch (ErrorThrowable) {
        }

        $this->assertCount(1, $this->history);

        return $this->history[0]['request'];
    }

    public function test_the_document_overage_of_the_account_is_read(): void
    {
        $sdk = $this->sdkWith(self::data([
            'object' => 'account_document_overage',
            'mode' => 'billable',
            'reason' => null,
            'units' => 40,
            'billed_units' => 0,
            'accrued_amount' => '2.80',
            'next_settlement_on' => '2027-03-31',
            'companies' => [[
                'id' => self::COMPANY,
                'tax_id' => 'B12345674',
                'name' => 'Asesoría Turia SL',
                'plan' => 'empresario',
                'window' => ['start' => '2026-05-15', 'end' => '2027-05-14'],
                'used' => 6040,
                'limit' => 6000,
                'units' => 40,
                'billed_units' => 0,
                'unit_amount' => '0.07',
                'accrued_amount' => '2.80',
                'mode' => 'billable',
                'reason' => null,
            ]],
        ]));

        $overage = $sdk->account->publicApiV1AccountDocumentOverage(self::ACCOUNT)->object?->data;

        $request = $this->history[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/v1/accounts/'.self::ACCOUNT.'/document-overage', $request->getUri()->getPath());
        $this->assertSame('', $request->getUri()->getQuery());

        $this->assertNotNull($overage);
        $this->assertSame(Components\AccountDocumentOverageMode::Billable, $overage->mode);
        $this->assertNull($overage->reason);
        $this->assertSame('2.80', $overage->accruedAmount);
        $this->assertSame('2027-03-31', (string) $overage->nextSettlementOn);

        $company = $overage->companies[0];
        $this->assertSame([6040, 6000, 40], [$company->used, $company->limit, $company->units]);
        $this->assertSame('0.07', $company->unitAmount);
        $this->assertSame('2027-05-14', (string) $company->window->end);
    }

    public function test_an_overage_that_is_not_charged_says_why(): void
    {
        $sdk = $this->sdkWith(self::data([
            'object' => 'account_document_overage',
            'mode' => 'off',
            'reason' => 'mode_off',
            'units' => 0,
            'billed_units' => 0,
            'accrued_amount' => null,
            'next_settlement_on' => null,
            'companies' => [],
        ]));

        $overage = $sdk->account->publicApiV1AccountDocumentOverage(self::ACCOUNT)->object?->data;

        $this->assertSame(Components\AccountDocumentOverageMode::Off, $overage?->mode);
        $this->assertSame(Components\AccountDocumentOverageReason::ModeOff, $overage->reason);
        $this->assertNull($overage->accruedAmount);
        $this->assertNull($overage->nextSettlementOn);
    }

    public function test_the_seats_carry_their_price_by_tier(): void
    {
        $sdk = $this->sdkWith(self::data([
            'object' => 'additional_nif_seats',
            'subscribed' => true,
            'quantity' => 6,
            'seats_billable' => true,
            'max_additional_nifs' => null,
            'seats' => [
                'contracted' => 6,
                'occupied' => 5,
                'free' => 1,
                'agreed_minimum' => 0,
                'agreed_minimum_ends_at' => null,
                'reducible_to' => 0,
                'enforced' => true,
                'pending_reduction' => null,
            ],
            'pricing' => [
                'model' => 'graduated',
                'interval' => 'month',
                'currency' => 'EUR',
                'tiers' => [
                    ['from' => 1, 'to' => 5, 'unit_amount_cents' => 1500],
                    ['from' => 6, 'to' => null, 'unit_amount_cents' => 1200],
                ],
                'marginal_unit_amount_cents' => 1200,
                'tier_breakdown' => [
                    ['from' => 1, 'to' => 5, 'units' => 5, 'unit_amount_cents' => 1500, 'subtotal_cents' => 7500],
                    ['from' => 6, 'to' => 6, 'units' => 1, 'unit_amount_cents' => 1200, 'subtotal_cents' => 1200],
                ],
            ],
        ]));

        $pricing = $sdk->additionalNifSeats->publicApiV1AdditionalNifSeatsStatus(self::ACCOUNT)->object?->data->pricing;

        $this->assertNotNull($pricing);
        $this->assertSame(Components\Model::Graduated, $pricing->model);
        $this->assertSame([5, null], array_map(static fn (Components\Tier $tier): ?int => $tier->to, $pricing->tiers));
        $this->assertSame(1200, $pricing->marginalUnitAmountCents);
        $this->assertSame(
            [7500, 1200],
            array_map(static fn (Components\AdditionalNifTierBreakdownRow $row): int => $row->subtotalCents, $pricing->tierBreakdown),
        );
    }

    public function test_the_provisioning_preview_carries_the_pricing_model_and_the_welcome_discount(): void
    {
        $sdk = $this->sdkWith(self::data([
            'object' => 'managed_account_provisioning_preview',
            'amount_cents' => 300,
            'tax_amount_cents' => 63,
            'total_cents' => 363,
            'tax_rate' => 21,
            'currency' => 'eur',
            'next_invoice_date' => '2026-11-01T00:00:00+00:00',
            'unit_amount_cents' => 1200,
            'is_first_seat' => false,
            'recurring_quantity' => 6,
            'recurring_base_cents' => 8100,
            'recurring_total_cents' => 9801,
            'requires_payment_method' => false,
            'requires_active_plan' => false,
            'included_in_trial' => false,
            'already_covered' => false,
            'zero_reason' => null,
            'pricing_model' => 'graduated',
            'welcome_offer' => [
                'percent_off' => 50,
                'months' => 2,
                'ends_on' => null,
                'monthly_amount_cents' => 600,
                'full_price_from' => '2026-11-27',
            ],
            'account_monthly_amount_cents' => 1200,
            'additional_nif_next_cents' => 1200,
        ]));

        // The version keeps its place; the new filter goes after it.
        $preview = $sdk->managedAccounts->publicApiV1ManagedAccountsProvisioningPreview(
            Operations\PublicApiV1ManagedAccountsProvisioningPreviewPlan::Empresario,
            LocalDate::parse('2026-10-01'),
            taxId: 'B12345674',
        )->object?->data;

        $request = $this->history[0]['request'];
        $this->assertSame('plan=empresario&tax_id=B12345674', $request->getUri()->getQuery());
        $this->assertSame('2026-10-01', $request->getHeaderLine('Factuarea-Version'));

        $this->assertSame(1200, $preview?->unitAmountCents);
        $this->assertSame(Components\ManagedAccountProvisioningPreviewPricingModel::Graduated, $preview->pricingModel);
        $this->assertSame(600, $preview->welcomeOffer?->monthlyAmountCents);
        $this->assertSame('2026-11-27', (string) $preview->welcomeOffer->fullPriceFrom);
        $this->assertSame(1200, $preview->additionalNifNextCents);
    }

    public function test_an_omitted_tax_id_does_not_travel(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->managedAccounts->publicApiV1ManagedAccountsProvisioningPreview(
            Operations\PublicApiV1ManagedAccountsProvisioningPreviewPlan::Empresario,
        ));

        $this->assertSame('plan=empresario', $request->getUri()->getQuery());
    }

    public function test_the_statistics_of_the_automations_are_read(): void
    {
        $sdk = $this->sdkWith(self::data([
            'object' => 'automation_stats',
            'from' => '2026-03-01',
            'to' => '2026-03-02',
            'days' => 2,
            'totals' => ['ok' => 27, 'failed' => 2],
            'by_day' => [
                ['date' => '2026-03-01', 'ok' => 12, 'failed' => 0],
                ['date' => '2026-03-02', 'ok' => 15, 'failed' => 2],
            ],
            'by_rule' => [['rule_id' => self::RESOURCE, 'name' => null, 'ok' => 27, 'failed' => 2]],
        ]));

        $stats = $sdk->automations->stats->publicApiV1AutomationsStatsShow(self::COMPANY, days: 2)->object?->data;

        $uri = $this->history[0]['request']->getUri();
        $this->assertSame('/v1/companies/'.self::COMPANY.'/automations/stats', $uri->getPath());
        $this->assertSame('days=2', $uri->getQuery());
        $this->assertSame([27, 2], [$stats?->totals->ok, $stats?->totals->failed]);
        $this->assertSame('2026-03-02', (string) $stats?->byDay[1]->date);
        $this->assertNull($stats?->byRule[0]->name);
    }

    public function test_the_threshold_event_is_a_known_value(): void
    {
        foreach ([
            Components\AccountEventType::class,
            Components\CreateAccountWebhookV1RequestEnabledEvent::class,
            Components\UpdateAccountWebhookV1RequestEnabledEvent::class,
            Components\SendAccountWebhookTestV1RequestType::class,
        ] as $enumeration) {
            $this->assertNotNull($enumeration::tryFrom(self::THRESHOLD_EVENT), $enumeration);
        }
    }

    public function test_the_calling_credential_is_read_with_the_security_of_the_client(): void
    {
        $sdk = $this->sdkWith(new Response(401, ['Content-Type' => 'application/json'], (string) json_encode(['error' => [
            'type' => 'authentication_error',
            'code' => 'invalid_api_key',
            'message' => 'Rejected.',
            'request_id' => 'req_abc123',
        ]])));

        try {
            $sdk->account->publicApiV1AccountShow();
            $this->fail('Expected a typed ErrorThrowable.');
        } catch (ErrorThrowable) {
        }

        $request = $this->history[0]['request'];
        $this->assertSame('/v1/me', $request->getUri()->getPath());
        $this->assertSame('Bearer fact_live_secret123', $request->getHeaderLine('Authorization'));
    }

    public function test_the_contact_counters_keep_the_company_and_the_version_first(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->contacts->publicApiV1ContactsStats(
            self::COMPANY,
            LocalDate::parse('2026-10-01'),
        ));

        $this->assertSame('/v1/companies/'.self::COMPANY.'/contacts/stats', $request->getUri()->getPath());
        $this->assertSame('', $request->getUri()->getQuery());
    }

    public function test_creating_a_contact_answers_a_business_contact_with_its_duplicates(): void
    {
        $contact = [
            'id' => self::RESOURCE,
            'object' => 'contact',
            'kind' => 'company',
            'name' => 'Talleres Benimaclet SL',
            'address' => array_fill_keys(
                ['line1', 'line2', 'number', 'floor', 'door', 'staircase', 'city', 'province', 'postal_code'],
                null,
            ) + ['country' => 'ES'],
            'billing_emails' => [],
            'tags' => [],
            'accumulate_347' => true,
            'roles' => [],
            'bank_accounts' => [],
            'financial_summary' => [
                'sales' => ['invoiced_amount' => '0.00', 'collected_amount' => '0.00', 'receivable_amount' => '0.00', 'currency' => 'EUR'],
                'purchases' => ['purchased_amount' => '0.00', 'paid_amount' => '0.00', 'payable_amount' => '0.00', 'currency' => 'EUR'],
            ],
            'is_archived' => false,
            'created_at' => '2026-12-01T10:00:00+00:00',
            'updated_at' => '2026-12-01T10:00:00+00:00',
        ] + array_fill_keys([
            'business_name', 'commercial_name', 'tax_id', 'vat_id', 'alternative_id', 'delivery_address',
            'contact_person', 'email', 'phone', 'mobile', 'fax', 'website', 'coordinates', 'notes', 'metadata',
            'external_id', 'customer_profile', 'supplier_profile', 'latest_activity', 'logo', 'archived_at',
        ], null);

        $created = $this->sdkWith(self::data([...$contact, 'duplicate_candidates' => [[
            'id' => self::COMPANY,
            'name' => 'Talleres Benimaclet',
            'reasons' => ['similar_name'],
            'strength' => 'weak',
            'matched_person_id' => null,
        ]]], 201))->contacts->publicApiV1ContactsCreate(
            new Components\CreateBusinessContactV1Request(
                kind: Components\CreateBusinessContactV1RequestKind::Company,
                roles: [],
                name: 'Talleres Benimaclet SL',
            ),
            self::COMPANY,
        )->twoHundredAndOneApplicationJsonObject?->data;

        $this->assertInstanceOf(Components\BusinessContact::class, $created);
        $this->assertSame(Components\Strength::Weak, $created->duplicateCandidates[0]->strength ?? null);

        $read = $this->sdkWith(self::data($contact))->contacts
            ->publicApiV1ContactsShow(self::COMPANY, self::RESOURCE)->object?->data;

        $this->assertInstanceOf(Components\BusinessContact::class, $read);
        $this->assertNull($read->duplicateCandidates);
    }

    public function test_updating_a_quote_omits_the_client_unless_it_is_cleared(): void
    {
        $update = static fn (Factuarea $sdk) => $sdk->quotes->publicApiV1QuotesUpdate(
            new Operations\PublicApiV1QuotesUpdateRequest(
                company: self::COMPANY,
                quote: self::RESOURCE,
                body: new Components\UpdateQuoteRequest(notes: 'Precios revisados'),
            ),
        );

        $this->assertSame('{"notes":"Precios revisados"}', (string) $this->sent($update)->getBody());

        $cleared = $this->sent(static fn (Factuarea $sdk) => RequestOverrides::run(
            static fn () => $update($sdk),
            clear: ['client_id'],
        ));
        $this->assertEqualsCanonicalizing(
            ['notes' => 'Precios revisados', 'client_id' => null],
            json_decode((string) $cleared->getBody(), true),
        );
    }
}

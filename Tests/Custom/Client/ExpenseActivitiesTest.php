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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;

/**
 * The activities of a company and what an expense says about them: its activity
 * or that it is shared, the deducted share of the VAT of each line, the filters
 * of the list and the rejections. Mocked Guzzle transport, as in
 * {@see HttpBehaviourTest}: no real network.
 */
final class ExpenseActivitiesTest extends TestCase
{
    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    private const EXPENSE = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a07';

    private const ACTIVITY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7fa901';

    private const COMPANY_PATH = '/v1/companies/'.self::COMPANY;

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /** Client assembled as {@see \Factuarea\Sdk\Custom\FactuareaClient} does, over the mocked transport. */
    private function sdkWith(int $status, array $body): Factuarea
    {
        $this->history = [];
        $response = new Response($status, ['Content-Type' => 'application/json'], (string) json_encode($body));
        $stack = HandlerStack::create(new MockHandler([$response]));
        $stack->push(Middleware::history($this->history));

        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_secret123'))
            ->setClient(new RequestOverridesClient(new IdempotencyClient(new Client(['handler' => $stack]))))
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    /**
     * Performs a call the API rejects and returns the typed error.
     *
     * @param  Closure(Factuarea): mixed  $call
     * @param  array<string, mixed>  $error
     */
    private function rejected(Closure $call, array $error = []): Components\Error2
    {
        $sdk = $this->sdkWith(422, ['error' => $error + [
            'type' => 'invalid_request_error',
            'code' => 'parameter_invalid',
            'message' => 'Rejected.',
            'request_id' => 'req_abc123',
        ]]);

        try {
            $call($sdk);
        } catch (ErrorThrowable $e) {
            $this->assertCount(1, $this->history);

            return $e->container->error;
        }

        $this->fail('Expected a typed ErrorThrowable.');
    }

    /** @return array<string, mixed> */
    private function sentBody(): array
    {
        return json_decode((string) $this->history[0]['request']->getBody(), true, flags: JSON_THROW_ON_ERROR);
    }

    /** @return array<string, mixed> */
    private static function line(?int $share, bool $deductible): array
    {
        return [
            'object' => 'purchase_invoice_line',
            'description' => 'Phone line',
            'additional_description' => null,
            'quantity' => 1,
            'unit_price' => '100.0000',
            'tax_rate' => 21,
            'retention_rate' => 0,
            'surcharge_rate' => 0,
            'subtotal' => '100.00',
            'taxes' => '21.00',
            'retention_amount' => '0.00',
            'surcharge_amount' => '0.00',
            'vat_deductible' => $deductible,
            'vat_deductible_percentage' => $share,
            'total' => '121.00',
            'product' => null,
            'variant' => null,
            'presentation' => null,
            'supplier_offer_id' => null,
            'item_kind' => null,
            'commercial_unit_code' => null,
            'base_unit_code' => null,
            'conversion_factor' => null,
            'base_quantity' => null,
            'price_source' => null,
            'price_unit_code' => null,
            'configuration' => null,
            'options' => [],
            'price_semantics' => null,
            'price_adjustment_total' => null,
            'option_adjustments_absorbed' => null,
            'fixed_asset' => null,
        ];
    }

    /** @return array<string, mixed> */
    private static function sharedExpense(): array
    {
        return [
            'id' => self::EXPENSE,
            'object' => 'purchase_invoice',
            'external_invoice_number' => 'F-2026-031',
            'is_simplified' => false,
            'external_id' => null,
            'internal_code' => null,
            'supplier' => null,
            'status' => 'pending',
            'issued_on' => '2026-03-02',
            'received_on' => null,
            'due_on' => null,
            'subtotal' => '200.00',
            'taxes_total' => '42.00',
            'total_vat' => '42.00',
            'total_retention' => '0.00',
            'total_surcharge' => '0.00',
            'total' => '242.00',
            'currency' => 'EUR',
            'paid_amount' => '0.00',
            'pending_amount' => '242.00',
            'payment_status' => 'pending',
            'paid_recorded_at' => null,
            'paid_date' => null,
            'payment_method' => null,
            'payment_terms_days' => null,
            'bank_account' => null,
            'expense_account' => null,
            'expense_category_id' => null,
            'activity_id' => null,
            'is_common_expense' => true,
            'common_vat_percentage' => 80,
            'deductible_percentage' => 100,
            'operation_class' => 'corriente',
            'operation_class_source' => null,
            'exclude_347' => false,
            'tax_period' => null,
            'is_reverse_charge' => false,
            'tags' => [],
            'custom_fields' => [],
            'internal_notes' => null,
            'attachment' => null,
            'lines' => [self::line(80, true), self::line(null, true)],
            'metadata' => ['source' => 'erp'],
            'notes' => null,
            'created_at' => '2026-03-02T10:00:00Z',
            'updated_at' => '2026-03-02T10:00:00Z',
            'purchase_order_id' => null,
            'purchase_order_number' => null,
            'match_status' => 'not_applicable',
            'purchase_scan_id' => null,
            'documented_without_invoice' => false,
            'source_document' => null,
        ];
    }

    public function test_the_activities_of_a_company_are_read_with_the_archived_ones(): void
    {
        $activity = [
            'id' => self::ACTIVITY,
            'object' => 'company_activity',
            'name' => 'Photo studio',
            'iae_epigraph' => '973.1',
            'activity_type' => 'empresarial',
            'vat_deduction' => 'full',
            'is_main' => true,
            'archived_at' => null,
        ];
        $sdk = $this->sdkWith(200, ['data' => [
            $activity,
            ['name' => 'Music lessons', 'iae_epigraph' => null, 'activity_type' => 'profesional', 'vat_deduction' => 'none', 'is_main' => false, 'archived_at' => '2026-10-31T09:15:00+01:00'] + $activity,
        ]]);

        $activities = $sdk->companyActivities->publicApiV1CompanyActivitiesList(self::COMPANY)->object->data ?? [];

        $request = $this->history[0]['request'];
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame(self::COMPANY_PATH.'/activities', $request->getUri()->getPath());

        $this->assertCount(2, $activities);
        $this->assertSame(self::ACTIVITY, $activities[0]->id);
        $this->assertSame('973.1', $activities[0]->iaeEpigraph);
        $this->assertSame('empresarial', $activities[0]->activityType->value);
        $this->assertSame('full', $activities[0]->vatDeduction->value);
        $this->assertTrue($activities[0]->isMain);
        $this->assertNull($activities[0]->archivedAt);
        $this->assertNull($activities[1]->iaeEpigraph);
        $this->assertSame('none', $activities[1]->vatDeduction->value);
        $this->assertSame('2026-10-31', $activities[1]->archivedAt?->format('Y-m-d'));
    }

    public function test_a_shared_expense_is_read_with_the_deducted_share_of_each_line(): void
    {
        $sdk = $this->sdkWith(200, ['data' => self::sharedExpense()]);

        $expense = $sdk->purchaseInvoices->publicApiV1PurchaseInvoicesShow(self::COMPANY, self::EXPENSE)->object?->data;

        $this->assertNull($expense?->activityId);
        $this->assertTrue($expense?->isCommonExpense);
        $this->assertSame(80, $expense?->commonVatPercentage);
        $this->assertSame(80.0, $expense?->lines[0]->vatDeductiblePercentage);
        // `null` is not 100: nobody stated a share for this line.
        $this->assertNull($expense?->lines[1]->vatDeductiblePercentage);
        $this->assertTrue($expense?->lines[1]->vatDeductible);
    }

    public function test_an_expense_is_created_with_its_activity_and_the_share_of_a_line(): void
    {
        $this->rejected(static fn (Factuarea $sdk) => $sdk->purchaseInvoices->publicApiV1PurchaseInvoicesCreate(
            new Components\CreatePurchaseInvoiceRequest(
                externalInvoiceNumber: 'F-2026-031',
                issuedOn: LocalDate::parse('2026-03-02'),
                lines: [
                    new Components\CreatePurchaseInvoiceRequestLine(quantity: 1, taxRate: 21, unitPrice: 100, vatDeductiblePercentage: 62.5),
                    new Components\CreatePurchaseInvoiceRequestLine(quantity: 1, taxRate: 21, unitPrice: 50),
                ],
                activityId: self::ACTIVITY,
            ),
            self::COMPANY,
        ));

        $body = $this->sentBody();
        $this->assertSame(self::ACTIVITY, $body['activity_id']);
        $this->assertArrayNotHasKey('is_common_expense', $body);
        $this->assertSame(62.5, $body['lines'][0]['vat_deductible_percentage']);
        // Left out, so the activity of the expense proposes it.
        $this->assertArrayNotHasKey('vat_deductible_percentage', $body['lines'][1]);
        $this->assertArrayNotHasKey('vat_deductible', $body['lines'][1]);
    }

    public function test_removing_the_activity_of_an_expense_sends_an_explicit_null(): void
    {
        $this->rejected(static fn (Factuarea $sdk) => RequestOverrides::run(
            static fn () => $sdk->purchaseInvoices->publicApiV1PurchaseInvoicesUpdate(
                new Operations\PublicApiV1PurchaseInvoicesUpdateRequest(
                    company: self::COMPANY,
                    purchaseInvoice: self::EXPENSE,
                    body: new Components\UpdatePurchaseInvoiceRequest(notes: 'Phone line'),
                ),
            ),
            clear: ['activity_id'],
        ));

        $this->assertSame('PATCH', $this->history[0]['request']->getMethod());
        $this->assertJsonStringEqualsJsonString('{"notes":"Phone line","activity_id":null}', (string) $this->history[0]['request']->getBody());
    }

    /**
     * @return array<string, array{array<string, mixed>, array<string, string>}>
     */
    public static function filters(): array
    {
        return [
            'of an activity' => [['activityId' => self::ACTIVITY], ['activity_id' => self::ACTIVITY]],
            'of no activity' => [['activityId' => 'none'], ['activity_id' => 'none']],
            'shared' => [['isCommonExpense' => true], ['is_common_expense' => 'true']],
            'not shared' => [['isCommonExpense' => false], ['is_common_expense' => 'false']],
        ];
    }

    /**
     * @param  array<string, mixed>  $arguments
     * @param  array<string, string>  $expected
     */
    #[DataProvider('filters')]
    public function test_the_list_of_expenses_is_filtered_by_activity(array $arguments, array $expected): void
    {
        $this->rejected(static fn (Factuarea $sdk) => $sdk->purchaseInvoices->publicApiV1PurchaseInvoicesList(
            new Operations\PublicApiV1PurchaseInvoicesListRequest(...['company' => self::COMPANY, ...$arguments]),
        ));

        parse_str($this->history[0]['request']->getUri()->getQuery(), $query);
        unset($query['limit']);
        $this->assertSame($expected, $query);
    }

    /**
     * @return array<string, array{array<string, mixed>}>
     */
    public static function rejections(): array
    {
        return [
            'the year has no shared percentage' => [['code' => 'common_vat_percentage_required', 'param' => 'is_common_expense']],
            'a line contradicts itself' => [['code' => 'vat_deductibility_conflict', 'param' => 'lines.0.vat_deductible_percentage', 'line_index' => 0]],
            'an activity and shared at once' => [['code' => 'business_rule_violation', 'subcode' => 'invalid_expense_activity', 'param' => 'activity_id']],
        ];
    }

    /** @param array<string, mixed> $error */
    #[DataProvider('rejections')]
    public function test_a_rejection_says_what_is_wrong_and_where(array $error): void
    {
        $raised = $this->rejected(static fn (Factuarea $sdk) => $sdk->purchaseInvoices->publicApiV1PurchaseInvoicesCreate(
            new Components\CreatePurchaseInvoiceRequest(
                externalInvoiceNumber: 'F-2026-031',
                issuedOn: LocalDate::parse('2026-03-02'),
                lines: [new Components\CreatePurchaseInvoiceRequestLine(quantity: 1, taxRate: 21, vatDeductible: false, vatDeductiblePercentage: 80)],
                activityId: self::ACTIVITY,
                isCommonExpense: true,
            ),
            self::COMPANY,
        ), $error);

        $this->assertSame($error['code'], $raised->code);
        $this->assertSame($error['subcode'] ?? null, $raised->subcode);
        $this->assertSame($error['param'], $raised->param);
        $this->assertSame($error['line_index'] ?? null, $raised->lineIndex);
    }
}

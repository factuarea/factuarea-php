<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Client;

use Brick\DateTime\LocalDate;
use Factuarea\Sdk\Authorization;
use Factuarea\Sdk\CashReceiptsProposals;
use Factuarea\Sdk\Chapters;
use Factuarea\Sdk\Corrections;
use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Idempotency\IdempotencyHook;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\DeliveryNotes;
use Factuarea\Sdk\Entries;
use Factuarea\Sdk\Epigraphs;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Invoices;
use Factuarea\Sdk\Logo;
use Factuarea\Sdk\Lroe;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;
use Factuarea\Sdk\Profile;
use Factuarea\Sdk\Proformas;
use Factuarea\Sdk\Quotes;
use Factuarea\Sdk\Reconciliations;
use Factuarea\Sdk\RequirementRemissions;
use Factuarea\Sdk\SalesOrders;
use Factuarea\Sdk\Submissions;
use Factuarea\Sdk\Ticketbai;
use Factuarea\Sdk\TicketbaiChain;
use Factuarea\Sdk\TicketbaiRecords;
use Factuarea\Sdk\TicketbaiSettings;
use Factuarea\Sdk\VerifactuEvents;
use Factuarea\Sdk\VerifactuRecords;
use Factuarea\Sdk\VerifactuSettings;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Throwable;

/**
 * The surface TicketBAI and the LROE of Batuz add to the SDK (contract of 1028
 * operations), against a mocked transport and without network.
 *
 * 1. {@see self::namespaces()} fixes, by hand, the 42 methods of the `ticketbai`
 *    and `lroe` resources (`sdk-method-naming.md` 1.6.0) and the 17 operations
 *    the contract already carried and the SDK did not have. It does not read the
 *    pinned spec: the table is the expectation the regeneration is held to, so a
 *    method that disappears or moves to another class turns this red.
 * 2. The wire tests call the methods whose request has something to get wrong: a
 *    multipart body, a `DELETE` with its reason in the query, the typed
 *    `changes` of a correction, the `Idempotency-Key` of the irreversible ones
 *    and the `202` that queues a job.
 *
 * Verbs and paths of every operation are generated from the pinned spec and the
 * count of methods against operations is measured in `docs/REGENERATION.md`.
 */
final class TicketbaiLroeContractTest extends TestCase
{
    private const COMPANY = '019e0000-0000-7000-8000-0000000000c0';

    private const RECORD = '019e0000-0000-7000-8000-0000000000a1';

    private const SUBMISSION = '019e0000-0000-7000-8000-0000000000b1';

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /**
     * @return array<string, array{0: list<string>, 1: class-string, 2: list<string>}>
     */
    public static function namespaces(): array
    {
        return [
            'ticketbai' => [['ticketbai'], Ticketbai::class, [
                'publicApiV1TicketbaiConfig', 'publicApiV1TicketbaiSoftware', 'publicApiV1TicketbaiStats',
            ]],
            'ticketbai.settings' => [['ticketbai', 'settings'], TicketbaiSettings::class, [
                'publicApiV1TicketbaiSettingsUpdate',
            ]],
            'ticketbai.chain' => [['ticketbai', 'chain'], TicketbaiChain::class, [
                'publicApiV1TicketbaiChainValidate',
            ]],
            'ticketbai.records' => [['ticketbai', 'records'], TicketbaiRecords::class, [
                'publicApiV1TicketbaiRecordsList', 'publicApiV1TicketbaiRecordsShow',
                'publicApiV1TicketbaiRecordsXml', 'publicApiV1TicketbaiRecordsXmlArchive',
                'publicApiV1TicketbaiRecordsRetry', 'publicApiV1TicketbaiRecordsRetryBlocked',
                'publicApiV1TicketbaiRecordsCorrectableData',
            ]],
            'ticketbai.records.corrections' => [['ticketbai', 'records', 'corrections'], Corrections::class, [
                'publicApiV1TicketbaiRecordsCorrectionsList', 'publicApiV1TicketbaiRecordsCorrectionsCreate',
            ]],
            'ticketbai.authorization' => [['ticketbai', 'authorization'], Authorization::class, [
                'publicApiV1TicketbaiAuthorizationShow', 'publicApiV1TicketbaiAuthorizationRegister',
                'publicApiV1TicketbaiAuthorizationRevoke', 'publicApiV1TicketbaiAuthorizationDocument',
                'publicApiV1TicketbaiAuthorizationFile',
            ]],
            'lroe' => [['lroe'], Lroe::class, [
                'publicApiV1LroeSummary',
            ]],
            'lroe.profile' => [['lroe', 'profile'], Profile::class, [
                'publicApiV1LroeProfileShow', 'publicApiV1LroeProfileUpdate',
            ]],
            'lroe.chapters' => [['lroe', 'chapters'], Chapters::class, [
                'publicApiV1LroeChaptersList',
            ]],
            'lroe.epigraphs' => [['lroe', 'epigraphs'], Epigraphs::class, [
                'publicApiV1LroeEpigraphsList',
            ]],
            'lroe.cashReceiptsProposals' => [['lroe', 'cashReceiptsProposals'], CashReceiptsProposals::class, [
                'publicApiV1LroeCashReceiptsProposalsPreview', 'publicApiV1LroeCashReceiptsProposalsAccept',
            ]],
            'lroe.entries' => [['lroe', 'entries'], Entries::class, [
                'publicApiV1LroeEntriesList', 'publicApiV1LroeEntriesFindBySource', 'publicApiV1LroeEntriesCreate',
                'publicApiV1LroeEntriesShow', 'publicApiV1LroeEntriesUpdate', 'publicApiV1LroeEntriesExclude',
                'publicApiV1LroeEntriesInclude', 'publicApiV1LroeEntriesAnnul', 'publicApiV1LroeEntriesDelete',
            ]],
            'lroe.submissions' => [['lroe', 'submissions'], Submissions::class, [
                'publicApiV1LroeSubmissionsList', 'publicApiV1LroeSubmissionsShow', 'publicApiV1LroeSubmissionsFile',
                'publicApiV1LroeSubmissionsSend', 'publicApiV1LroeSubmissionsRetry',
            ]],
            'lroe.reconciliations' => [['lroe', 'reconciliations'], Reconciliations::class, [
                'publicApiV1LroeReconciliationsCreate',
            ]],
            // The 17 operations the contract already carried and the SDK did not have.
            'invoices' => [['invoices'], Invoices::class, [
                'publicApiV1InvoicesTicketbaiGet', 'publicApiV1InvoicesPublicLinkRegenerate',
            ]],
            'quotes' => [['quotes'], Quotes::class, ['publicApiV1QuotesPublicLinkRegenerate']],
            'proformas' => [['proformas'], Proformas::class, ['publicApiV1ProformasPublicLinkRegenerate']],
            'deliveryNotes' => [['deliveryNotes'], DeliveryNotes::class, ['publicApiV1DeliveryNotesPublicLinkRegenerate']],
            'salesOrders' => [['salesOrders'], SalesOrders::class, ['publicApiV1SalesOrdersPublicLinkRegenerate']],
            'contacts.logo' => [['contacts', 'logo'], Logo::class, [
                'publicApiV1ContactsLogoUpload', 'publicApiV1ContactsLogoSearch',
                'publicApiV1ContactsLogoAccept', 'publicApiV1ContactsLogoRemove',
            ]],
            'verifactu.records' => [['verifactu', 'records'], VerifactuRecords::class, [
                'publicApiV1VerifactuRecordsXml', 'publicApiV1VerifactuRecordsXmlArchive',
                'publicApiV1VerifactuRecordsList', 'publicApiV1VerifactuRecordsShow',
            ]],
            'verifactu.events' => [['verifactu', 'events'], VerifactuEvents::class, ['publicApiV1VerifactuEventsXml']],
            'verifactu.settings' => [['verifactu', 'settings'], VerifactuSettings::class, [
                'publicApiV1VerifactuSettingsUpdate',
            ]],
            'verifactu.requirementRemissions' => [['verifactu', 'requirementRemissions'], RequirementRemissions::class, [
                'publicApiV1VerifactuRequirementRemissionsPreview', 'publicApiV1VerifactuRequirementRemissionsCreate',
                'publicApiV1VerifactuRequirementRemissionsList', 'publicApiV1VerifactuRequirementRemissionsShow',
                'publicApiV1VerifactuRequirementRemissionsLines',
            ]],
        ];
    }

    /**
     * @param  list<string>  $chain
     * @param  class-string  $class
     * @param  list<string>  $methods
     */
    #[DataProvider('namespaces')]
    public function test_each_namespace_is_wired_to_its_class_with_its_methods(array $chain, string $class, array $methods): void
    {
        $node = $this->sdkWith(new MockHandler([]));
        foreach ($chain as $property) {
            $this->assertIsObject($node->{$property}, "\$sdk->…{$property} must be an object");
            $node = $node->{$property};
        }

        $this->assertInstanceOf($class, $node);
        foreach ($methods as $method) {
            $this->assertTrue(method_exists($node, $method), "{$class}::{$method}() must exist");
        }
    }

    public function test_the_forty_two_methods_of_ticketbai_and_the_lroe_are_all_in_the_table(): void
    {
        $counts = ['ticketbai' => 0, 'lroe' => 0];
        foreach (self::namespaces() as $label => [, , $methods]) {
            foreach (array_keys($counts) as $resource) {
                if (str_starts_with($label, $resource)) {
                    $counts[$resource] += count($methods);
                }
            }
        }

        // 19 of `ticketbai` and 22 of `lroe`; `invoices` adds the 42nd (`publicApiV1InvoicesTicketbaiGet`).
        $this->assertSame(['ticketbai' => 19, 'lroe' => 22], $counts);
    }

    public function test_the_two_verifactu_classes_that_collided_with_ticketbai_keep_their_properties(): void
    {
        $sdk = $this->sdkWith(new MockHandler([]));

        // `verifactu.records` and `verifactu.settings` are `VerifactuRecords` and `VerifactuSettings`
        // now that `ticketbai` has groups of the same name; the properties did not change.
        $this->assertInstanceOf(VerifactuRecords::class, $sdk->verifactu->records);
        $this->assertInstanceOf(VerifactuSettings::class, $sdk->verifactu->settings);
        $this->assertInstanceOf(TicketbaiRecords::class, $sdk->ticketbai->records);
        $this->assertInstanceOf(TicketbaiSettings::class, $sdk->ticketbai->settings);
    }

    public function test_listing_records_sends_the_status_filter_comma_separated(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{"data":[],"has_more":false,"next_cursor":null}'),
        ]));

        $response = $sdk->ticketbai->records->publicApiV1TicketbaiRecordsList(
            new Operations\PublicApiV1TicketbaiRecordsListRequest(company: self::COMPANY, status: 'rejected,error,blocked', limit: 10),
        );

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/records', $this->pathOf($request));
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('rejected,error,blocked', $query['status']);
        $this->assertSame('10', $query['limit']);
        $this->assertSame([], $response->object?->data);
        $this->assertFalse($response->object->hasMore);
    }

    public function test_a_correction_sends_the_typed_changes_as_an_object_with_its_idempotency_key(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(202, ['Content-Type' => 'application/json'], json_encode(['data' => [
                'id' => '01931b3e-7c4a-7f2e-9a8b-3c5d6e7fb301',
                'object' => 'ticketbai_correction',
                'kind' => 'subsanacion',
                'status' => 'pending',
                'submitted_at' => null,
                'response' => ['code' => null, 'messages' => []],
                'created_at' => '2026-04-16T09:15:00+02:00',
            ]], JSON_THROW_ON_ERROR)),
        ]));
        $key = IdempotencyHook::uuidV4();

        $response = $sdk->ticketbai->records->corrections->publicApiV1TicketbaiRecordsCorrectionsCreate(
            new Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateRequest(
                company: self::COMPANY,
                record: self::RECORD,
                idempotencyKey: $key,
                body: new Components\CreateTicketBaiCorrectionV1Request(
                    kind: 'subsanacion',
                    changes: new Components\Changes(description: 'Servicios de consultoría de marzo de 2026'),
                ),
            ),
        );

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/records/'.self::RECORD.'/corrections', $this->pathOf($request));
        $this->assertSame($key, $request->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['kind' => 'subsanacion', 'changes' => ['description' => 'Servicios de consultoría de marzo de 2026']],
            json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR),
            '`changes` is a JSON object keyed by the field to change, not a list.',
        );
        $this->assertSame(202, $response->statusCode);
        $this->assertSame('pending', $response->object?->data->status->value);
    }

    public function test_a_cancellation_correction_sends_no_changes(): void
    {
        $sdk = $this->sdkWith(new MockHandler([new Response(202, ['Content-Type' => 'application/json'], '{}')]));

        $this->callAndRecord(fn () => $sdk->ticketbai->records->corrections->publicApiV1TicketbaiRecordsCorrectionsCreate(
            new Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateRequest(
                company: self::COMPANY,
                record: self::RECORD,
                idempotencyKey: IdempotencyHook::uuidV4(),
                body: new Components\CreateTicketBaiCorrectionV1Request(kind: 'subsanacion_anulacion'),
            ),
        ));

        $this->assertSame(
            ['kind' => 'subsanacion_anulacion'],
            json_decode((string) $this->lastRequest()->getBody(), true, flags: JSON_THROW_ON_ERROR),
        );
    }

    public function test_registering_an_authorization_is_a_multipart_call_with_the_pdf_as_its_document(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(201, ['Content-Type' => 'application/json'], json_encode(['data' => [
                'id' => '01931b3e-7c4a-7f2e-9a8b-3c5d6e7fb401',
                'object' => 'ticketbai_authorization',
                'kind' => 'bizkaia_lroe_representation',
                'status' => 'active',
                'signer_name' => 'Marta Gil Soler',
                'signer_tax_id' => '12345678Z',
                'granted_on' => '2026-03-01',
                'valid_until' => null,
                'revoked_at' => null,
                'has_document' => true,
            ]], JSON_THROW_ON_ERROR)),
        ]));
        $key = IdempotencyHook::uuidV4();

        $response = $sdk->ticketbai->authorization->publicApiV1TicketbaiAuthorizationRegister(
            body: new Components\RegisterSubmissionAuthorizationV1Request(
                kind: Components\AuthorizationKind::BizkaiaLroeRepresentation,
                signerName: 'Marta Gil Soler',
                signerTaxId: '12345678Z',
                grantedOn: LocalDate::parse('2026-03-01'),
                document: new Components\RegisterSubmissionAuthorizationV1RequestDocument(
                    fileName: 'autorizacion.pdf',
                    content: '%PDF-1.4 autorizacion firmada',
                ),
            ),
            company: self::COMPANY,
            idempotencyKey: $key,
        );

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/authorization', $this->pathOf($request));
        $this->assertStringStartsWith('multipart/form-data', $request->getHeaderLine('Content-Type'));
        $this->assertSame($key, $request->getHeaderLine('Idempotency-Key'));

        $raw = (string) $request->getBody();
        foreach (['kind', 'signer_name', 'signer_tax_id', 'granted_on', 'document'] as $part) {
            $this->assertSame(1, preg_match('/name="'.$part.'"/', $raw), "multipart part `{$part}` is missing");
        }
        $this->assertStringContainsString('bizkaia_lroe_representation', $raw);
        $this->assertStringContainsString('filename="autorizacion.pdf"', $raw);
        $this->assertStringContainsString('%PDF-1.4 autorizacion firmada', $raw);
        $this->assertSame(201, $response->statusCode);
        $this->assertSame('active', $response->object?->data->status->value);
    }

    public function test_revoking_an_authorization_is_a_delete_with_the_reason_in_the_query_and_a_key(): void
    {
        $sdk = $this->sdkWith(new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '{}')]));
        $key = IdempotencyHook::uuidV4();

        $this->callAndRecord(fn () => $sdk->ticketbai->authorization->publicApiV1TicketbaiAuthorizationRevoke(
            company: self::COMPANY,
            reason: 'La empresa cambia de asesor',
            idempotencyKey: $key,
        ));

        $request = $this->lastRequest();
        $this->assertSame('DELETE', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/authorization', $this->pathOf($request));
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('La empresa cambia de asesor', $query['reason']);
        $this->assertSame($key, $request->getHeaderLine('Idempotency-Key'));
    }

    public function test_retrying_the_blocked_records_queues_a_job(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(202, ['Content-Type' => 'application/json'], '{"data":{"object":"ticketbai_retry_blocked","reactivated":3}}'),
        ]));
        $key = IdempotencyHook::uuidV4();

        $response = $sdk->ticketbai->records->publicApiV1TicketbaiRecordsRetryBlocked(self::COMPANY, $key);

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/records/retry-blocked', $this->pathOf($request));
        $this->assertSame($key, $request->getHeaderLine('Idempotency-Key'));
        $this->assertSame(202, $response->statusCode);
        $this->assertSame(3, $response->object?->data->reactivated);
    }

    public function test_the_signed_xml_of_a_record_is_returned_as_bytes(): void
    {
        $xml = '<?xml version="1.0" encoding="UTF-8"?><T:TicketBai xmlns:T="urn:ticketbai:emision"/>';
        $sdk = $this->sdkWith(new MockHandler([
            new Response(200, ['Content-Type' => 'application/xml'], $xml),
        ]));

        $response = $sdk->ticketbai->records->publicApiV1TicketbaiRecordsXml(self::COMPANY, self::RECORD);

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/ticketbai/records/'.self::RECORD.'/xml', $this->pathOf($request));
        $this->assertSame($xml, $response->bytes);
    }

    public function test_sending_to_batuz_queues_a_job_and_answers_202(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(202, ['Content-Type' => 'application/json'], '{"data":{"object":"lroe_send_request","status":"accepted","id":null,"chapter":"2.1","fiscal_year":2026}}'),
        ]));
        $key = IdempotencyHook::uuidV4();

        $response = $sdk->lroe->submissions->publicApiV1LroeSubmissionsSend(
            company: self::COMPANY,
            idempotencyKey: $key,
            body: new Components\SendLroeSubmissionsV1Request(
                model: Components\SendLroeSubmissionsV1RequestModel::TwoHundredAndForty,
                chapter: '2.1',
                fiscalYear: 2026,
            ),
        );

        $request = $this->lastRequest();
        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/submissions/send', $this->pathOf($request));
        $this->assertSame($key, $request->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['model' => '240', 'chapter' => '2.1', 'fiscal_year' => 2026],
            json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR),
        );
        $this->assertSame(202, $response->statusCode);
        $this->assertSame(Components\LroeAcceptedOperationObject::LroeSendRequest, $response->object?->data->object);
        $this->assertSame(Components\LroeAcceptedOperationStatus::Accepted, $response->object->data->status);
        $this->assertSame(2026, $response->object->data->fiscalYear);
    }

    /**
     * Excluding an entry and accepting the cash receipts proposal cannot be undone once submitted, so
     * the contract makes the `Idempotency-Key` required on both, like the other irreversible ones:
     * the SDK must not let a caller build the call without it.
     */
    public function test_excluding_an_entry_and_accepting_cash_receipts_require_the_idempotency_key(): void
    {
        $exclude = new \ReflectionMethod(Operations\PublicApiV1LroeEntriesExcludeRequest::class, '__construct');
        $accept = new \ReflectionMethod(CashReceiptsProposals::class, 'publicApiV1LroeCashReceiptsProposalsAccept');
        $acceptRequest = new \ReflectionMethod(Operations\PublicApiV1LroeCashReceiptsProposalsAcceptRequest::class, '__construct');

        foreach ([$exclude, $accept, $acceptRequest] as $method) {
            $parameter = null;
            foreach ($method->getParameters() as $candidate) {
                if ($candidate->getName() === 'idempotencyKey') {
                    $parameter = $candidate;
                }
            }
            $this->assertNotNull($parameter, $method->class.'::'.$method->name.' must take an idempotencyKey');
            $this->assertFalse($parameter->isOptional(), $method->class.'::'.$method->name.': idempotencyKey must be required');
            $this->assertFalse($parameter->allowsNull(), $method->class.'::'.$method->name.': idempotencyKey must not be nullable');
        }
    }

    public function test_excluding_an_entry_and_accepting_cash_receipts_send_their_idempotency_keys(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
        ]));
        $excludeKey = IdempotencyHook::uuidV4();
        $acceptKey = IdempotencyHook::uuidV4();

        $this->callAndRecord(fn () => $sdk->lroe->entries->publicApiV1LroeEntriesExclude(
            new Operations\PublicApiV1LroeEntriesExcludeRequest(
                company: self::COMPANY,
                entry: self::RECORD,
                idempotencyKey: $excludeKey,
                body: new Components\ExcludeLroeEntryV1Request(reason: 'Operación fuera del ámbito del libro'),
            ),
        ));
        $exclude = $this->lastRequest();
        $this->assertSame('POST', $exclude->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/entries/'.self::RECORD.'/exclude', $this->pathOf($exclude));
        $this->assertSame($excludeKey, $exclude->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['reason' => 'Operación fuera del ámbito del libro'],
            json_decode((string) $exclude->getBody(), true, flags: JSON_THROW_ON_ERROR),
        );

        $this->callAndRecord(fn () => $sdk->lroe->cashReceiptsProposals->publicApiV1LroeCashReceiptsProposalsAccept(
            body: new Components\AcceptCashReceiptsProposalV1Request(fiscalYear: 2026, lines: [
                new Components\AcceptCashReceiptsProposalV1RequestLine(
                    counterpartyKey: 'NIF:B12345674',
                    action: Components\AcceptCashReceiptsProposalV1RequestAction::Register,
                    total: '121.00',
                ),
            ]),
            company: self::COMPANY,
            idempotencyKey: $acceptKey,
        ));
        $accept = $this->lastRequest();
        $this->assertSame('POST', $accept->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/cash-receipts-proposals', $this->pathOf($accept));
        $this->assertSame($acceptKey, $accept->getHeaderLine('Idempotency-Key'));
        $this->assertSame(
            ['fiscal_year' => 2026, 'lines' => [['counterparty_key' => 'NIF:B12345674', 'action' => 'register', 'total' => '121.00']]],
            json_decode((string) $accept->getBody(), true, flags: JSON_THROW_ON_ERROR),
        );
    }

    public function test_reconciling_a_chapter_and_deleting_an_entry_carry_their_idempotency_keys(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(202, ['Content-Type' => 'application/json'], '{}'),
            new Response(200, ['Content-Type' => 'application/json'], '{}'),
        ]));
        $reconcileKey = IdempotencyHook::uuidV4();
        $deleteKey = IdempotencyHook::uuidV4();

        $this->callAndRecord(fn () => $sdk->lroe->reconciliations->publicApiV1LroeReconciliationsCreate(
            body: new Components\ReconcileLroeChapterV1Request(
                model: Components\ReconcileLroeChapterV1RequestModel::OneHundredAndForty,
                chapter: '1.1',
                fiscalYear: 2026,
            ),
            company: self::COMPANY,
            idempotencyKey: $reconcileKey,
        ));
        $reconcile = $this->lastRequest();
        $this->assertSame('POST', $reconcile->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/reconciliations', $this->pathOf($reconcile));
        $this->assertSame($reconcileKey, $reconcile->getHeaderLine('Idempotency-Key'));

        $this->callAndRecord(fn () => $sdk->lroe->entries->publicApiV1LroeEntriesDelete(self::COMPANY, self::RECORD, $deleteKey));
        $delete = $this->lastRequest();
        $this->assertSame('DELETE', $delete->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/entries/'.self::RECORD, $this->pathOf($delete));
        $this->assertSame($deleteKey, $delete->getHeaderLine('Idempotency-Key'));
    }

    public function test_the_stored_file_of_a_submission_is_returned_as_bytes(): void
    {
        $sdk = $this->sdkWith(new MockHandler([
            new Response(200, ['Content-Type' => 'application/xml'], '<LROE/>'),
        ]));

        $response = $sdk->lroe->submissions->publicApiV1LroeSubmissionsFile(self::COMPANY, self::SUBMISSION, 'response');

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/submissions/'.self::SUBMISSION.'/files/response', $this->pathOf($request));
        $this->assertSame('<LROE/>', $response->bytes);
    }

    public function test_the_summary_takes_the_fiscal_year_as_a_query_parameter(): void
    {
        $sdk = $this->sdkWith(new MockHandler([new Response(200, ['Content-Type' => 'application/json'], '{}')]));

        $this->callAndRecord(fn () => $sdk->lroe->publicApiV1LroeSummary(self::COMPANY, fiscalYear: 2026));

        $request = $this->lastRequest();
        $this->assertSame('GET', $request->getMethod());
        $this->assertSame('/companies/'.self::COMPANY.'/lroe/summary', $this->pathOf($request));
        parse_str($request->getUri()->getQuery(), $query);
        $this->assertSame('2026', $query['fiscal_year']);
    }

    /**
     * Runs a call whose stub response is not a valid payload: what the test asserts is the request
     * that went out, so a failure to deserialize the answer is expected and ignored, while a call that
     * never reached the transport is not.
     */
    private function callAndRecord(callable $call): void
    {
        $before = count($this->history);

        try {
            $call();
        } catch (Throwable) {
            // The stub body is not a valid payload; the request is what is under test.
        }

        $this->assertCount($before + 1, $this->history, 'The call must reach the transport exactly once.');
    }

    private function sdkWith(MockHandler $mock): Factuarea
    {
        $this->history = [];
        $stack = HandlerStack::create($mock);
        $stack->push(Middleware::history($this->history));
        $guzzle = new IdempotencyClient(new Client(['handler' => $stack]));

        $sdk = Factuarea::builder()
            ->setSecurity(new Components\Security(bearerAuth: 'fact_test_secret123'))
            ->setClient($guzzle)
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    private function lastRequest(): RequestInterface
    {
        return $this->history[array_key_last($this->history)]['request'];
    }

    /** The path of the contract: the server URL already ends in `/v1`, which is not part of it. */
    private function pathOf(RequestInterface $request): string
    {
        return (string) preg_replace('#^/v1(?=/)#', '', $request->getUri()->getPath());
    }
}

<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Client;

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
 * What banking and treasury put on the wire and read back from it: uploads,
 * binary downloads, decimal amounts, the idempotency key and explicit nulls.
 * Mocked Guzzle transport, as in {@see HttpBehaviourTest}: no real network.
 */
final class BankingTreasuryWireTest extends TestCase
{
    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    private const RESOURCE = '0193f1a0-b101-7b41-8d06-9a1e2f3c4a01';

    private const KEY = 'banking-wire-key-0001';

    private const COMPANY_PATH = '/v1/companies/'.self::COMPANY;

    /** @var list<array{request: RequestInterface}> */
    private array $history = [];

    /** Client assembled as {@see \Factuarea\Sdk\Custom\FactuareaClient} does, over the mocked transport. */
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

    private static function json(array $body): Response
    {
        return new Response(200, ['Content-Type' => 'application/json'], (string) json_encode($body));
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

    /**
     * Parts of a multipart body, grouped by field name in the order they travel.
     *
     * @return array<string, list<array{headers: string, contents: string}>>
     */
    private function parts(RequestInterface $request): array
    {
        $this->assertSame(1, preg_match('/^multipart\/form-data; boundary=(\S+)$/', $request->getHeaderLine('Content-Type'), $boundary));

        $parts = [];
        foreach (explode('--'.$boundary[1], (string) $request->getBody()) as $chunk) {
            if (! str_contains($chunk, "\r\n\r\n")) {
                continue;
            }

            [$headers, $contents] = explode("\r\n\r\n", $chunk, 2);
            $this->assertSame(1, preg_match('/ name="([^"]*)"/', $headers, $name));
            $parts[$name[1]][] = ['headers' => $headers, 'contents' => substr($contents, 0, -2)];
        }

        return $parts;
    }

    /** @return array<string, list<string>> */
    private function values(RequestInterface $request): array
    {
        return array_map(
            static fn (array $parts): array => array_column($parts, 'contents'),
            $this->parts($request),
        );
    }

    /**
     * @return array<string, array{Closure(Factuarea): mixed, string}>
     */
    public static function uploads(): array
    {
        return [
            'preview a statement import' => [
                static fn (Factuarea $sdk) => $sdk->bankStatements->publicApiV1BankStatementsImportPreview(
                    new Components\PreviewBankStatementImportRequest(
                        file: new Components\PreviewBankStatementImportRequestFile('statement.csv', "a;b\n1;2\n"),
                    ),
                    self::COMPANY,
                    self::KEY,
                ),
                '/bank-statements/import/preview',
            ],
            'confirm a statement import' => [
                static fn (Factuarea $sdk) => $sdk->bankStatements->publicApiV1BankStatementsImportConfirm(
                    new Components\ConfirmBankStatementImportRequest(
                        file: new Components\ConfirmBankStatementImportRequestFile('statement.csv', "a;b\n1;2\n"),
                    ),
                    self::COMPANY,
                    self::KEY,
                ),
                '/bank-statements/import',
            ],
            'attach a file to a movement' => [
                static fn (Factuarea $sdk) => $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsUpload(
                    new Operations\PublicApiV1BankTransactionAttachmentsUploadRequest(
                        company: self::COMPANY,
                        bankTransaction: self::RESOURCE,
                        idempotencyKey: self::KEY,
                        body: new Components\UploadBankTransactionAttachmentRequest(
                            file: new Components\UploadBankTransactionAttachmentRequestFile('statement.csv', "a;b\n1;2\n"),
                        ),
                    ),
                ),
                '/bank-transactions/'.self::RESOURCE.'/attachments',
            ],
            'upload the status report of a remittance' => [
                static fn (Factuarea $sdk) => $sdk->sepaBatches->publicApiV1SepaBatchesStatusReport(
                    new Operations\PublicApiV1SepaBatchesStatusReportRequest(
                        company: self::COMPANY,
                        sepaBatch: self::RESOURCE,
                        idempotencyKey: self::KEY,
                        body: new Components\ProcessSepaBatchStatusReportRequest(
                            file: new Components\ProcessSepaBatchStatusReportRequestFile('statement.csv', "a;b\n1;2\n"),
                        ),
                    ),
                ),
                '/sepa-batches/'.self::RESOURCE.'/status-report',
            ],
        ];
    }

    /** @param Closure(Factuarea): mixed $call */
    #[DataProvider('uploads')]
    public function test_an_upload_sends_the_file_in_its_field_with_the_given_key(Closure $call, string $path): void
    {
        $request = $this->sent($call);

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::COMPANY_PATH.$path, $request->getUri()->getPath());
        $this->assertSame(self::KEY, $request->getHeaderLine('Idempotency-Key'));

        $parts = $this->parts($request);
        $this->assertSame(['file'], array_keys($parts));
        $this->assertStringContainsString('filename="statement.csv"', $parts['file'][0]['headers']);
        $this->assertSame("a;b\n1;2\n", $parts['file'][0]['contents']);
    }

    /**
     * @return array<string, array{string, Closure(Factuarea): ?string}>
     */
    public static function downloads(): array
    {
        return [
            'attachment of a movement' => [
                'application/pdf',
                static fn (Factuarea $sdk) => $sdk->bankTransactionAttachments
                    ->publicApiV1BankTransactionAttachmentsDownload(self::COMPANY, self::RESOURCE, self::RESOURCE)
                    ->twoHundredApplicationPdfBytes,
            ],
            'export of movements' => [
                'text/csv',
                static fn (Factuarea $sdk) => $sdk->bankTransactions
                    ->publicApiV1BankTransactionsExport(self::COMPANY, self::KEY)
                    ->twoHundredTextCsvBytes,
            ],
            'file of a remittance' => [
                'application/xml',
                static fn (Factuarea $sdk) => $sdk->sepaBatches
                    ->publicApiV1SepaBatchesDownloadFile(self::COMPANY, self::RESOURCE)
                    ->bytes,
            ],
            'PDF of a mandate' => [
                'application/pdf',
                static fn (Factuarea $sdk) => $sdk->sepaMandates
                    ->publicApiV1SepaMandatesPdf(self::COMPANY, self::RESOURCE)
                    ->bytes,
            ],
        ];
    }

    /** @param Closure(Factuarea): ?string $call */
    #[DataProvider('downloads')]
    public function test_a_download_hands_over_the_bytes_untouched(string $contentType, Closure $call): void
    {
        $bytes = "%PDF-1.7\r\n\x00\x01\x80\xFF\xFE;1.000,50\n{\"not\":\"parsed\"}";
        $sdk = $this->sdkWith(new Response(200, ['Content-Type' => $contentType], $bytes));

        $this->assertSame($bytes, $call($sdk));
    }

    public function test_the_amount_of_a_movement_is_read_as_a_decimal_string(): void
    {
        $sdk = $this->sdkWith(self::json(['data' => [
            'id' => self::RESOURCE,
            'object' => 'bank_transaction',
            'bank_account_id' => self::RESOURCE,
            'bank_statement_id' => null,
            'source' => 'file',
            'booking_status' => 'booked',
            'status' => 'pending',
            'operation_date' => '2026-10-14',
            'value_date' => '2026-10-14',
            'amount' => '-1000000.10',
            'currency' => 'EUR',
            'description' => 'Bank transfer',
            'counterparty' => ['name' => null, 'iban_masked' => null],
            'notes' => null,
            'category_id' => null,
            'category' => null,
            'tags' => [],
            'splits' => [],
        ]]));

        $response = $sdk->bankTransactions->publicApiV1BankTransactionsShow(self::COMPANY, self::RESOURCE);

        $this->assertSame('-1000000.10', $response->object?->data->amount);
    }

    public function test_the_balances_of_the_position_are_read_as_decimal_strings(): void
    {
        $sdk = $this->sdkWith(self::json(['data' => [
            'object' => 'bank_position',
            'accounts' => [['bank_account_id' => self::RESOURCE, 'currency' => 'EUR', 'balance' => '1000000.10', 'balance_date' => '2026-11-30']],
            'consolidated' => [['currency' => 'EUR', 'balance' => '1000000.00']],
        ]]));

        $position = $sdk->bankPosition->publicApiV1BankPositionShow(self::COMPANY)->object?->data;

        $this->assertSame('1000000.10', $position?->accounts[0]->balance);
        $this->assertSame('1000000.00', $position?->consolidated[0]->balance);
    }

    public function test_a_payment_order_carries_the_given_key_and_nothing_of_the_company_in_its_body(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->bankPayments->publicApiV1BankPaymentsCreate(
            new Components\CreateBankPaymentRequest(
                debtorAccountId: self::RESOURCE,
                expenseId: self::RESOURCE,
                amount: '1000000.00',
                remittanceInformation: 'Invoice 2026-118',
            ),
            self::COMPANY,
            self::KEY,
        ));

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame(self::COMPANY_PATH.'/bank-payments', $request->getUri()->getPath());
        $this->assertSame(self::KEY, $request->getHeaderLine('Idempotency-Key'));

        $expected = [
            'amount' => '1000000.00',
            'debtor_account_id' => self::RESOURCE,
            'expense_id' => self::RESOURCE,
            'remittance_information' => 'Invoice 2026-118',
        ];
        $body = json_decode((string) $request->getBody(), true, flags: JSON_THROW_ON_ERROR);
        ksort($body);
        $this->assertSame($expected, $body);
    }

    public function test_clearing_a_field_of_a_scheduled_item_sends_an_explicit_null(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => RequestOverrides::run(
            static fn () => $sdk->treasuryScheduledItems->publicApiV1TreasuryScheduledItemsUpdate(
                new Operations\PublicApiV1TreasuryScheduledItemsUpdateRequest(
                    company: self::COMPANY,
                    scheduledItem: self::RESOURCE,
                    body: new Components\UpdateTreasuryScheduledItemV1Request(label: 'Office rent'),
                ),
            ),
            clear: ['repeat_until'],
        ));

        $this->assertSame('PATCH', $request->getMethod());
        $this->assertJsonStringEqualsJsonString('{"label":"Office rent","repeat_until":null}', (string) $request->getBody());
    }

    public function test_large_numbers_reach_an_upload_as_plain_text_and_nulls_are_left_out(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->bankLoans->publicApiV1BankLoansSchedulePreview(
            self::COMPANY,
            self::KEY,
            new Components\PreviewBankLoanScheduleRequest(
                scheduleFile: null,
                principal: '1000000',
                termMonths: 1000000,
                firstInstallmentDate: null,
                extraPrincipal: null,
            ),
        ));

        $this->assertSame(['principal' => ['1000000'], 'term_months' => ['1000000']], $this->values($request));
    }

    public function test_an_object_reaches_an_upload_as_a_single_json_part(): void
    {
        $mapping = ['Date' => 'operation_date', 'Amount [EUR]' => 'amount'];

        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->bankStatements->publicApiV1BankStatementsImportPreview(
            new Components\PreviewBankStatementImportRequest(
                file: new Components\PreviewBankStatementImportRequestFile('statement.csv', "a;b\n"),
                columnMapping: $mapping,
                closingBalance: '1000000',
            ),
            self::COMPANY,
            self::KEY,
        ));

        $parts = $this->parts($request);
        $this->assertSame(['file', 'column_mapping', 'closing_balance'], array_keys($parts));
        $this->assertCount(1, $parts['column_mapping']);
        $this->assertStringContainsString('Content-Type: application/json', $parts['column_mapping'][0]['headers']);
        $this->assertSame($mapping, json_decode($parts['column_mapping'][0]['contents'], true));
        $this->assertSame('1000000', $parts['closing_balance'][0]['contents']);
    }

    /**
     * No banking upload has a boolean or a list, so this goes through the import
     * of contacts, which has both. A list must travel as `target_roles[]` parts:
     * without the brackets a PHP server keeps only the last one. A boolean
     * travels as text, which the API accepts.
     */
    public function test_a_boolean_and_a_list_in_an_upload(): void
    {
        $request = $this->sent(static fn (Factuarea $sdk) => $sdk->contacts->publicApiV1ContactsImport(
            new Components\ImportBusinessContactsV1Request(
                file: new Components\ImportBusinessContactsV1RequestFile('contacts.csv', "name\n"),
                targetRoles: [
                    Components\ImportBusinessContactsV1RequestTargetRole::Customer,
                    Components\ImportBusinessContactsV1RequestTargetRole::Supplier,
                ],
                dryRun: true,
            ),
            self::COMPANY,
            self::KEY,
        ));

        $values = $this->values($request);
        $this->assertSame(['customer', 'supplier'], $values['target_roles[]']);
        $this->assertArrayNotHasKey('target_roles', $values);
        $this->assertSame(['true'], $values['dry_run']);
    }
}

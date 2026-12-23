<?php

declare(strict_types=1);

namespace Factuarea\Sdk\Tests\Custom\Client;

use Factuarea\Sdk\BankAccounts;
use Factuarea\Sdk\BankConnectionAccounts;
use Factuarea\Sdk\BankConnectionAuthorizations;
use Factuarea\Sdk\BankConnections;
use Factuarea\Sdk\BankDetectionFindings;
use Factuarea\Sdk\BankInstitutions;
use Factuarea\Sdk\BankInternalTransfers;
use Factuarea\Sdk\BankLoans;
use Factuarea\Sdk\BankPayments;
use Factuarea\Sdk\BankPosition;
use Factuarea\Sdk\BankReconciliationBatches;
use Factuarea\Sdk\BankReconciliations;
use Factuarea\Sdk\BankRuleProposals;
use Factuarea\Sdk\BankRules;
use Factuarea\Sdk\BankSettlementGroups;
use Factuarea\Sdk\BankStatements;
use Factuarea\Sdk\BankTransactionAttachments;
use Factuarea\Sdk\BankTransactions;
use Factuarea\Sdk\CollectionAccountAssignments;
use Factuarea\Sdk\Custom\Idempotency\IdempotencyClient;
use Factuarea\Sdk\Custom\Version\FactuareaVersionHook;
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Installments;
use Factuarea\Sdk\Models\Components\CreateAccountWebhookV1RequestEnabledEvent;
use Factuarea\Sdk\Models\Components\CreateWebhookEndpointRequestEnabledEvent;
use Factuarea\Sdk\Models\Components\Security;
use Factuarea\Sdk\Models\Components\UpdateAccountWebhookV1RequestEnabledEvent;
use Factuarea\Sdk\Models\Components\UpdateWebhookEndpointRequestEnabledEvent;
use Factuarea\Sdk\Models\Components\WebhookEndpointEnabledEvent;
use Factuarea\Sdk\Models\Components\WebhookEndpointWithSecretEnabledEvent;
use Factuarea\Sdk\SepaBatches;
use Factuarea\Sdk\SepaCreditorIdentifiers;
use Factuarea\Sdk\SepaMandates;
use Factuarea\Sdk\TaxReportPayments;
use Factuarea\Sdk\TreasuryAlertRules;
use Factuarea\Sdk\TreasuryBudgets;
use Factuarea\Sdk\TreasuryDetectedRecurrences;
use Factuarea\Sdk\TreasuryForecast;
use Factuarea\Sdk\TreasuryOverview;
use Factuarea\Sdk\TreasuryReports;
use Factuarea\Sdk\TreasuryScenarios;
use Factuarea\Sdk\TreasuryScheduledItems;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;
use ReflectionNamedType;
use ReflectionParameter;

/**
 * Pins by hand what a regeneration must not lose in banking and treasury:
 * resources and methods, the mandatory idempotency key of the operations that
 * cannot be undone, the filters and body fields of the contract, and the webhook
 * events. Nothing here is read from the pinned document.
 */
final class BankingTreasuryContractTest extends TestCase
{
    private const COMPANY = '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a01';

    private const NEW_EVENTS = [
        'bank_account.created',
        'bank_account.updated',
        'bank_account.archived',
        'bank_account.default_changed',
        'bank_statement.imported',
        'bank_statement.deleted',
        'bank_transaction.created',
        'bank_transaction.booked',
        'bank_transaction.ignored',
        'bank_transaction.restored',
        'bank_transaction.divided',
        'bank_transaction.reconciled',
        'bank_transaction.unreconciled',
        'bank_transaction.categorized',
        'bank_connection.created',
        'bank_connection.expiring',
        'bank_connection.reauthorization_required',
        'bank_connection.revoked',
        'bank_connection.sync_failed',
        'bank_rule.created',
        'bank_rule.updated',
        'bank_rule.deleted',
        'bank_rule.reordered',
        'bank_settlement.detected',
        'tax_report.payment_recorded',
        'treasury.alert_triggered',
        'treasury.alert_resolved',
        'sepa_mandate.created',
        'sepa_mandate.signed',
        'sepa_mandate.revoked',
        'sepa_batch.created',
        'sepa_batch.issued',
        'sepa_batch.settled',
        'sepa_batch.returned',
        'sepa_batch.cancelled',
        'bank_payment.created',
        'bank_payment.approved',
        'bank_payment.cancelled',
        'bank_payment.executed',
        'bank_payment.rejected',
        'bank_payment.expired',
        'bank_payment.reconciled',
        'purchase_invoice.payment_reverted',
    ];

    private function sdkWith(MockHandler $mock): Factuarea
    {
        $sdk = Factuarea::builder()
            ->setSecurity(new Security(bearerAuth: 'fact_test_secret123'))
            ->setClient(new IdempotencyClient(new Client(['handler' => HandlerStack::create($mock)])))
            ->build();
        $sdk->sdkConfiguration->hooks->registerBeforeRequestHook(new FactuareaVersionHook());

        return $sdk;
    }

    /**
     * Property chain from the client, class it leads to and the methods it
     * keeps, each one named `publicApiV1` + chain + suffix.
     *
     * @return array<string, array{list<string>, class-string, list<string>}>
     */
    public static function namespaces(): array
    {
        return [
            'bankAccounts' => [['bankAccounts'], BankAccounts::class, ['Archive', 'Create', 'List', 'SetDefault', 'Show', 'Update']],
            'bankConnectionAccounts' => [['bankConnectionAccounts'], BankConnectionAccounts::class, ['Link', 'List', 'Unlink']],
            'bankConnectionAuthorizations' => [['bankConnectionAuthorizations'], BankConnectionAuthorizations::class, ['Create', 'Show']],
            'bankConnections' => [['bankConnections'], BankConnections::class, ['List', 'Reauthorize', 'Revoke', 'Show', 'Sync']],
            'bankDetectionFindings' => [['bankDetectionFindings'], BankDetectionFindings::class, ['Confirm', 'Dismiss', 'List', 'Show']],
            'bankInstitutions' => [['bankInstitutions'], BankInstitutions::class, ['List']],
            'bankInternalTransfers' => [['bankInternalTransfers'], BankInternalTransfers::class, ['List', 'Show']],
            'bankLoans' => [['bankLoans'], BankLoans::class, ['Archive', 'Create', 'EarlyRepayment', 'List', 'SchedulePreview', 'Show', 'Update']],
            'bankLoans->installments' => [['bankLoans', 'installments'], Installments::class, ['List', 'Update']],
            'bankPayments' => [['bankPayments'], BankPayments::class, ['Approve', 'Cancel', 'Create', 'List', 'Show', 'VerifyPayees']],
            'bankPosition' => [['bankPosition'], BankPosition::class, ['Show']],
            'bankReconciliationBatches' => [['bankReconciliationBatches'], BankReconciliationBatches::class, ['Create', 'Show']],
            'bankReconciliations' => [['bankReconciliations'], BankReconciliations::class, ['Preview']],
            'bankRuleProposals' => [['bankRuleProposals'], BankRuleProposals::class, ['Accept', 'Dismiss', 'List']],
            'bankRules' => [['bankRules'], BankRules::class, ['Create', 'Delete', 'List', 'Reorder', 'Show', 'Update']],
            'bankSettlementGroups' => [['bankSettlementGroups'], BankSettlementGroups::class, ['List', 'Show']],
            'bankStatements' => [['bankStatements'], BankStatements::class, ['Delete', 'ImportConfirm', 'ImportPreview', 'List', 'Show']],
            'bankTransactionAttachments' => [['bankTransactionAttachments'], BankTransactionAttachments::class, ['Delete', 'Download', 'List', 'Upload']],
            'bankTransactions' => [['bankTransactions'], BankTransactions::class, ['Allocations', 'Categorize', 'CreateExpense', 'CreateManual', 'DeleteManual', 'Export', 'Ignore', 'List', 'Reconcile', 'ReconciliationSuggestions', 'ReconciliationSuggestionsDismiss', 'Restore', 'Show', 'Split', 'SuggestCategories', 'Suggestions', 'Unreconcile', 'Update']],
            'collectionAccountAssignments' => [['collectionAccountAssignments'], CollectionAccountAssignments::class, ['InvoiceAssign', 'InvoiceRemove', 'List', 'SeriesAssign', 'SeriesRemove']],
            'sepaBatches' => [['sepaBatches'], SepaBatches::class, ['AddItems', 'Cancel', 'Close', 'Create', 'Delete', 'DownloadFile', 'Issue', 'List', 'MarkSent', 'RemoveItem', 'Show', 'StatusReport', 'UpdateItem']],
            'sepaCreditorIdentifiers' => [['sepaCreditorIdentifiers'], SepaCreditorIdentifiers::class, ['Archive', 'Create', 'List']],
            'sepaMandates' => [['sepaMandates'], SepaMandates::class, ['ConfirmB2b', 'Create', 'Delete', 'Evidence', 'List', 'Pdf', 'RecordEvidence', 'Revoke', 'Show', 'SignatureLink', 'SignatureLinkGenerate', 'SignatureLinkRegenerate', 'SignatureLinkRevoke', 'SignatureLinkSend']],
            'taxReportPayments' => [['taxReportPayments'], TaxReportPayments::class, ['List', 'Show']],
            'treasuryAlertRules' => [['treasuryAlertRules'], TreasuryAlertRules::class, ['Create', 'Delete', 'List', 'Show', 'Update']],
            'treasuryBudgets' => [['treasuryBudgets'], TreasuryBudgets::class, ['Create', 'Delete', 'List', 'Show', 'Update']],
            'treasuryDetectedRecurrences' => [['treasuryDetectedRecurrences'], TreasuryDetectedRecurrences::class, ['Dismiss', 'List', 'Restore']],
            'treasuryForecast' => [['treasuryForecast'], TreasuryForecast::class, ['Show']],
            'treasuryOverview' => [['treasuryOverview'], TreasuryOverview::class, ['Show']],
            'treasuryReports' => [['treasuryReports'], TreasuryReports::class, ['BudgetVsActual', 'Position', 'RealVsForecast', 'UnreconciledAging']],
            'treasuryScenarios' => [['treasuryScenarios'], TreasuryScenarios::class, ['Create', 'Delete', 'List', 'Show', 'Update']],
            'treasuryScheduledItems' => [['treasuryScheduledItems'], TreasuryScheduledItems::class, ['Create', 'Delete', 'List', 'Show', 'Update']],
        ];
    }

    /**
     * @param  list<string>  $chain
     * @param  class-string  $class
     * @param  list<string>  $suffixes
     */
    #[DataProvider('namespaces')]
    public function test_the_resource_is_reachable_and_keeps_its_methods(array $chain, string $class, array $suffixes): void
    {
        $resource = $this->sdkWith(new MockHandler());
        foreach ($chain as $property) {
            $resource = $resource->{$property};
        }

        $this->assertInstanceOf($class, $resource);

        $prefix = 'publicApiV1'.implode('', array_map(ucfirst(...), $chain));
        foreach ($suffixes as $suffix) {
            $this->assertTrue(method_exists($resource, $prefix.$suffix), $class.'::'.$prefix.$suffix);
        }
    }

    /**
     * Every operation that cannot be undone, plus the confirmation of a
     * statement import, where the contract requires the key too.
     *
     * @return array<string, array{class-string, string}>
     */
    public static function operationsThatRequireTheKey(): array
    {
        return [
            'archive a bank account' => [BankAccounts::class, 'publicApiV1BankAccountsArchive'],
            'revoke a connection' => [BankConnections::class, 'publicApiV1BankConnectionsRevoke'],
            'confirm a finding' => [BankDetectionFindings::class, 'publicApiV1BankDetectionFindingsConfirm'],
            'archive a loan' => [BankLoans::class, 'publicApiV1BankLoansArchive'],
            'repay a loan early' => [BankLoans::class, 'publicApiV1BankLoansEarlyRepayment'],
            'approve a payment' => [BankPayments::class, 'publicApiV1BankPaymentsApprove'],
            'create a payment' => [BankPayments::class, 'publicApiV1BankPaymentsCreate'],
            'reconcile a batch' => [BankReconciliationBatches::class, 'publicApiV1BankReconciliationBatchesCreate'],
            'delete a rule' => [BankRules::class, 'publicApiV1BankRulesDelete'],
            'delete a statement' => [BankStatements::class, 'publicApiV1BankStatementsDelete'],
            'confirm a statement import' => [BankStatements::class, 'publicApiV1BankStatementsImportConfirm'],
            'delete an attachment' => [BankTransactionAttachments::class, 'publicApiV1BankTransactionAttachmentsDelete'],
            'create an expense from a movement' => [BankTransactions::class, 'publicApiV1BankTransactionsCreateExpense'],
            'delete a manual movement' => [BankTransactions::class, 'publicApiV1BankTransactionsDeleteManual'],
            'reconcile a movement' => [BankTransactions::class, 'publicApiV1BankTransactionsReconcile'],
            'unreconcile a movement' => [BankTransactions::class, 'publicApiV1BankTransactionsUnreconcile'],
            'cancel a remittance' => [SepaBatches::class, 'publicApiV1SepaBatchesCancel'],
            'close a remittance' => [SepaBatches::class, 'publicApiV1SepaBatchesClose'],
            'issue a remittance' => [SepaBatches::class, 'publicApiV1SepaBatchesIssue'],
            'mark a remittance as sent' => [SepaBatches::class, 'publicApiV1SepaBatchesMarkSent'],
            'process a status report' => [SepaBatches::class, 'publicApiV1SepaBatchesStatusReport'],
            'revoke a mandate' => [SepaMandates::class, 'publicApiV1SepaMandatesRevoke'],
            'regenerate a signature link' => [SepaMandates::class, 'publicApiV1SepaMandatesSignatureLinkRegenerate'],
            'revoke a signature link' => [SepaMandates::class, 'publicApiV1SepaMandatesSignatureLinkRevoke'],
            'delete an alert rule' => [TreasuryAlertRules::class, 'publicApiV1TreasuryAlertRulesDelete'],
            'delete a budget' => [TreasuryBudgets::class, 'publicApiV1TreasuryBudgetsDelete'],
            'delete a scenario' => [TreasuryScenarios::class, 'publicApiV1TreasuryScenariosDelete'],
            'delete a scheduled item' => [TreasuryScheduledItems::class, 'publicApiV1TreasuryScheduledItemsDelete'],
        ];
    }

    #[DataProvider('operationsThatRequireTheKey')]
    public function test_the_idempotency_key_is_a_mandatory_argument(string $class, string $method): void
    {
        $parameters = (new ReflectionMethod($class, $method))->getParameters();

        // An operation may take its path, header and body arguments as one request object.
        if ($parameters[0]->getName() === 'request') {
            $this->assertFalse($parameters[0]->isOptional());
            $parameters = (new ReflectionMethod((string) self::requestModelOf($parameters[0]), '__construct'))->getParameters();
        }

        $keys = array_values(array_filter(
            $parameters,
            static fn (ReflectionParameter $parameter): bool => $parameter->getName() === 'idempotencyKey',
        ));

        $this->assertCount(1, $keys);
        $this->assertFalse($keys[0]->isOptional());
        $this->assertFalse($keys[0]->allowsNull());
    }

    /**
     * @return array<string, array{class-string, string, list<string>}>
     */
    public static function publishedArguments(): array
    {
        return [
            'list movements' => [BankTransactions::class, 'publicApiV1BankTransactionsList', ['status', 'proposal', 'bookingStatus', 'direction', 'amountMin', 'amountMax']],
            'create a manual movement' => [BankTransactions::class, 'publicApiV1BankTransactionsCreateManual', ['categoryId']],
            'create an expense from a movement' => [BankTransactions::class, 'publicApiV1BankTransactionsCreateExpense', ['createSupplier', 'counterpartyName', 'counterpartyTaxId', 'supplierId']],
            'reconcile a movement' => [BankTransactions::class, 'publicApiV1BankTransactionsReconcile', ['registerDifferenceAsCommission', 'confirmFiledPeriod']],
            'preview a reconciliation' => [BankReconciliations::class, 'publicApiV1BankReconciliationsPreview', ['registerDifferenceAsCommission']],
            'list findings' => [BankDetectionFindings::class, 'publicApiV1BankDetectionFindingsList', ['includeSummary', 'transactionIds']],
            'list loans' => [BankLoans::class, 'publicApiV1BankLoansList', ['includeSummary', 'page', 'perPage']],
            'update an installment' => [Installments::class, 'publicApiV1BankLoansInstallmentsUpdate', ['kind', 'amount', 'principalPart', 'interestPart', 'dueDate']],
            'connect a bank' => [BankConnectionAuthorizations::class, 'publicApiV1BankConnectionAuthorizationsCreate', ['psuType']],
            'list payment orders' => [BankPayments::class, 'publicApiV1BankPaymentsList', ['status', 'expenseId', 'remittanceId']],
            'create a payment order' => [BankPayments::class, 'publicApiV1BankPaymentsCreate', ['remittanceInformation']],
            'cancel a payment order' => [BankPayments::class, 'publicApiV1BankPaymentsCancel', ['reason']],
            'show the forecast' => [TreasuryForecast::class, 'publicApiV1TreasuryForecastShow', ['allItems', 'compareScenarios']],
            'compare budget and actual' => [TreasuryReports::class, 'publicApiV1TreasuryReportsBudgetVsActual', ['historyPeriods']],
            'compare actual and forecast' => [TreasuryReports::class, 'publicApiV1TreasuryReportsRealVsForecast', ['top']],
            'list detected recurrences' => [TreasuryDetectedRecurrences::class, 'publicApiV1TreasuryDetectedRecurrencesList', ['state']],
            'create a remittance' => [SepaBatches::class, 'publicApiV1SepaBatchesCreate', ['concept', 'creditorIdentifierId']],
            'list remittances' => [SepaBatches::class, 'publicApiV1SepaBatchesList', ['kind']],
            'update a remittance item' => [SepaBatches::class, 'publicApiV1SepaBatchesUpdateItem', ['vopDecision', 'acknowledgeNoMatch']],
            'list mandates' => [SepaMandates::class, 'publicApiV1SepaMandatesList', ['status']],
        ];
    }

    /**
     * @param  class-string  $class
     * @param  list<string>  $expected
     */
    #[DataProvider('publishedArguments')]
    public function test_the_operation_accepts_the_published_filters_and_fields(string $class, string $method, array $expected): void
    {
        $this->assertSame([], array_values(array_diff($expected, self::argumentsOf($class, $method))));
    }

    public function test_findings_are_paged_by_cursor_only(): void
    {
        $arguments = self::argumentsOf(BankDetectionFindings::class, 'publicApiV1BankDetectionFindingsList');

        $this->assertContains('startingAfter', $arguments);
        $this->assertSame([], array_values(array_intersect(['page', 'perPage'], $arguments)));
    }

    /**
     * The event enumerations are strict: a missing value breaks the reading of
     * an endpoint that is already subscribed to it.
     *
     * @return array<string, array{class-string<\BackedEnum>}>
     */
    public static function eventEnumerations(): array
    {
        return [
            'create an endpoint' => [CreateWebhookEndpointRequestEnabledEvent::class],
            'update an endpoint' => [UpdateWebhookEndpointRequestEnabledEvent::class],
            'read an endpoint' => [WebhookEndpointEnabledEvent::class],
            'read an endpoint with its secret' => [WebhookEndpointWithSecretEnabledEvent::class],
            'create an account webhook' => [CreateAccountWebhookV1RequestEnabledEvent::class],
            'update an account webhook' => [UpdateAccountWebhookV1RequestEnabledEvent::class],
        ];
    }

    /** @param class-string<\BackedEnum> $enumeration */
    #[DataProvider('eventEnumerations')]
    public function test_every_banking_and_treasury_event_is_a_known_value(string $enumeration): void
    {
        $unknown = array_filter(self::NEW_EVENTS, static fn (string $event): bool => $enumeration::tryFrom($event) === null);

        $this->assertSame([], array_values($unknown));
    }

    public function test_an_endpoint_subscribed_to_banking_events_is_read(): void
    {
        $events = ['bank_transaction.booked', 'bank_payment.executed', 'purchase_invoice.payment_reverted'];
        $mock = new MockHandler([
            new Response(200, ['Content-Type' => 'application/json'], (string) json_encode(['data' => [
                'id' => '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a0b',
                'object' => 'webhook_endpoint',
                'url' => 'https://example.com/webhooks/factuarea',
                'description' => null,
                'enabled_events' => $events,
                'status' => 'active',
                'ip_allowlist' => null,
                'delivery_success_rate_24h' => null,
                'last_delivery_at' => null,
                'last_failure_at' => null,
                'previous_secret_valid_until' => null,
                'created_at' => '2026-12-15T12:00:00Z',
                'updated_at' => '2026-12-15T12:00:00Z',
                'api_version' => null,
                'metadata' => null,
                'custom_headers' => ['X-Custom-Auth' => 'tenant-a'],
                'timeout_seconds' => null,
                'degraded_since' => null,
            ]])),
        ]);

        $response = $this->sdkWith($mock)->webhookEndpoints->publicApiV1WebhookEndpointsShow(
            self::COMPANY,
            '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8a0b',
        );

        $this->assertSame(
            array_map(WebhookEndpointEnabledEvent::from(...), $events),
            $response->object?->data->enabledEvents,
        );
    }

    /**
     * Names of the arguments of an operation: those of the method and, for a
     * request object or a body model, those it is built with.
     *
     * @param  class-string  $class
     * @return list<string>
     */
    private static function argumentsOf(string $class, string $method): array
    {
        $names = [];
        $pending = (new ReflectionMethod($class, $method))->getParameters();

        while ($pending !== []) {
            $parameter = array_shift($pending);
            $names[] = $parameter->getName();

            $model = self::requestModelOf($parameter);
            if ($model !== null) {
                array_push($pending, ...(new ReflectionMethod($model, '__construct'))->getParameters());
            }
        }

        return $names;
    }

    private static function requestModelOf(ReflectionParameter $parameter): ?string
    {
        $type = $parameter->getType();
        if (! $type instanceof ReflectionNamedType) {
            return null;
        }

        $name = $type->getName();

        return str_starts_with($name, 'Factuarea\\Sdk\\Models\\') && str_ends_with($name, 'Request') ? $name : null;
    }
}

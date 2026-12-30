# Factuarea PHP SDK

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)
[![PHP 8.3+](https://img.shields.io/badge/php-8.3%2B-777bb4.svg)](https://www.php.net/)
[![Spec sync](https://github.com/factuarea/factuarea-php/actions/workflows/spec-sync.yml/badge.svg)](https://github.com/factuarea/factuarea-php/actions/workflows/spec-sync.yml)

Official PHP SDK for the [Factuarea](https://factuarea.com) public API — invoicing,
quotes, proformas, delivery notes, products, contacts, taxes, VeriFactu,
self-billing, purchase receipts and webhooks for Spanish businesses, plus the
ERP resources: sales orders, purchase orders, warehouses, stock availability,
goods receipts, stock transfers, stock reservations, returns, carriers and
shipments, stock movements and the storefront API, with bulk imports of
warehouses, opening stock, sales orders and purchase orders; and banking and
treasury: bank accounts, connections, statements and transactions,
reconciliation and bank rules, SEPA mandates and remittances, treasury
forecasting and bank payments; and the CRM: leads, people, activities,
opportunities, pipelines, forecast, sales goals and website forms. All 1348
operations of the public API have a typed method.

Type-safe, PSR-4, built on Guzzle, with automatic retries, automatic idempotency,
cursor auto-pagination, typed errors and a webhook signature verifier.

> **Status:** pre-GA (`0.x`). The method surface follows the stable
> [SDK method naming contract](docs/sdks/) and is protected by SemVer, but `0.x`
> signals the API may still evolve before GA.

---

## Installation

```bash
composer require factuarea/factuarea-php
```

**Requirements:** PHP 8.3 or higher, with the `json` and `mbstring` extensions
(both bundled with standard PHP builds).

---

## Quickstart

```php
<?php

require 'vendor/autoload.php';

use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Models\Operations\PublicApiV1InvoicesListRequest;

// The key prefix selects the environment:
//   fact_test_… → sandbox    fact_live_… → production
$factuarea = FactuareaClient::create(getenv('FACTUAREA_API_KEY'));

// Company resources live under /v1/companies/{company}/…, so every company
// method takes the company `id` (UUID v7) — never its tax ID or its name.
// GET /v1/me lists the companies the key reaches in `data.scope[]`.
$companyId = $factuarea->account->publicApiV1AccountShow()->object?->data->scope[0]->id;

// List the first page of invoices.
$response = $factuarea->invoices->publicApiV1InvoicesList(
    new PublicApiV1InvoicesListRequest(company: $companyId),
);
foreach ($response->paginatedList?->data ?? [] as $invoice) {
    echo $invoice->id, PHP_EOL;
}
```

`FactuareaClient::create()` is the recommended entry point: it wires Bearer
authentication and registers the automatic `Idempotency-Key` behaviour for you.
For advanced configuration (custom Guzzle client, custom retry policy, staging
base URL) the generated builder is still available:

```php
use Factuarea\Sdk\Factuarea;
use Factuarea\Sdk\Models\Components\Security;

$factuarea = Factuarea::builder()
    ->setSecurity(new Security(bearerAuth: getenv('FACTUAREA_API_KEY')))
    ->build();
```

> **Server-side only.** A secret API key must never ship in a browser or mobile
> app. Load it from an environment variable or secret manager.

---

## Sandbox (test mode)

Every API key belongs to one of two environments, decided by its **prefix** —
there is no environment flag in the SDK:

| Prefix        | Environment | External effects                                              |
| ------------- | ----------- | ------------------------------------------------------------ |
| `fact_test_`  | sandbox     | **Neutralized** — VeriFactu/AEAT, emails and webhooks are off |
| `fact_live_`  | production  | Real fiscal numbering, VeriFactu→AEAT, emails, webhooks       |

A `fact_test_` key operates on an isolated sandbox company with the same
functional surface as production, except that banking, treasury and SEPA
remittances answer `403` `module_not_available_in_sandbox`. Always integrate
against a `fact_test_` key first, then switch the prefix to `fact_live_` to go
live.

```php
$sandbox = FactuareaClient::create('fact_test_…');
$prod    = FactuareaClient::create('fact_live_…');
```

---

## Runtime features

### Automatic retries

Transient failures (`429` and `5xx`) are retried with exponential backoff,
honouring the server's `Retry-After` header. Client errors (`4xx` other than
`429`) are never retried. Retries reuse the same request — including its
`Idempotency-Key` — so a retried mutation is idempotent end to end.

FACe submit and cancel are never retried automatically: their generated methods
send the request once, so a blind retry can never submit or cancel twice. A
dropped connection raises; repeat the call yourself with the same
`Idempotency-Key`, which the API answers by replaying the first outcome. To turn
the `429`/`5xx` retries off on any other call, pass `options: NoRetry::options()`
(`Custom\Request\NoRetry`).

The CRM operations are not retried either, because the contract declares them so:
see [CRM](#crm).

### Automatic idempotency

Every mutating request (`POST`, `PUT`, `PATCH`, `DELETE`) gets a generated
`Idempotency-Key` (UUID v4) unless you supply one explicitly:

```php
// Auto-generated key — safe to retry.
$factuarea->invoices->publicApiV1InvoicesCreate($body, $companyId);

// Or pin your own key for app-level deduplication.
$factuarea->invoices->publicApiV1InvoicesCreate($body, $companyId, idempotencyKey: 'order-4711');
```

Replaying a request with the same key returns the original result and the
response carries `Idempotent-Replayed: true`.

### Cursor auto-pagination

List endpoints return the cursor envelope `{ data, has_more, next_cursor }`. The
`PageIterator` helper streams every item across all pages without manual cursor
handling:

```php
use Factuarea\Sdk\Custom\Pagination\PageIterator;
use Factuarea\Sdk\Models\Operations\PublicApiV1InvoicesListRequest;

$pages = new PageIterator(
    fn (?string $cursor) => $factuarea->invoices->publicApiV1InvoicesList(
        new PublicApiV1InvoicesListRequest(company: $companyId, startingAfter: $cursor),
    )->rawResponse,
);

foreach ($pages->items() as $invoice) {
    // one invoice at a time, across every page
}
```

`PageIterator` does not read most of the CRM listings: see [CRM](#crm).

### Typed errors

Documented API errors (`401`, `403`, `409`, `422`, `429`, `5xx`) are thrown as a
typed `ErrorThrowable` exposing the full error envelope — including the
`request_id` you can quote to support. The API key is never included in any
exception message.

```php
use Factuarea\Sdk\Models\Errors\ErrorThrowable;

try {
    $factuarea->invoices->publicApiV1InvoicesCreate($body, $companyId);
} catch (ErrorThrowable $e) {
    $error = $e->container->error;
    echo $error->type->value;   // e.g. "invalid_request_error"
    echo $error->code;          // e.g. "parameter_invalid"
    echo $error->param;         // e.g. "client_id"
    echo $error->requestId;     // e.g. "req_abc123" — quote this to support
}
```

### Webhook signature verification

Factuarea signs every webhook delivery with HMAC-SHA256 in the
`Factuarea-Signature` header (`t=<unix>,v1=<hex>`). Verify deliveries with a
constant-time check and replay protection:

```php
use Factuarea\Sdk\Custom\Webhooks\WebhookVerifier;
use Factuarea\Sdk\Custom\Webhooks\WebhookSignatureException;

$verifier = new WebhookVerifier();
$rawBody = file_get_contents('php://input');
$signature = $_SERVER['HTTP_FACTUAREA_SIGNATURE'] ?? '';

try {
    $event = $verifier->verify($rawBody, $signature, getenv('FACTUAREA_WEBHOOK_SECRET'));
    // $event is the decoded, authenticated payload
} catch (WebhookSignatureException $e) {
    http_response_code(400);
}
```

The verifier accepts deliveries during a secret-rotation grace window (the header
may carry both the new and previous `v1` signatures) and rejects payloads whose
timestamp is outside the tolerance (default 5 minutes, configurable).

### Document templates, presentation and PDF statuses

The API's document-template contract (PDF templates and commercial identities,
per-document presentation, PDF artifacts, administrative revisions and the
conditional/`ETag` headers) has typed methods like every other operation:
`$factuarea->pdfTemplates`, `->pdfCommercialIdentities`, `->pdfTemplatePreviews`,
`->pdfArtifacts`, `->invoices->administrativeRevisions`, the `…Presentation`
methods of invoices, quotes, proformas and delivery notes, and
`->series->publicApiV1SeriesGetPdfTemplate`/`…AssignPdfTemplate`. Like every
company resource they live under `/v1/companies/{company}/…`: pass the company
`id` as `company`. The operations with optimistic concurrency take the `ETag` as
their `ifMatch` argument, and the downloads take `ifNoneMatch`. For what a
generated model cannot express:

| You need | Use |
| --- | --- |
| A field to clear (`null`: the generated models omit it), or a header the generated method has no parameter for (`If-Match` on `series.update`) | `RequestOverrides::run(fn () => ..., headers: [...], clear: ['pdf_template_id'])` |
| The status, `ETag`, `Retry-After` or JSON body of any response (`->rawResponse`), or of a status the generated method does not declare | `ResponseMeta::fromResponse()` / `ResponseMeta::fromException()` |
| A plain JSON body sent unchanged (`null` versus omitted versus `[]` in a template or a presentation), or an operation newer than this release | `RawRequest::send($sdk, 'PATCH', '/companies/{company}/pdf-templates/{template}', [...], ['company' => $companyId, 'template' => $id])` |

`RawRequest` reuses the SDK's authenticated client: the Bearer key, the automatic
`Idempotency-Key` on mutations, the pinned `Factuarea-Version`, and any active
`RequestOverrides`. It does not retry and does not throw on an HTTP error status.

```php
use Factuarea\Sdk\Custom\Request\RawRequest;
use Factuarea\Sdk\Custom\Response\ResponseMeta;

$params = ['company' => $companyId, 'template' => $id];

$read = ResponseMeta::fromResponse(
    RawRequest::send($factuarea, 'GET', '/companies/{company}/pdf-templates/{template}', [], $params),
);

$update = RawRequest::send($factuarea, 'PATCH', '/companies/{company}/pdf-templates/{template}', [
    'headers' => ['If-Match' => $read->etag],          // the literal ETag, never rebuilt
    'json' => ['name' => 'Factura corporativa', 'description' => null], // null clears, omitted keeps
], $params);
```

The `.../pdf` downloads return the `202` (JSON, PDF still rendering) as a typed
response with `bytes` set to `null`, its state in `->object->data->pdfOutputState`
and the seconds to wait in `Retry-After`; `pdf_link` accepts both `202` bodies of
the contract; and a FACe replay is a typed `200`. All of it is covered in
[`examples/document-templates.php`](examples/document-templates.php) (analysed by
PHPStan) and tested in `Tests/Custom/Client/DocumentTemplateContractTest.php`.

### Banking and treasury

Bank accounts, statements, transactions, reconciliation, SEPA remittances,
treasury and bank payments have typed methods like every other company resource:
pass the company `id` as `company`. Amounts and balances are decimal strings,
statement files travel as multipart, and every operation the API marks as
irreversible takes the `Idempotency-Key` as a required argument. These resources
are not part of the sandbox: with a `fact_test_` key they answer `403`
`module_not_available_in_sandbox`.

Connecting a bank and ordering payments from it are not available yet: listing
banks and starting a connection answer `422` with the subcode
`provider_not_released`, and verifying payees and creating an order answer `422`
`bank_payment_not_released`. Import the statement file instead, and pay suppliers
with a SEPA remittance.

| Area | Classes and methods |
| --- | --- |
| Accounts, cash position and collection accounts | `bankAccounts`, `bankPosition`, `collectionAccountAssignments` |
| Bank connections | `bankInstitutions`, `bankConnections`, `bankConnectionAuthorizations`, `bankConnectionAccounts` |
| Statements | `bankStatements` (`…ImportPreview`, `…ImportConfirm`) |
| Transactions | `bankTransactions`, `bankTransactionAttachments` |
| Reconciliation | `bankTransactions` (`…ReconciliationSuggestions`, `…Reconcile`, `…Unreconcile`, `…Allocations`), `bankReconciliations`, `bankReconciliationBatches` |
| Rules | `bankRules`, `bankRuleProposals` |
| Detected settlements, own transfers and tax payments | `bankDetectionFindings`, `bankSettlementGroups`, `bankInternalTransfers`, `taxReportPayments` |
| Bank loans | `bankLoans`, `bankLoans->installments` |
| SEPA remittances | `sepaCreditorIdentifiers`, `sepaMandates`, `sepaBatches` |
| Treasury | `treasuryOverview`, `treasuryForecast`, `treasuryScheduledItems`, `treasuryScenarios`, `treasuryBudgets`, `treasuryAlertRules`, `treasuryDetectedRecurrences`, `treasuryReports` |
| Bank payments | `bankPayments` |

Connecting a bank and ordering payments need privileged scopes that neither a `*`
key nor a third-party OAuth client grants, so name them when you create the API
key: `bank_connections:connect` (authorize, reauthorize and revoke a
connection), `bank_payments:write` (create, approve and cancel a payment) and
`bank_payments:read` (read payments and verify payees). Balances (`bankPosition`
and the position report of `treasuryReports`) need `bank_balances:read`.

```php
use Brick\DateTime\LocalDate;
use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$factuarea = FactuareaClient::create((string) getenv('FACTUAREA_API_KEY'));
$companyId = '0193f1a0-ba01-7b41-8d06-9a1e2f3c5000';

// Import a statement: preview the file, then confirm the same file.
$content = (string) file_get_contents('statement.n43');

$preview = $factuarea->bankStatements->publicApiV1BankStatementsImportPreview(
    new Components\PreviewBankStatementImportRequest(
        file: new Components\PreviewBankStatementImportRequestFile('statement.n43', $content),
    ),
    $companyId,
    idempotencyKey: bin2hex(random_bytes(16)), // a new key for every preview
);

if ($preview->object?->data->canConfirm === true) {
    $factuarea->bankStatements->publicApiV1BankStatementsImportConfirm(
        new Components\ConfirmBankStatementImportRequest(
            file: new Components\ConfirmBankStatementImportRequestFile('statement.n43', $content),
        ),
        $companyId,
        idempotencyKey: 'statement-'.hash('sha256', $content),
    );
}

// Amounts are decimal strings: keep them as such, never as floats.
$list = $factuarea->bankTransactions->publicApiV1BankTransactionsList(
    new Operations\PublicApiV1BankTransactionsListRequest(company: $companyId, limit: 20),
);

foreach ($list->paginatedList->data ?? [] as $transaction) {
    echo $transaction->id, ' ', $transaction->amount, ' ', $transaction->currency, PHP_EOL;
}

// Reconciling is irreversible: the Idempotency-Key is a required argument.
$transactionId = '0193f1a0-ba01-7b41-8d06-9a1e2f3c5100';

$factuarea->bankTransactions->publicApiV1BankTransactionsReconcile(
    new Operations\PublicApiV1BankTransactionsReconcileRequest(
        company: $companyId,
        bankTransaction: $transactionId,
        idempotencyKey: 'reconcile-'.$transactionId,
        body: new Components\ReconcileBankTransactionRequest(
            allocations: [
                new Components\ReconcileBankTransactionRequestAllocation(
                    destination: new Components\ReconcileBankTransactionRequestDestination(
                        type: Components\ReconcileBankTransactionRequestType::SalesInvoice,
                        id: '0193f1a0-ba01-7b41-8d06-9a1e2f3c5201',
                    ),
                    amount: '1208.50',
                ),
            ],
            paymentDate: LocalDate::parse('2026-11-03'),
        ),
    ),
);
```

### CRM

Leads, people, activities, opportunities and the rest of the CRM have typed methods
like every other company resource: pass the company `id` as `company`. A lead is a
contact with the `lead` role. The plan of the company decides what it can use:

| Area | Classes | From |
| --- | --- | --- |
| Leads, people, activities and linked tasks | `crmContactLeads`, `crmContactPeople`, `crmActivities`, `crmTaskLinks` | Esencial |
| Website forms, their submissions and Make webhooks | `crmCaptureForms`, `crmCaptureSubmissions`, `crmMakeWebhooks` | Esencial |
| Private documents, custom fields, imports and exports | `crmDocuments`, `crmConfiguration`, `crmSpreadsheetImports`, `crmEntityExports` | Esencial |
| What the credential can do | `crmAccessContext`, `crmCredentialContext` | Esencial |
| Opportunities, their lines and their documents | `crmOpportunities`, `crmOpportunityLineItems`, `crmOpportunitydocuments` | Profesional |
| Pipelines, forecast, reports and sales goals | `crmPipelines`, `crmForecast`, `crmInsights`, `crmSalesGoals` | Profesional |
| Sales teams, access policies and saved views | `crmSalesTeams`, `crmAccessPolicies`, `crmSavedViews` | Profesional (setting an access policy, Esencial) |

Three things differ from the other resources:

- **A call is sent once.** A `429`, a `5xx` or a dropped connection is raised at the
  first attempt. Pass your own `idempotencyKey` and repeat the call with it. The
  methods that end in `Original` or `Receipt` read what happened with a write whose
  answer you lost. Only the status and the download of a report export
  (`crmInsights`) are retried.
- **`PageIterator` only reads the listings of forms and submissions.** The others are
  paged by hand: most nest the page in `data`, with `items` and the `nextCursor` to
  pass as `cursor`; people and private documents take `page`.
- **`crmCredentialContext` needs an OAuth access token**, its first argument. An API
  key reads its own access with `crmAccessContext`.

```php
use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$factuarea = FactuareaClient::create((string) getenv('FACTUAREA_API_KEY'));
$companyId = '0193f1a0-ba01-7b41-8d06-9a1e2f3c5000';

$cursor = null;
do {
    $page = $factuarea->crmOpportunities->crmListOpportunities(
        new Operations\CrmListOpportunitiesRequest(company: $companyId, cursor: $cursor),
    )->object?->data;

    foreach ($page->items ?? [] as $opportunity) {
        echo $opportunity->title, ' ', $opportunity->amount, ' ', $opportunity->currency, PHP_EOL;
    }

    $cursor = $page?->nextCursor;
} while ($cursor !== null);

// Your own key lets you repeat the call after a timeout without a second activity.
$factuarea->crmActivities->crmCreateCrmActivity(
    new Components\CrmCreateCrmActivityRequest(
        type: Components\CrmCreateCrmActivityRequestType::Call,
        title: 'First call',
        target: new Components\CrmCreateCrmActivityRequestTarget(
            type: Components\CrmCreateCrmActivityRequestTargetType::Contact,
            id: '0193f1a0-ba01-7b41-8d06-9a1e2f3c5301',
        ),
        timezone: 'Europe/Madrid',
    ),
    $companyId,
    idempotencyKey: 'first-call-4711',
);
```

### Expenses of several activities

A company with more than one economic activity can say which one an expense
belongs to (`activityId`) or that several share it (`isCommonExpense`).
`companyActivities` lists them, archived ones included. Each line can also state
the share of its VAT that is deducted, so a partly deductible expense needs one
line, not two:

```php
use Brick\DateTime\LocalDate;
use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Custom\Request\RequestOverrides;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$factuarea = FactuareaClient::create((string) getenv('FACTUAREA_API_KEY'));
$companyId = '0193f1a0-ba01-7b41-8d06-9a1e2f3c5000';

// Empty until the company, in the app, says whether it deducts the VAT of its expenses or registers a second activity.
$activities = $factuarea->companyActivities->publicApiV1CompanyActivitiesList($companyId)->object->data ?? [];
$active = array_values(array_filter($activities, fn ($activity) => $activity->archivedAt === null));

$created = $factuarea->purchaseInvoices->publicApiV1PurchaseInvoicesCreate(
    new Components\CreatePurchaseInvoiceRequest(
        externalInvoiceNumber: 'F-2026-031',
        issuedOn: LocalDate::parse('2026-03-02'),
        lines: [
            // Without a percentage, the activity proposes it.
            new Components\CreatePurchaseInvoiceRequestLine(quantity: 1, taxRate: 21, description: 'Camera', unitPrice: 900),
            // Only 80% of the VAT of this line is deducted.
            new Components\CreatePurchaseInvoiceRequestLine(quantity: 1, taxRate: 21, description: 'Phone line', unitPrice: 40, vatDeductiblePercentage: 80),
        ],
        activityId: $active[0]->id ?? null,
    ),
    $companyId,
);

// Removing the activity takes an explicit null, which the models leave out.
RequestOverrides::run(
    fn () => $factuarea->purchaseInvoices->publicApiV1PurchaseInvoicesUpdate(
        new Operations\PublicApiV1PurchaseInvoicesUpdateRequest(
            company: $companyId,
            purchaseInvoice: (string) $created->object?->data->id,
            body: new Components\UpdatePurchaseInvoiceRequest(),
        ),
    ),
    clear: ['activity_id'],
);
```

`vatDeductiblePercentage` is the share of the VAT (Modelo 303). The share of the
expense for personal income tax (Modelo 130) is `deductiblePercentage`, on the
expense itself: neither one changes the other.

### Documents above the plan limit and seat prices

`account->publicApiV1AccountDocumentOverage()` tells, for every company in the
scope of the key, how many documents of its annual window are above the limit of
the plan, what each one costs and what is still to be settled. It only needs
`account:read`.

```php
use Factuarea\Sdk\Custom\FactuareaClient;
use Factuarea\Sdk\Models\Components\AccountDocumentOverageMode;

$factuarea = FactuareaClient::create((string) getenv('FACTUAREA_API_KEY'));
$accountId = (string) $factuarea->account->publicApiV1AccountShow()->object?->data->account->id;

$overage = $factuarea->account->publicApiV1AccountDocumentOverage($accountId)->object?->data;

if ($overage?->mode === AccountDocumentOverageMode::Billable) {
    echo 'To be settled: ', $overage->accruedAmount, ' EUR before VAT', PHP_EOL;
} else {
    // `blocked` or `off`. Without a reason, another account pays for the company.
    echo 'Not charged: ', $overage?->reason->value ?? 'paid by another account', PHP_EOL;
}

foreach ($overage->companies ?? [] as $company) {
    printf(
        "%s: %d documents, limit %s, %d above it\n",
        $company->name,
        $company->used,
        $company->limit ?? 'none',
        $company->units,
    );
}
```

The price of the additional tax IDs is in `pricing`, both in
`additionalNifSeats->publicApiV1AdditionalNifSeatsStatus()` and in the
`gestoriaSeats` of `account->publicApiV1AccountBilling()`: `model` (`flat` or
`graduated`), the `tiers`, the price of the next seat and the contracted seats by
tier. The previews of a seat change and of a new company carry the resulting
breakdown. Managed accounts and their previews carry `welcomeOffer`, the welcome
discount, and the previews say in `pricingModel` how those accounts are priced.

Mind the units: `pricing`, the breakdowns and `welcomeOffer` are integer cents
without VAT, and the document overage is a decimal string in euros. Read the
prices from the response instead of keeping a copy of them.

---

## API reference

The full, generated reference for all resources and operations lives in
[`docs/sdks/`](docs/sdks/). Method names follow the deterministic
`operationId → method` mapping (e.g. `public-api.v1.invoices.mark_paid` →
`$factuarea->invoices->publicApiV1InvoicesMarkPaid(...)`).

---

## Versioning

The SDK pins the `Factuarea-Version` it was generated against (currently
`2026-10-01`) and sends it on every request, so the API behaves consistently
until you upgrade. SemVer applies to the SDK's public surface: new operations are
a minor bump, renames/removals or a behaviour-changing `Factuarea-Version` bump
are breaking, fixes are a patch. The SDK stays on `0.x` until the API's GA, which
ships `1.0.0` — so while it is pre-GA a breaking change lands in a **minor**, and
the changelog names the replacement of every operation withdrawn.

See [`docs/VERSIONING.md`](docs/VERSIONING.md) for the full `Factuarea-Version` ↔
SDK-version mapping and [`CHANGELOG.md`](CHANGELOG.md) for release history.

The pinned spec is kept in sync with the published one automatically — see
[`docs/SPEC_SYNC.md`](docs/SPEC_SYNC.md). The **Spec sync** badge above is when
that check last ran, not when the repo was last committed to: a check that finds
nothing to sync leaves no commit. Click it for the date of the latest run.

---

## Support

| Aspect              | Supported                                                  |
| ------------------- | ---------------------------------------------------------- |
| PHP                 | 8.3, 8.4 (tested in CI)                                    |
| Stability           | Pre-GA `0.x` — the public surface may change before `1.0.0` |
| `Factuarea-Version` | `2026-10-01` (pinned, sent on every request)              |

Full runtime-support matrix and the deprecation / breaking-change policy live in
[`SUPPORT.md`](SUPPORT.md).

---

## Development

This SDK is generated with [Speakeasy](https://www.speakeasy.com/) from the pinned
OpenAPI document in [`spec/openapi.json`](spec/openapi.json). Generated code lives
in `src/` (managed by Speakeasy); hand-written runtime helpers live in
`src/Custom/` and are never overwritten by regeneration. See
[`docs/REGENERATION.md`](docs/REGENERATION.md) for how to regenerate (and the
documented fallback to `openapi-generator`).

```bash
composer install
composer test   # PHPUnit, HTTP fully mocked — no network
composer stan -- src --level=5           # PHPStan, as CI runs it (phpstan.neon is generated without a level)
composer stan -- src/Custom --level=8    # hand-written code, stricter
```

---

## License

[MIT](LICENSE) © Factuarea. Contact: info@factuarea.com

<!-- Start Summary [summary] -->
## Summary

Factuarea Public API: Public REST API for invoicing in Spain — manage invoices, quotes, proformas, delivery notes, products, clients and webhooks.

## Authentication

The API authenticates with a secret **API key**, sent on every request as:

```
Authorization: Bearer fact_live_xxxxxxxxxxxxxxxxxxxxxxxx
```

or, alternatively, in the `X-API-Key` header. The key is issued from the Factuarea portal and must NEVER be exposed in public clients (browser, mobile apps).

## Environments: `live` and `test`

Each API key belongs to one of two environments, unambiguously identifiable by its **prefix**:

| Prefix | Environment | Data it operates on | External effects |
|---------|---------|---------------------------|------------------|
| `fact_live_` | **live** (production) | Your real company | Real: legal fiscal numbering, VeriFactu→AEAT, emails to clients, outbound webhooks |
| `fact_test_` | **test** (sandbox) | An isolated *sandbox* company | **Neutralized** (see below) |

The prefix is the **source of truth** for the environment: a `fact_test_` key always operates in test mode and a `fact_live_` key always in live. There is no request parameter that changes the environment — it is determined by the key.

### Data isolation (sandbox)

`fact_test_` keys operate on a dedicated **sandbox company** (a technical "twin company" of the account holder, automatically provisioned the first time test mode is used, which inherits the plan of your real company for faithful *feature-gating*). Thanks to per-company data isolation:

- Resources created with a `fact_test_` key are **not visible** from a `fact_live_` key, and vice versa.
- Test fiscal numbering uses the sandbox's own series and **never** consumes or alters the sequential numbering of your production series.

Both environments publish the same endpoints, but some that act on third parties, such as banking, SEPA remittances, payment gateway auto-invoicing and most webhook operations, answer `403` `module_not_available_in_sandbox` to a `fact_test_` key.

### External effects neutralized in test

When you operate with a `fact_test_` key (sandbox environment), outbound effects are **disabled** so you can test your integration without real consequences:

- **VeriFactu**: the Alta record is created locally, but **not transmitted to AEAT**.
- **Email**: document emails are **not delivered** to real recipients.
- **Webhooks**: events are **not delivered** to your external HTTP endpoints.

In `live`, all these effects fire normally.

> **Recommendation**: always integrate and test first with a `fact_test_` key. Once your flow works, switch to the `fact_live_` prefix to operate in production.
<!-- End Summary [summary] -->

<!-- Start Table of Contents [toc] -->
## Table of Contents
<!-- $toc-max-depth=2 -->
* [Factuarea PHP SDK](#factuarea-php-sdk)
  * [Installation](#installation)
  * [Quickstart](#quickstart)
  * [Sandbox (test mode)](#sandbox-test-mode)
  * [Runtime features](#runtime-features)
  * [API reference](#api-reference)
  * [Versioning](#versioning)
  * [Support](#support)
  * [Development](#development)
  * [License](#license)
  * [Authentication](#authentication)
  * [Environments: `live` and `test`](#environments-live-and-test)
  * [SDK Installation](#sdk-installation)
  * [SDK Example Usage](#sdk-example-usage)
  * [Authentication](#authentication-1)
  * [Available Resources and Operations](#available-resources-and-operations)
  * [Retries](#retries)
  * [Error Handling](#error-handling)
  * [Server Selection](#server-selection)

<!-- End Table of Contents [toc] -->

<!-- Start SDK Installation [installation] -->
## SDK Installation

> [!TIP]
> To finish publishing your SDK you must [run your first generation action](https://www.speakeasy.com/docs/github-setup#step-by-step-guide).


The SDK relies on [Composer](https://getcomposer.org/) to manage its dependencies.

To install the SDK first add the below to your `composer.json` file:

```json
{
    "repositories": [
        {
            "type": "github",
            "url": "<UNSET>.git"
        }
    ],
    "require": {
        "factuarea/factuarea-php": "*"
    }
}
```

Then run the following command:

```bash
composer update
```
<!-- End SDK Installation [installation] -->

<!-- Start SDK Example Usage [usage] -->
## SDK Example Usage

### Read the calling credential

Tells which account and which companies the API key reaches.

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->account->publicApiV1AccountShow(
    factuareaVersion: LocalDate::parse('2026-06-01')
);

if ($response->object !== null) {
    // handle response
}
```

### Read the documents above the plan limit

The account identifier is the `data->account->id` of the previous response.

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->account->publicApiV1AccountDocumentOverage(
    account: 'b423657e-576a-45eb-8951-83203126b31f',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
<!-- End SDK Example Usage [usage] -->

<!-- Start Authentication [security] -->
## Authentication

### Per-Client Security Schemes

This SDK supports the following security schemes globally:

| Name         | Type   | Scheme      |
| ------------ | ------ | ----------- |
| `bearerAuth` | http   | HTTP Bearer |
| `apiKeyAuth` | apiKey | API key     |

You can set the security parameters through the `setSecurity` function on the `SDKBuilder` when initializing the SDK. The selected scheme will be used by default to authenticate with the API for all operations that support it. For example:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->bankRuleProposals->publicApiV1BankRuleProposalsAccept(
    company: 'c8025ef0-ed09-433f-a599-76659c969c1e',
    bankRuleProposal: 'fc3f0a82-d90e-4cf5-ba79-6ab83b6255b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Per-Operation Security Schemes

Some operations in this SDK require the security scheme to be specified at the request level. For example:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()->build();


$requestSecurity = new Operations\CrmGetOAuthCredentialContextSecurity(
    oAuth2: '<YOUR_O_AUTH2_HERE>',
);

$response = $sdk->crmCredentialContext->crmGetOAuthCredentialContext(
    security: $requestSecurity,
    company: '7a5f6c73-041c-4f07-9baa-79a964f79d73',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
<!-- End Authentication [security] -->

<!-- Start Available Resources and Operations [operations] -->
## Available Resources and Operations

<details open>
<summary>Available methods</summary>

### [AbsenceBalances](docs/sdks/absencebalances/README.md)

* [publicApiV1AbsenceBalancesList](docs/sdks/absencebalances/README.md#publicapiv1absencebalanceslist) - List all absence balances
* [publicApiV1AbsenceBalancesShow](docs/sdks/absencebalances/README.md#publicapiv1absencebalancesshow) - Retrieve an absence balance

### [AbsenceCalendar](docs/sdks/absencecalendar/README.md)

* [publicApiV1AbsenceCalendarShow](docs/sdks/absencecalendar/README.md#publicapiv1absencecalendarshow) - Get the team absence calendar

### [AbsencePolicies](docs/sdks/absencepolicies/README.md)

* [publicApiV1AbsencePoliciesArchive](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesarchive) - Archive an absence policy
* [publicApiV1AbsencePoliciesAssign](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesassign) - Assign a policy to employees
* [publicApiV1AbsencePoliciesCarryover](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciescarryover) - Configure a policy’s year-end carryover
* [publicApiV1AbsencePoliciesCreate](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciescreate) - Create an absence policy
* [publicApiV1AbsencePoliciesList](docs/sdks/absencepolicies/README.md#publicapiv1absencepolicieslist) - List all absence policies
* [publicApiV1AbsencePoliciesAssignments](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesassignments) - List a policy’s assigned employees
* [publicApiV1AbsencePoliciesShow](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesshow) - Retrieve an absence policy
* [publicApiV1AbsencePoliciesUpdate](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesupdate) - Update an absence policy
* [publicApiV1AbsencePoliciesUnarchive](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesunarchive) - Unarchive an absence policy
* [publicApiV1AbsencePoliciesUnassign](docs/sdks/absencepolicies/README.md#publicapiv1absencepoliciesunassign) - Unassign a policy from employees

### [AbsenceRequests](docs/sdks/absencerequests/README.md)

* [publicApiV1AbsenceRequestsApprove](docs/sdks/absencerequests/README.md#publicapiv1absencerequestsapprove) - Approve an absence request
* [publicApiV1AbsenceRequestsCancel](docs/sdks/absencerequests/README.md#publicapiv1absencerequestscancel) - Cancel an absence request
* [publicApiV1AbsenceRequestsCreate](docs/sdks/absencerequests/README.md#publicapiv1absencerequestscreate) - Create an absence request
* [publicApiV1AbsenceRequestsList](docs/sdks/absencerequests/README.md#publicapiv1absencerequestslist) - List all absence requests
* [publicApiV1AbsenceRequestsReject](docs/sdks/absencerequests/README.md#publicapiv1absencerequestsreject) - Reject an absence request
* [publicApiV1AbsenceRequestsShow](docs/sdks/absencerequests/README.md#publicapiv1absencerequestsshow) - Retrieve an absence request

### [AbsenceTypes](docs/sdks/absencetypes/README.md)

* [publicApiV1AbsenceTypesArchive](docs/sdks/absencetypes/README.md#publicapiv1absencetypesarchive) - Archive an absence type
* [publicApiV1AbsenceTypesCreate](docs/sdks/absencetypes/README.md#publicapiv1absencetypescreate) - Create an absence type
* [publicApiV1AbsenceTypesList](docs/sdks/absencetypes/README.md#publicapiv1absencetypeslist) - List all absence types
* [publicApiV1AbsenceTypesShow](docs/sdks/absencetypes/README.md#publicapiv1absencetypesshow) - Retrieve an absence type
* [publicApiV1AbsenceTypesUpdate](docs/sdks/absencetypes/README.md#publicapiv1absencetypesupdate) - Update an absence type
* [publicApiV1AbsenceTypesUnarchive](docs/sdks/absencetypes/README.md#publicapiv1absencetypesunarchive) - Unarchive an absence type

### [Account](docs/sdks/account/README.md)

* [publicApiV1AccountBilling](docs/sdks/account/README.md#publicapiv1accountbilling) - Retrieve account billing details
* [publicApiV1AccountDocumentOverage](docs/sdks/account/README.md#publicapiv1accountdocumentoverage) - Retrieve the document overage of the account
* [publicApiV1AccountUsage](docs/sdks/account/README.md#publicapiv1accountusage) - Retrieve account usage for the current period
* [publicApiV1AccountShow](docs/sdks/account/README.md#publicapiv1accountshow) - Retrieve the calling credential
* [publicApiV1AccountProvisioningUsage](docs/sdks/account/README.md#publicapiv1accountprovisioningusage) - Retrieve provisioning usage
* [publicApiV1AccountVerifyCensus](docs/sdks/account/README.md#publicapiv1accountverifycensus) - Verify account against the AEAT census

#### [Account.ApiKeys](docs/sdks/apikeys/README.md)

* [publicApiV1AccountApiKeysCreate](docs/sdks/apikeys/README.md#publicapiv1accountapikeyscreate) - Create an API key
* [publicApiV1AccountApiKeysList](docs/sdks/apikeys/README.md#publicapiv1accountapikeyslist) - List your API keys
* [publicApiV1AccountApiKeysUsage](docs/sdks/apikeys/README.md#publicapiv1accountapikeysusage) - Retrieve the daily usage of an API key
* [publicApiV1AccountApiKeysRevoke](docs/sdks/apikeys/README.md#publicapiv1accountapikeysrevoke) - Revoke an API key
* [publicApiV1AccountApiKeysRotateSecret](docs/sdks/apikeys/README.md#publicapiv1accountapikeysrotatesecret) - Rotate an API key secret
* [publicApiV1AccountApiKeysShow](docs/sdks/apikeys/README.md#publicapiv1accountapikeysshow) - Retrieve an API key
* [publicApiV1AccountApiKeysUpdateNifScope](docs/sdks/apikeys/README.md#publicapiv1accountapikeysupdatenifscope) - Change the tax IDs an API key reaches

#### [Account.ConnectReturnDomains](docs/sdks/connectreturndomains/README.md)

* [publicApiV1AccountConnectReturnDomainsCreate](docs/sdks/connectreturndomains/README.md#publicapiv1accountconnectreturndomainscreate) - Add a Stripe Connect return domain
* [publicApiV1AccountConnectReturnDomainsList](docs/sdks/connectreturndomains/README.md#publicapiv1accountconnectreturndomainslist) - List Stripe Connect return domains
* [publicApiV1AccountConnectReturnDomainsDelete](docs/sdks/connectreturndomains/README.md#publicapiv1accountconnectreturndomainsdelete) - Remove a Stripe Connect return domain

#### [Account.Invitations](docs/sdks/invitations/README.md)

* [publicApiV1AccountInvitationsCancel](docs/sdks/invitations/README.md#publicapiv1accountinvitationscancel) - Revoke an account invitation
* [publicApiV1AccountInvitationsShow](docs/sdks/invitations/README.md#publicapiv1accountinvitationsshow) - Retrieve an account invitation
* [publicApiV1AccountInvitationsCreate](docs/sdks/invitations/README.md#publicapiv1accountinvitationscreate) - Send an account invitation
* [publicApiV1AccountInvitationsList](docs/sdks/invitations/README.md#publicapiv1accountinvitationslist) - List account invitations
* [publicApiV1AccountInvitationsResend](docs/sdks/invitations/README.md#publicapiv1accountinvitationsresend) - Resend an account invitation

#### [Account.Members](docs/sdks/members/README.md)

* [publicApiV1AccountMembersCreate](docs/sdks/members/README.md#publicapiv1accountmemberscreate) - Add a member to the account
* [publicApiV1AccountMembersList](docs/sdks/members/README.md#publicapiv1accountmemberslist) - List account members
* [publicApiV1AccountMembersUpdate](docs/sdks/members/README.md#publicapiv1accountmembersupdate) - Change an account member role
* [publicApiV1AccountMembersDelete](docs/sdks/members/README.md#publicapiv1accountmembersdelete) - Remove a member from the account
* [publicApiV1AccountMembersShow](docs/sdks/members/README.md#publicapiv1accountmembersshow) - Retrieve an account member

##### [Account.Members.Grants](docs/sdks/grants/README.md)

* [publicApiV1AccountMembersGrantsList](docs/sdks/grants/README.md#publicapiv1accountmembersgrantslist) - List the grants of an account member
* [publicApiV1AccountMembersGrantsDelete](docs/sdks/grants/README.md#publicapiv1accountmembersgrantsdelete) - Revoke an account member grant
* [publicApiV1AccountMembersGrantsUpdate](docs/sdks/grants/README.md#publicapiv1accountmembersgrantsupdate) - Set an account member grant
* [publicApiV1AccountMembersGrantsShow](docs/sdks/grants/README.md#publicapiv1accountmembersgrantsshow) - Retrieve an account member grant

##### [Account.Members.ModuleAccess](docs/sdks/moduleaccess/README.md)

* [publicApiV1AccountMembersModuleAccessShow](docs/sdks/moduleaccess/README.md#publicapiv1accountmembersmoduleaccessshow) - Retrieve a member module access level
* [publicApiV1AccountMembersModuleAccessUpdate](docs/sdks/moduleaccess/README.md#publicapiv1accountmembersmoduleaccessupdate) - Set a member module access level

#### [Account.NifTransfers](docs/sdks/niftransfers/README.md)

* [publicApiV1AccountNifTransfersAccept](docs/sdks/niftransfers/README.md#publicapiv1accountniftransfersaccept) - Accept a tax ID transfer
* [publicApiV1AccountNifTransfersCreate](docs/sdks/niftransfers/README.md#publicapiv1accountniftransferscreate) - Issue a tax ID transfer
* [publicApiV1AccountNifTransfersList](docs/sdks/niftransfers/README.md#publicapiv1accountniftransferslist) - List issued tax ID transfers
* [publicApiV1AccountNifTransfersRevoke](docs/sdks/niftransfers/README.md#publicapiv1accountniftransfersrevoke) - Revoke a tax ID transfer

#### [Account.Owner](docs/sdks/owner/README.md)

* [publicApiV1AccountOwnerTransfer](docs/sdks/owner/README.md#publicapiv1accountownertransfer) - Transfer account ownership

#### [Account.Personalization](docs/sdks/personalization/README.md)

* [publicApiV1AccountPersonalizationTemplates](docs/sdks/personalization/README.md#publicapiv1accountpersonalizationtemplates) - List available personalization templates
* [publicApiV1AccountPersonalizationUpdate](docs/sdks/personalization/README.md#publicapiv1accountpersonalizationupdate) - Update account personalization

#### [Account.RequestLogs](docs/sdks/accountrequestlogs/README.md)

* [publicApiV1AccountRequestLogsList](docs/sdks/accountrequestlogs/README.md#publicapiv1accountrequestlogslist) - List your account API request logs
* [publicApiV1AccountRequestLogsShow](docs/sdks/accountrequestlogs/README.md#publicapiv1accountrequestlogsshow) - Retrieve an account API request log

#### [Account.Webhooks](docs/sdks/webhooks/README.md)

* [publicApiV1AccountWebhooksCreate](docs/sdks/webhooks/README.md#publicapiv1accountwebhookscreate) - Create an account webhook endpoint
* [publicApiV1AccountWebhooksList](docs/sdks/webhooks/README.md#publicapiv1accountwebhookslist) - List account webhook endpoints
* [publicApiV1AccountWebhooksDelete](docs/sdks/webhooks/README.md#publicapiv1accountwebhooksdelete) - Delete an account webhook endpoint
* [publicApiV1AccountWebhooksShow](docs/sdks/webhooks/README.md#publicapiv1accountwebhooksshow) - Retrieve an account webhook endpoint
* [publicApiV1AccountWebhooksUpdate](docs/sdks/webhooks/README.md#publicapiv1accountwebhooksupdate) - Update an account webhook endpoint
* [publicApiV1AccountWebhooksRotateSecret](docs/sdks/webhooks/README.md#publicapiv1accountwebhooksrotatesecret) - Rotate an account webhook secret
* [publicApiV1AccountWebhooksTest](docs/sdks/webhooks/README.md#publicapiv1accountwebhookstest) - Send a test event to an account webhook endpoint

##### [Account.Webhooks.Deliveries](docs/sdks/webhooksdeliveries/README.md)

* [publicApiV1AccountWebhooksDeliveriesList](docs/sdks/webhooksdeliveries/README.md#publicapiv1accountwebhooksdeliverieslist) - List account webhook deliveries
* [publicApiV1AccountWebhooksDeliveriesRetry](docs/sdks/webhooksdeliveries/README.md#publicapiv1accountwebhooksdeliveriesretry) - Retry an account webhook delivery
* [publicApiV1AccountWebhooksDeliveriesShow](docs/sdks/webhooksdeliveries/README.md#publicapiv1accountwebhooksdeliveriesshow) - Retrieve an account webhook delivery

### [AdditionalNifSeats](docs/sdks/additionalnifseats/README.md)

* [publicApiV1AdditionalNifSeatsStatus](docs/sdks/additionalnifseats/README.md#publicapiv1additionalnifseatsstatus) - Retrieve the additional tax ID seats
* [publicApiV1AdditionalNifSeatsUpdate](docs/sdks/additionalnifseats/README.md#publicapiv1additionalnifseatsupdate) - Set the contracted additional tax ID seats
* [publicApiV1AdditionalNifSeatsPreview](docs/sdks/additionalnifseats/README.md#publicapiv1additionalnifseatspreview) - Preview a change of the additional tax ID seats

### [Agenda](docs/sdks/agenda/README.md)

* [publicApiV1AgendaList](docs/sdks/agenda/README.md#publicapiv1agendalist) - List agenda items

### [Automations.Catalog](docs/sdks/catalog/README.md)

* [publicApiV1AutomationsCatalogShow](docs/sdks/catalog/README.md#publicapiv1automationscatalogshow) - Retrieve the automation catalog
* [publicApiV1AutomationsCatalogTriggerFields](docs/sdks/catalog/README.md#publicapiv1automationscatalogtriggerfields) - Retrieve the evaluable fields of a trigger

### [Automations.Rules](docs/sdks/rules/README.md)

* [publicApiV1AutomationsRulesActivate](docs/sdks/rules/README.md#publicapiv1automationsrulesactivate) - Activate an automation rule
* [publicApiV1AutomationsRulesCreate](docs/sdks/rules/README.md#publicapiv1automationsrulescreate) - Create an automation rule
* [publicApiV1AutomationsRulesList](docs/sdks/rules/README.md#publicapiv1automationsruleslist) - List your automation rules
* [publicApiV1AutomationsRulesDelete](docs/sdks/rules/README.md#publicapiv1automationsrulesdelete) - Delete an automation rule
* [publicApiV1AutomationsRulesShow](docs/sdks/rules/README.md#publicapiv1automationsrulesshow) - Retrieve an automation rule
* [publicApiV1AutomationsRulesUpdate](docs/sdks/rules/README.md#publicapiv1automationsrulesupdate) - Update an automation rule
* [publicApiV1AutomationsRulesDryRun](docs/sdks/rules/README.md#publicapiv1automationsrulesdryrun) - Dry-run an automation rule
* [publicApiV1AutomationsRulesPause](docs/sdks/rules/README.md#publicapiv1automationsrulespause) - Pause an automation rule

#### [Automations.Rules.Versions](docs/sdks/versions/README.md)

* [publicApiV1AutomationsRulesVersionsList](docs/sdks/versions/README.md#publicapiv1automationsrulesversionslist) - List the versions of an automation rule
* [publicApiV1AutomationsRulesVersionsShow](docs/sdks/versions/README.md#publicapiv1automationsrulesversionsshow) - Retrieve a version of an automation rule

### [Automations.Runs](docs/sdks/runs/README.md)

* [publicApiV1AutomationsRunsList](docs/sdks/runs/README.md#publicapiv1automationsrunslist) - List automation runs
* [publicApiV1AutomationsRunsReplay](docs/sdks/runs/README.md#publicapiv1automationsrunsreplay) - Replay the parked steps of an automation run
* [publicApiV1AutomationsRunsShow](docs/sdks/runs/README.md#publicapiv1automationsrunsshow) - Retrieve an automation run

#### [Automations.Runs.Steps](docs/sdks/steps/README.md)

* [publicApiV1AutomationsRunsStepsList](docs/sdks/steps/README.md#publicapiv1automationsrunsstepslist) - List the steps of an automation run
* [publicApiV1AutomationsRunsStepsReplay](docs/sdks/steps/README.md#publicapiv1automationsrunsstepsreplay) - Replay one step of an automation run

### [Automations.Stats](docs/sdks/stats/README.md)

* [publicApiV1AutomationsStatsShow](docs/sdks/stats/README.md#publicapiv1automationsstatsshow) - Retrieve automation run statistics

### [Automations.Usage](docs/sdks/usage/README.md)

* [publicApiV1AutomationsUsageShow](docs/sdks/usage/README.md#publicapiv1automationsusageshow) - Retrieve automation usage

### [BankAccounts](docs/sdks/bankaccounts/README.md)

* [publicApiV1BankAccountsArchive](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountsarchive) - Archive a bank account
* [publicApiV1BankAccountsCreate](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountscreate) - Create a bank account
* [publicApiV1BankAccountsList](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountslist) - List bank accounts
* [publicApiV1BankAccountsSetDefault](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountssetdefault) - Set the default bank account
* [publicApiV1BankAccountsShow](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountsshow) - Retrieve a bank account
* [publicApiV1BankAccountsUpdate](docs/sdks/bankaccounts/README.md#publicapiv1bankaccountsupdate) - Update a bank account

### [BankConnectionAccounts](docs/sdks/bankconnectionaccounts/README.md)

* [publicApiV1BankConnectionAccountsLink](docs/sdks/bankconnectionaccounts/README.md#publicapiv1bankconnectionaccountslink) - Link a bank account
* [publicApiV1BankConnectionAccountsUnlink](docs/sdks/bankconnectionaccounts/README.md#publicapiv1bankconnectionaccountsunlink) - Unlink a bank account
* [publicApiV1BankConnectionAccountsList](docs/sdks/bankconnectionaccounts/README.md#publicapiv1bankconnectionaccountslist) - List the accounts of a bank connection

### [BankConnectionAuthorizations](docs/sdks/bankconnectionauthorizations/README.md)

* [publicApiV1BankConnectionAuthorizationsShow](docs/sdks/bankconnectionauthorizations/README.md#publicapiv1bankconnectionauthorizationsshow) - Retrieve a bank connection authorization
* [publicApiV1BankConnectionAuthorizationsCreate](docs/sdks/bankconnectionauthorizations/README.md#publicapiv1bankconnectionauthorizationscreate) - Start a bank connection

### [BankConnections](docs/sdks/bankconnections/README.md)

* [publicApiV1BankConnectionsList](docs/sdks/bankconnections/README.md#publicapiv1bankconnectionslist) - List bank connections
* [publicApiV1BankConnectionsReauthorize](docs/sdks/bankconnections/README.md#publicapiv1bankconnectionsreauthorize) - Reauthorize a bank connection
* [publicApiV1BankConnectionsRevoke](docs/sdks/bankconnections/README.md#publicapiv1bankconnectionsrevoke) - Revoke a bank connection
* [publicApiV1BankConnectionsShow](docs/sdks/bankconnections/README.md#publicapiv1bankconnectionsshow) - Retrieve a bank connection
* [publicApiV1BankConnectionsSync](docs/sdks/bankconnections/README.md#publicapiv1bankconnectionssync) - Synchronize a bank connection now

### [BankDetectionFindings](docs/sdks/bankdetectionfindings/README.md)

* [publicApiV1BankDetectionFindingsConfirm](docs/sdks/bankdetectionfindings/README.md#publicapiv1bankdetectionfindingsconfirm) - Confirm a bank detection finding
* [publicApiV1BankDetectionFindingsDismiss](docs/sdks/bankdetectionfindings/README.md#publicapiv1bankdetectionfindingsdismiss) - Dismiss a bank detection finding
* [publicApiV1BankDetectionFindingsList](docs/sdks/bankdetectionfindings/README.md#publicapiv1bankdetectionfindingslist) - List bank detection findings
* [publicApiV1BankDetectionFindingsShow](docs/sdks/bankdetectionfindings/README.md#publicapiv1bankdetectionfindingsshow) - Retrieve a bank detection finding

### [BankInstitutions](docs/sdks/bankinstitutions/README.md)

* [publicApiV1BankInstitutionsList](docs/sdks/bankinstitutions/README.md#publicapiv1bankinstitutionslist) - List the banks you can connect

### [BankInternalTransfers](docs/sdks/bankinternaltransfers/README.md)

* [publicApiV1BankInternalTransfersList](docs/sdks/bankinternaltransfers/README.md#publicapiv1bankinternaltransferslist) - List own-account bank transfers
* [publicApiV1BankInternalTransfersShow](docs/sdks/bankinternaltransfers/README.md#publicapiv1bankinternaltransfersshow) - Retrieve an own-account bank transfer

### [BankLoans](docs/sdks/bankloans/README.md)

* [publicApiV1BankLoansEarlyRepayment](docs/sdks/bankloans/README.md#publicapiv1bankloansearlyrepayment) - Apply an early repayment to a bank loan
* [publicApiV1BankLoansArchive](docs/sdks/bankloans/README.md#publicapiv1bankloansarchive) - Archive a bank loan
* [publicApiV1BankLoansCreate](docs/sdks/bankloans/README.md#publicapiv1bankloanscreate) - Create a bank loan
* [publicApiV1BankLoansList](docs/sdks/bankloans/README.md#publicapiv1bankloanslist) - List bank loans
* [publicApiV1BankLoansSchedulePreview](docs/sdks/bankloans/README.md#publicapiv1bankloansschedulepreview) - Preview the schedule of a bank loan
* [publicApiV1BankLoansShow](docs/sdks/bankloans/README.md#publicapiv1bankloansshow) - Retrieve a bank loan
* [publicApiV1BankLoansUpdate](docs/sdks/bankloans/README.md#publicapiv1bankloansupdate) - Update a bank loan

#### [BankLoans.Installments](docs/sdks/installments/README.md)

* [publicApiV1BankLoansInstallmentsList](docs/sdks/installments/README.md#publicapiv1bankloansinstallmentslist) - List the installments of a bank loan
* [publicApiV1BankLoansInstallmentsUpdate](docs/sdks/installments/README.md#publicapiv1bankloansinstallmentsupdate) - Update an installment of a bank loan

### [BankPayments](docs/sdks/bankpayments/README.md)

* [publicApiV1BankPaymentsApprove](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentsapprove) - Approve a bank payment batch
* [publicApiV1BankPaymentsCancel](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentscancel) - Cancel a bank payment
* [publicApiV1BankPaymentsCreate](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentscreate) - Create a bank payment
* [publicApiV1BankPaymentsList](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentslist) - List bank payments
* [publicApiV1BankPaymentsShow](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentsshow) - Retrieve a bank payment
* [publicApiV1BankPaymentsVerifyPayees](docs/sdks/bankpayments/README.md#publicapiv1bankpaymentsverifypayees) - Verify the payees of a bank payment

### [BankPosition](docs/sdks/bankposition/README.md)

* [publicApiV1BankPositionShow](docs/sdks/bankposition/README.md#publicapiv1bankpositionshow) - Retrieve the bank position

### [BankReconciliationBatches](docs/sdks/bankreconciliationbatches/README.md)

* [publicApiV1BankReconciliationBatchesCreate](docs/sdks/bankreconciliationbatches/README.md#publicapiv1bankreconciliationbatchescreate) - Create a bank reconciliation batch
* [publicApiV1BankReconciliationBatchesShow](docs/sdks/bankreconciliationbatches/README.md#publicapiv1bankreconciliationbatchesshow) - Retrieve a bank reconciliation batch

### [BankReconciliations](docs/sdks/bankreconciliations/README.md)

* [publicApiV1BankReconciliationsPreview](docs/sdks/bankreconciliations/README.md#publicapiv1bankreconciliationspreview) - Preview a bank reconciliation

### [BankRuleProposals](docs/sdks/bankruleproposals/README.md)

* [publicApiV1BankRuleProposalsAccept](docs/sdks/bankruleproposals/README.md#publicapiv1bankruleproposalsaccept) - Accept a bank rule proposal
* [publicApiV1BankRuleProposalsDismiss](docs/sdks/bankruleproposals/README.md#publicapiv1bankruleproposalsdismiss) - Dismiss a bank rule proposal
* [publicApiV1BankRuleProposalsList](docs/sdks/bankruleproposals/README.md#publicapiv1bankruleproposalslist) - List bank rule proposals

### [BankRules](docs/sdks/bankrules/README.md)

* [publicApiV1BankRulesCreate](docs/sdks/bankrules/README.md#publicapiv1bankrulescreate) - Create a bank rule
* [publicApiV1BankRulesList](docs/sdks/bankrules/README.md#publicapiv1bankruleslist) - List bank rules
* [publicApiV1BankRulesDelete](docs/sdks/bankrules/README.md#publicapiv1bankrulesdelete) - Delete a bank rule
* [publicApiV1BankRulesShow](docs/sdks/bankrules/README.md#publicapiv1bankrulesshow) - Retrieve a bank rule
* [publicApiV1BankRulesUpdate](docs/sdks/bankrules/README.md#publicapiv1bankrulesupdate) - Update a bank rule
* [publicApiV1BankRulesReorder](docs/sdks/bankrules/README.md#publicapiv1bankrulesreorder) - Reorder the bank rules

### [BankSettlementGroups](docs/sdks/banksettlementgroups/README.md)

* [publicApiV1BankSettlementGroupsList](docs/sdks/banksettlementgroups/README.md#publicapiv1banksettlementgroupslist) - List bank settlement groups
* [publicApiV1BankSettlementGroupsShow](docs/sdks/banksettlementgroups/README.md#publicapiv1banksettlementgroupsshow) - Retrieve a bank settlement group

### [BankStatements](docs/sdks/bankstatements/README.md)

* [publicApiV1BankStatementsImportConfirm](docs/sdks/bankstatements/README.md#publicapiv1bankstatementsimportconfirm) - Confirm a statement import
* [publicApiV1BankStatementsDelete](docs/sdks/bankstatements/README.md#publicapiv1bankstatementsdelete) - Delete a bank statement
* [publicApiV1BankStatementsShow](docs/sdks/bankstatements/README.md#publicapiv1bankstatementsshow) - Retrieve a bank statement
* [publicApiV1BankStatementsList](docs/sdks/bankstatements/README.md#publicapiv1bankstatementslist) - List bank statements
* [publicApiV1BankStatementsImportPreview](docs/sdks/bankstatements/README.md#publicapiv1bankstatementsimportpreview) - Preview a statement import

### [BankTransactionAttachments](docs/sdks/banktransactionattachments/README.md)

* [publicApiV1BankTransactionAttachmentsDelete](docs/sdks/banktransactionattachments/README.md#publicapiv1banktransactionattachmentsdelete) - Delete an attachment of a bank movement
* [publicApiV1BankTransactionAttachmentsDownload](docs/sdks/banktransactionattachments/README.md#publicapiv1banktransactionattachmentsdownload) - Download an attachment of a bank movement
* [publicApiV1BankTransactionAttachmentsList](docs/sdks/banktransactionattachments/README.md#publicapiv1banktransactionattachmentslist) - List the attachments of a bank movement
* [publicApiV1BankTransactionAttachmentsUpload](docs/sdks/banktransactionattachments/README.md#publicapiv1banktransactionattachmentsupload) - Upload an attachment to a bank movement

### [BankTransactions](docs/sdks/banktransactions/README.md)

* [publicApiV1BankTransactionsCategorize](docs/sdks/banktransactions/README.md#publicapiv1banktransactionscategorize) - Categorize a bank movement
* [publicApiV1BankTransactionsCreateExpense](docs/sdks/banktransactions/README.md#publicapiv1banktransactionscreateexpense) - Create the expense of a bank movement
* [publicApiV1BankTransactionsCreateManual](docs/sdks/banktransactions/README.md#publicapiv1banktransactionscreatemanual) - Create a manual bank movement
* [publicApiV1BankTransactionsList](docs/sdks/banktransactions/README.md#publicapiv1banktransactionslist) - List bank movements
* [publicApiV1BankTransactionsDeleteManual](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsdeletemanual) - Delete a manual bank movement
* [publicApiV1BankTransactionsShow](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsshow) - Retrieve a bank movement
* [publicApiV1BankTransactionsUpdate](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsupdate) - Update a bank movement
* [publicApiV1BankTransactionsReconciliationSuggestionsDismiss](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsreconciliationsuggestionsdismiss) - Dismiss a reconciliation suggestion
* [publicApiV1BankTransactionsExport](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsexport) - Export bank movements
* [publicApiV1BankTransactionsSuggestions](docs/sdks/banktransactions/README.md#publicapiv1banktransactionssuggestions) - List the suggestions of a bank movement
* [publicApiV1BankTransactionsIgnore](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsignore) - Ignore a bank movement
* [publicApiV1BankTransactionsReconciliationSuggestions](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsreconciliationsuggestions) - List the reconciliation suggestions of a bank movement
* [publicApiV1BankTransactionsAllocations](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsallocations) - List the allocations of a bank movement
* [publicApiV1BankTransactionsReconcile](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsreconcile) - Reconcile a bank movement
* [publicApiV1BankTransactionsRestore](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsrestore) - Restore an ignored bank movement
* [publicApiV1BankTransactionsSplit](docs/sdks/banktransactions/README.md#publicapiv1banktransactionssplit) - Split a bank movement
* [publicApiV1BankTransactionsSuggestCategories](docs/sdks/banktransactions/README.md#publicapiv1banktransactionssuggestcategories) - Suggest categories for bank movements with AI
* [publicApiV1BankTransactionsUnreconcile](docs/sdks/banktransactions/README.md#publicapiv1banktransactionsunreconcile) - Undo the reconciliation of a bank movement

### [Carriers](docs/sdks/carriers/README.md)

* [publicApiV1CarriersCreate](docs/sdks/carriers/README.md#publicapiv1carrierscreate) - Create a carrier
* [publicApiV1CarriersList](docs/sdks/carriers/README.md#publicapiv1carrierslist) - List all carriers
* [publicApiV1CarriersDelete](docs/sdks/carriers/README.md#publicapiv1carriersdelete) - Delete a carrier
* [publicApiV1CarriersShow](docs/sdks/carriers/README.md#publicapiv1carriersshow) - Retrieve a carrier
* [publicApiV1CarriersUpdate](docs/sdks/carriers/README.md#publicapiv1carriersupdate) - Update a carrier
* [publicApiV1CarriersFindByCode](docs/sdks/carriers/README.md#publicapiv1carriersfindbycode) - Find a carrier by code

### [CollectionAccountAssignments](docs/sdks/collectionaccountassignments/README.md)

* [publicApiV1CollectionAccountAssignmentsInvoiceAssign](docs/sdks/collectionaccountassignments/README.md#publicapiv1collectionaccountassignmentsinvoiceassign) - Assign a collection account to an invoice
* [publicApiV1CollectionAccountAssignmentsInvoiceRemove](docs/sdks/collectionaccountassignments/README.md#publicapiv1collectionaccountassignmentsinvoiceremove) - Remove the collection account of an invoice
* [publicApiV1CollectionAccountAssignmentsSeriesAssign](docs/sdks/collectionaccountassignments/README.md#publicapiv1collectionaccountassignmentsseriesassign) - Assign a collection account to a series
* [publicApiV1CollectionAccountAssignmentsSeriesRemove](docs/sdks/collectionaccountassignments/README.md#publicapiv1collectionaccountassignmentsseriesremove) - Remove the collection account of a series
* [publicApiV1CollectionAccountAssignmentsList](docs/sdks/collectionaccountassignments/README.md#publicapiv1collectionaccountassignmentslist) - List collection account assignments

### [Companies](docs/sdks/companies/README.md)

* [publicApiV1CompaniesActivateBatch](docs/sdks/companies/README.md#publicapiv1companiesactivatebatch) - Activate several tax IDs of the account
* [publicApiV1CompaniesActivate](docs/sdks/companies/README.md#publicapiv1companiesactivate) - Activate a tax ID of the account
* [publicApiV1CompaniesDeactivate](docs/sdks/companies/README.md#publicapiv1companiesdeactivate) - Deactivate a tax ID of the account
* [publicApiV1CompaniesDelete](docs/sdks/companies/README.md#publicapiv1companiesdelete) - Archive a tax ID of the account
* [publicApiV1CompaniesShow](docs/sdks/companies/README.md#publicapiv1companiesshow) - Retrieve a tax ID of the account
* [publicApiV1CompaniesUpdate](docs/sdks/companies/README.md#publicapiv1companiesupdate) - Update a tax ID of the account
* [publicApiV1CompaniesStats](docs/sdks/companies/README.md#publicapiv1companiesstats) - Retrieve invoicing statistics per company
* [publicApiV1CompaniesCreationStatus](docs/sdks/companies/README.md#publicapiv1companiescreationstatus) - Retrieve the creation status of a tax ID
* [publicApiV1CompaniesIssuingReadiness](docs/sdks/companies/README.md#publicapiv1companiesissuingreadiness) - Check whether a portfolio NIF can issue
* [publicApiV1CompaniesSeatChargePreview](docs/sdks/companies/README.md#publicapiv1companiesseatchargepreview) - Preview the seat charge of adding a company
* [publicApiV1CompaniesList](docs/sdks/companies/README.md#publicapiv1companieslist) - List the tax IDs of your account
* [publicApiV1CompaniesCreate](docs/sdks/companies/README.md#publicapiv1companiescreate) - Register a tax ID in the account
* [publicApiV1CompaniesVerifyCreation](docs/sdks/companies/README.md#publicapiv1companiesverifycreation) - Verify the creation of a tax ID

### [CompanyActivities](docs/sdks/companyactivities/README.md)

* [publicApiV1CompanyActivitiesList](docs/sdks/companyactivities/README.md#publicapiv1companyactivitieslist) - List the activities of a company

### [Contacts](docs/sdks/contacts/README.md)

* [publicApiV1ContactsArchive](docs/sdks/contacts/README.md#publicapiv1contactsarchive) - Archive a contact
* [publicApiV1ContactsAssignContactRole](docs/sdks/contacts/README.md#publicapiv1contactsassigncontactrole) - Assign a contact role
* [publicApiV1ContactsRemoveContactRole](docs/sdks/contacts/README.md#publicapiv1contactsremovecontactrole) - Remove a contact role
* [publicApiV1ContactsBulkArchive](docs/sdks/contacts/README.md#publicapiv1contactsbulkarchive) - Archive contacts in bulk
* [publicApiV1ContactsBulkChangeContactRoleStatus](docs/sdks/contacts/README.md#publicapiv1contactsbulkchangecontactrolestatus) - Change contact role status in bulk
* [publicApiV1ContactsBulkCreate](docs/sdks/contacts/README.md#publicapiv1contactsbulkcreate) - Create contacts in bulk
* [publicApiV1ContactsBulkDelete](docs/sdks/contacts/README.md#publicapiv1contactsbulkdelete) - Delete contacts in bulk
* [publicApiV1ContactsChangeContactRoleStatus](docs/sdks/contacts/README.md#publicapiv1contactschangecontactrolestatus) - Change a contact role status
* [publicApiV1ContactsCreate](docs/sdks/contacts/README.md#publicapiv1contactscreate) - Create a contact
* [publicApiV1ContactsList](docs/sdks/contacts/README.md#publicapiv1contactslist) - List contacts
* [publicApiV1ContactsDelete](docs/sdks/contacts/README.md#publicapiv1contactsdelete) - Delete a contact
* [publicApiV1ContactsShow](docs/sdks/contacts/README.md#publicapiv1contactsshow) - Retrieve a contact
* [publicApiV1ContactsUpdate](docs/sdks/contacts/README.md#publicapiv1contactsupdate) - Update a contact
* [publicApiV1ContactsImportTemplate](docs/sdks/contacts/README.md#publicapiv1contactsimporttemplate) - Download the contact import template
* [publicApiV1ContactsFindByExternalId](docs/sdks/contacts/README.md#publicapiv1contactsfindbyexternalid) - Find a contact by external ID
* [publicApiV1ContactsFindByTaxId](docs/sdks/contacts/README.md#publicapiv1contactsfindbytaxid) - Find a contact by tax ID
* [publicApiV1ContactsActivities](docs/sdks/contacts/README.md#publicapiv1contactsactivities) - List contact activity
* [publicApiV1ContactsOptions](docs/sdks/contacts/README.md#publicapiv1contactsoptions) - List contact filter options
* [publicApiV1ContactsStats](docs/sdks/contacts/README.md#publicapiv1contactsstats) - Get contact statistics
* [publicApiV1ContactsImport](docs/sdks/contacts/README.md#publicapiv1contactsimport) - Import contacts
* [publicApiV1ContactsPreviewImport](docs/sdks/contacts/README.md#publicapiv1contactspreviewimport) - Preview a contact import
* [publicApiV1ContactsRestore](docs/sdks/contacts/README.md#publicapiv1contactsrestore) - Restore an archived contact
* [publicApiV1ContactsSearch](docs/sdks/contacts/README.md#publicapiv1contactssearch) - Search contacts
* [publicApiV1ContactsUpdateBankAccounts](docs/sdks/contacts/README.md#publicapiv1contactsupdatebankaccounts) - Replace the bank accounts of a contact
* [publicApiV1ContactsUpdateCustomerProfile](docs/sdks/contacts/README.md#publicapiv1contactsupdatecustomerprofile) - Update a customer profile
* [publicApiV1ContactsUpdateSupplierProfile](docs/sdks/contacts/README.md#publicapiv1contactsupdatesupplierprofile) - Update a supplier profile
* [publicApiV1ContactsVerifyCensus](docs/sdks/contacts/README.md#publicapiv1contactsverifycensus) - Verify a contact against the AEAT census

#### [Contacts.Imports](docs/sdks/contactsimports/README.md)

* [publicApiV1ContactsImportsErrors](docs/sdks/contactsimports/README.md#publicapiv1contactsimportserrors) - Download contact import errors
* [publicApiV1ContactsImportsShow](docs/sdks/contactsimports/README.md#publicapiv1contactsimportsshow) - Retrieve a contact import

#### [Contacts.Logo](docs/sdks/logo/README.md)

* [publicApiV1ContactsLogoAccept](docs/sdks/logo/README.md#publicapiv1contactslogoaccept) - Accept a suggested contact logo
* [publicApiV1ContactsLogoRemove](docs/sdks/logo/README.md#publicapiv1contactslogoremove) - Remove a contact logo
* [publicApiV1ContactsLogoUpload](docs/sdks/logo/README.md#publicapiv1contactslogoupload) - Upload a contact logo
* [publicApiV1ContactsLogoSearch](docs/sdks/logo/README.md#publicapiv1contactslogosearch) - Look for a contact logo again

### [CrmAccessContext](docs/sdks/crmaccesscontext/README.md)

* [crmGetCrmAccessContext](docs/sdks/crmaccesscontext/README.md#crmgetcrmaccesscontext) - Retrieve your CRM access

### [CrmAccessPolicies](docs/sdks/crmaccesspolicies/README.md)

* [crmListCrmAccessPolicies](docs/sdks/crmaccesspolicies/README.md#crmlistcrmaccesspolicies) - List CRM permissions
* [crmSetCrmAccessPolicy](docs/sdks/crmaccesspolicies/README.md#crmsetcrmaccesspolicy) - Set the CRM permissions of a person

### [CrmActivities](docs/sdks/crmactivities/README.md)

* [crmCommentCrmActivity](docs/sdks/crmactivities/README.md#crmcommentcrmactivity) - Comment on an activity
* [crmCreateCrmActivity](docs/sdks/crmactivities/README.md#crmcreatecrmactivity) - Create an activity
* [crmListCrmActivities](docs/sdks/crmactivities/README.md#crmlistcrmactivities) - List activities
* [crmDeleteCrmActivityAttachment](docs/sdks/crmactivities/README.md#crmdeletecrmactivityattachment) - Remove an attachment from an activity
* [crmDownloadCrmActivityAttachment](docs/sdks/crmactivities/README.md#crmdownloadcrmactivityattachment) - Retrieve an attachment of an activity
* [crmGetCrmActivityCreateOriginal](docs/sdks/crmactivities/README.md#crmgetcrmactivitycreateoriginal) - Check the result of creating an activity
* [crmGetActivityResponseSla](docs/sdks/crmactivities/README.md#crmgetactivityresponsesla) - Retrieve the response time of an activity
* [publicApiV1CrmActivitiesStats](docs/sdks/crmactivities/README.md#publicapiv1crmactivitiesstats) - Retrieve activity statistics
* [crmGetCrmActivity](docs/sdks/crmactivities/README.md#crmgetcrmactivity) - Retrieve an activity
* [crmUpdateCrmActivity](docs/sdks/crmactivities/README.md#crmupdatecrmactivity) - Update an activity
* [crmLogCrmEmail](docs/sdks/crmactivities/README.md#crmlogcrmemail) - Log an email
* [crmTransitionCrmActivity](docs/sdks/crmactivities/README.md#crmtransitioncrmactivity) - Change the status of an activity
* [crmUploadCrmActivityAttachment](docs/sdks/crmactivities/README.md#crmuploadcrmactivityattachment) - Attach a file to an activity

### [CrmCaptureForms](docs/sdks/crmcaptureforms/README.md)

* [crmGetCaptureForm](docs/sdks/crmcaptureforms/README.md#crmgetcaptureform) - Retrieve a capture form
* [crmGetCaptureMetricsSummary](docs/sdks/crmcaptureforms/README.md#crmgetcapturemetricssummary) - Retrieve the metrics of all forms
* [crmGetCaptureMetrics](docs/sdks/crmcaptureforms/README.md#crmgetcapturemetrics) - Retrieve the metrics of a form
* [crmGetOriginalCaptureFormSave](docs/sdks/crmcaptureforms/README.md#crmgetoriginalcaptureformsave) - Check the result of saving a form
* [crmListCaptureForms](docs/sdks/crmcaptureforms/README.md#crmlistcaptureforms) - List capture forms
* [crmSaveCaptureForm](docs/sdks/crmcaptureforms/README.md#crmsavecaptureform) - Create or update a capture form
* [crmPrepareCaptureFormSave](docs/sdks/crmcaptureforms/README.md#crmpreparecaptureformsave) - Prepare a safe save of a form
* [crmPublishCaptureForm](docs/sdks/crmcaptureforms/README.md#crmpublishcaptureform) - Publish a capture form
* [crmReauthorizeCaptureForm](docs/sdks/crmcaptureforms/README.md#crmreauthorizecaptureform) - Change the person responsible for a form
* [crmRotateCaptureAccess](docs/sdks/crmcaptureforms/README.md#crmrotatecaptureaccess) - Renew the code of a form

### [CrmCaptureSubmissions](docs/sdks/crmcapturesubmissions/README.md)

* [crmGetServiceFormSubmission](docs/sdks/crmcapturesubmissions/README.md#crmgetserviceformsubmission) - Retrieve a form submission
* [crmListCaptureSubmissions](docs/sdks/crmcapturesubmissions/README.md#crmlistcapturesubmissions) - List form submissions
* [crmReplayCaptureSubmission](docs/sdks/crmcapturesubmissions/README.md#crmreplaycapturesubmission) - Retry a form submission
* [crmSubmitAuthenticatedCapture](docs/sdks/crmcapturesubmissions/README.md#crmsubmitauthenticatedcapture) - Send a submission to a form

### [CrmConfiguration](docs/sdks/crmconfiguration/README.md)

* [crmConfigurationArchiveFieldDefinition](docs/sdks/crmconfiguration/README.md#crmconfigurationarchivefielddefinition) - Archive a custom field
* [crmConfigurationEnableContactLifecycle](docs/sdks/crmconfiguration/README.md#crmconfigurationenablecontactlifecycle) - Turn on the stages of contacts
* [crmConfigurationExportCrmFieldValues](docs/sdks/crmconfiguration/README.md#crmconfigurationexportcrmfieldvalues) - Export the custom fields of a record
* [crmConfigurationGetCrmFieldValues](docs/sdks/crmconfiguration/README.md#crmconfigurationgetcrmfieldvalues) - Retrieve the custom fields of a record
* [crmConfigurationReplaceCrmFieldValues](docs/sdks/crmconfiguration/README.md#crmconfigurationreplacecrmfieldvalues) - Update the custom fields of a record
* [crmConfigurationGetCrmOptions](docs/sdks/crmconfiguration/README.md#crmconfigurationgetcrmoptions) - List the options of a field
* [crmConfigurationListCrmConfiguration](docs/sdks/crmconfiguration/README.md#crmconfigurationlistcrmconfiguration) - List custom fields
* [crmConfigurationPreviewCrmFieldValues](docs/sdks/crmconfiguration/README.md#crmconfigurationpreviewcrmfieldvalues) - Check the custom fields of a record
* [crmConfigurationSaveFieldDefinition](docs/sdks/crmconfiguration/README.md#crmconfigurationsavefielddefinition) - Create or update a custom field
* [crmConfigurationSaveFieldOption](docs/sdks/crmconfiguration/README.md#crmconfigurationsavefieldoption) - Create or update an option of a field

### [CrmContactLeads](docs/sdks/crmcontactleads/README.md)

* [crmAssignLead](docs/sdks/crmcontactleads/README.md#crmassignlead) - Assign a lead
* [crmBulkUpdateLeads](docs/sdks/crmcontactleads/README.md#crmbulkupdateleads) - Update leads in bulk
* [crmChangeLeadStage](docs/sdks/crmcontactleads/README.md#crmchangeleadstage) - Change the stage of a lead
* [crmDisqualifyLead](docs/sdks/crmcontactleads/README.md#crmdisqualifylead) - Discard a lead
* [crmExportLeadData](docs/sdks/crmcontactleads/README.md#crmexportleaddata) - Export the data of a lead
* [crmGetLeadHistory](docs/sdks/crmcontactleads/README.md#crmgetleadhistory) - List the history of a lead
* [crmGetLeadStats](docs/sdks/crmcontactleads/README.md#crmgetleadstats) - Retrieve lead statistics
* [crmFindLead](docs/sdks/crmcontactleads/README.md#crmfindlead) - Retrieve the lead of a contact
* [crmUpdateLead](docs/sdks/crmcontactleads/README.md#crmupdatelead) - Update a lead
* [crmPreviewLeadErasure](docs/sdks/crmcontactleads/README.md#crmpreviewleaderasure) - Preview the erasure of a lead
* [crmQualifyLead](docs/sdks/crmcontactleads/README.md#crmqualifylead) - Qualify a lead
* [crmRecordLeadConsent](docs/sdks/crmcontactleads/README.md#crmrecordleadconsent) - Record a consent of a lead
* [crmReopenLead](docs/sdks/crmcontactleads/README.md#crmreopenlead) - Reopen a lead

### [CrmContactPeople](docs/sdks/crmcontactpeople/README.md)

* [crmContactPeopleArchive](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplearchive) - Archive a contact person
* [crmContactPeopleCreate](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplecreate) - Create a contact person
* [crmContactPeopleIndex](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleindex) - List contact people
* [crmContactPeopleDuplicates](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleduplicates) - Find possible duplicates of a person
* [crmContactPeopleShow](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleshow) - Retrieve a contact person
* [crmContactPeopleUpdate](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleupdate) - Update a contact person
* [crmContactPeopleInteractions](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleinteractions) - Retrieve the interactions with a person
* [crmContactPeopleOptions](docs/sdks/crmcontactpeople/README.md#crmcontactpeopleoptions) - List options for contact people
* [crmContactPeopleMerge](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplemerge) - Merge two people
* [crmContactPeopleNormalize](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplenormalize) - Check the data of a person
* [crmContactPeopleMergePreview](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplemergepreview) - Preview the merge of two people
* [crmContactPeopleRelationships](docs/sdks/crmcontactpeople/README.md#crmcontactpeoplerelationships) - Set the relationships of a person

### [CrmCredentialContext](docs/sdks/crmcredentialcontext/README.md)

* [crmGetOAuthCredentialContext](docs/sdks/crmcredentialcontext/README.md#crmgetoauthcredentialcontext) - Retrieve the CRM credential context

### [CrmDocuments](docs/sdks/crmdocuments/README.md)

* [crmArchiveCommercialDocument](docs/sdks/crmdocuments/README.md#crmarchivecommercialdocument) - Archive a private document
* [crmDownloadCommercialDocument](docs/sdks/crmdocuments/README.md#crmdownloadcommercialdocument) - Download a private document
* [crmGetCommercialDocument](docs/sdks/crmdocuments/README.md#crmgetcommercialdocument) - Retrieve a private document
* [crmGetInvoiceConversionOriginal](docs/sdks/crmdocuments/README.md#crmgetinvoiceconversionoriginal) - Check the invoice created from a document
* [crmGetCommercialDocumentRestoreOriginal](docs/sdks/crmdocuments/README.md#crmgetcommercialdocumentrestoreoriginal) - Check the result of restoring a document
* [crmLinkCommercialDocument](docs/sdks/crmdocuments/README.md#crmlinkcommercialdocument) - Link a private document to a record
* [crmListCommercialDocuments](docs/sdks/crmdocuments/README.md#crmlistcommercialdocuments) - List private documents
* [crmUploadCommercialDocument](docs/sdks/crmdocuments/README.md#crmuploadcommercialdocument) - Upload a private document
* [crmRenameCommercialDocument](docs/sdks/crmdocuments/README.md#crmrenamecommercialdocument) - Rename a private document
* [crmReplaceCommercialDocumentVersion](docs/sdks/crmdocuments/README.md#crmreplacecommercialdocumentversion) - Upload a new version of a document
* [crmRestoreCommercialDocument](docs/sdks/crmdocuments/README.md#crmrestorecommercialdocument) - Restore a private document
* [crmRevokeCommercialDocumentShare](docs/sdks/crmdocuments/README.md#crmrevokecommercialdocumentshare) - Stop sharing a private document
* [crmShareCommercialDocument](docs/sdks/crmdocuments/README.md#crmsharecommercialdocument) - Share a private document

### [CrmEntityExports](docs/sdks/crmentityexports/README.md)

* [publicApiV1CrmEntityExportsDownload](docs/sdks/crmentityexports/README.md#publicapiv1crmentityexportsdownload) - Download a CRM export
* [publicApiV1CrmEntityExportsShow](docs/sdks/crmentityexports/README.md#publicapiv1crmentityexportsshow) - Retrieve a CRM export
* [publicApiV1CrmEntityExportsRequest](docs/sdks/crmentityexports/README.md#publicapiv1crmentityexportsrequest) - Request a CRM export

### [CrmForecast](docs/sdks/crmforecast/README.md)

* [exportCrmInsights](docs/sdks/crmforecast/README.md#exportcrminsights) - Export a sales report
* [getCrmForecast](docs/sdks/crmforecast/README.md#getcrmforecast) - Retrieve the sales forecast
* [getCrmSalesInsights](docs/sdks/crmforecast/README.md#getcrmsalesinsights) - Retrieve sales results
* [listStalledOpportunities](docs/sdks/crmforecast/README.md#liststalledopportunities) - List stalled opportunities

### [CrmInsights](docs/sdks/crminsights/README.md)

* [publicApiV1CrmInsightsExportDownload](docs/sdks/crminsights/README.md#publicapiv1crminsightsexportdownload) - Download the export of a report
* [publicApiV1CrmInsightsForecastSeries](docs/sdks/crminsights/README.md#publicapiv1crminsightsforecastseries) - Retrieve the forecast by month
* [publicApiV1CrmInsightsExportStatus](docs/sdks/crminsights/README.md#publicapiv1crminsightsexportstatus) - Retrieve the export of a report
* [publicApiV1CrmInsightsStageFlow](docs/sdks/crminsights/README.md#publicapiv1crminsightsstageflow) - Retrieve the flow between stages

### [CrmMakeWebhooks](docs/sdks/crmmakewebhooks/README.md)

* [attachCrmMakeWebhook](docs/sdks/crmmakewebhooks/README.md#attachcrmmakewebhook) - Attach a Make webhook
* [detachCrmMakeWebhook](docs/sdks/crmmakewebhooks/README.md#detachcrmmakewebhook) - Detach a Make webhook
* [getCrmMakeWebhookOriginal](docs/sdks/crmmakewebhooks/README.md#getcrmmakewebhookoriginal) - Retrieve a delivery sent to Make
* [prepareCrmMakeWebhookVerification](docs/sdks/crmmakewebhooks/README.md#preparecrmmakewebhookverification) - Prepare a Make webhook

### [CrmOpportunities](docs/sdks/crmopportunities/README.md)

* [crmBulkUpdateOpportunities](docs/sdks/crmopportunities/README.md#crmbulkupdateopportunities) - Update opportunities in bulk
* [crmCloseOpportunity](docs/sdks/crmopportunities/README.md#crmcloseopportunity) - Close an opportunity
* [crmCreateOpportunity](docs/sdks/crmopportunities/README.md#crmcreateopportunity) - Create an opportunity
* [crmListOpportunities](docs/sdks/crmopportunities/README.md#crmlistopportunities) - List opportunities
* [crmExportOpportunities](docs/sdks/crmopportunities/README.md#crmexportopportunities) - Export opportunities
* [crmGetOpportunityCreateOriginal](docs/sdks/crmopportunities/README.md#crmgetopportunitycreateoriginal) - Check the result of creating an opportunity
* [crmGetOpportunityStageOriginal](docs/sdks/crmopportunities/README.md#crmgetopportunitystageoriginal) - Check the result of a stage change
* [publicApiV1CrmOpportunitiesTimeline](docs/sdks/crmopportunities/README.md#publicapiv1crmopportunitiestimeline) - List the timeline of an opportunity
* [publicApiV1CrmOpportunitiesTrend](docs/sdks/crmopportunities/README.md#publicapiv1crmopportunitiestrend) - Retrieve the trend of opportunities
* [crmGetOpportunity](docs/sdks/crmopportunities/README.md#crmgetopportunity) - Retrieve an opportunity
* [crmUpdateOpportunity](docs/sdks/crmopportunities/README.md#crmupdateopportunity) - Update an opportunity
* [crmMoveOpportunityStage](docs/sdks/crmopportunities/README.md#crmmoveopportunitystage) - Move an opportunity to another stage
* [crmReopenOpportunity](docs/sdks/crmopportunities/README.md#crmreopenopportunity) - Reopen an opportunity
* [crmSetOpportunityParticipants](docs/sdks/crmopportunities/README.md#crmsetopportunityparticipants) - Set the participants of an opportunity

### [CrmOpportunitydocuments](docs/sdks/crmopportunitydocuments/README.md)

* [crmConvertOpportunityQuoteToInvoice](docs/sdks/crmopportunitydocuments/README.md#crmconvertopportunityquotetoinvoice) - Convert the quote of an opportunity into an invoice
* [crmCreateOpportunityQuote](docs/sdks/crmopportunitydocuments/README.md#crmcreateopportunityquote) - Create a quote from an opportunity
* [crmGetOpportunityFinancialSummary](docs/sdks/crmopportunitydocuments/README.md#crmgetopportunityfinancialsummary) - Retrieve the financial summary of an opportunity
* [crmLinkOpportunityDocument](docs/sdks/crmopportunitydocuments/README.md#crmlinkopportunitydocument) - Link a document to an opportunity
* [crmListOpportunityDocuments](docs/sdks/crmopportunitydocuments/README.md#crmlistopportunitydocuments) - List the documents of an opportunity
* [crmListOpportunityDocumentCandidates](docs/sdks/crmopportunitydocuments/README.md#crmlistopportunitydocumentcandidates) - Search documents to link
* [crmUnlinkOpportunityDocument](docs/sdks/crmopportunitydocuments/README.md#crmunlinkopportunitydocument) - Unlink a document from an opportunity

### [CrmOpportunityLineItems](docs/sdks/crmopportunitylineitems/README.md)

* [crmAddOpportunityLine](docs/sdks/crmopportunitylineitems/README.md#crmaddopportunityline) - Add a line to an opportunity
* [crmReplaceOpportunityLines](docs/sdks/crmopportunitylineitems/README.md#crmreplaceopportunitylines) - Replace the lines of an opportunity
* [crmGetAddOpportunityLineOriginal](docs/sdks/crmopportunitylineitems/README.md#crmgetaddopportunitylineoriginal) - Check the result of adding a line
* [crmGetReplaceOpportunityLinesOriginal](docs/sdks/crmopportunitylineitems/README.md#crmgetreplaceopportunitylinesoriginal) - Check the result of replacing the lines
* [crmGetUpdateOpportunityLineOriginal](docs/sdks/crmopportunitylineitems/README.md#crmgetupdateopportunitylineoriginal) - Check the result of updating a line
* [crmGetRemoveOpportunityLineOriginal](docs/sdks/crmopportunitylineitems/README.md#crmgetremoveopportunitylineoriginal) - Check the result of removing a line
* [crmGetOpportunityLineTotals](docs/sdks/crmopportunitylineitems/README.md#crmgetopportunitylinetotals) - Retrieve the totals of the lines
* [crmGetOpportunityQuotePreview](docs/sdks/crmopportunitylineitems/README.md#crmgetopportunityquotepreview) - Preview the quote of an opportunity
* [crmRemoveOpportunityLine](docs/sdks/crmopportunitylineitems/README.md#crmremoveopportunityline) - Remove a line from an opportunity
* [crmUpdateOpportunityLine](docs/sdks/crmopportunitylineitems/README.md#crmupdateopportunityline) - Update a line of an opportunity

### [CrmPipelines](docs/sdks/crmpipelines/README.md)

* [archivePipelineStage](docs/sdks/crmpipelines/README.md#archivepipelinestage) - Archive a stage
* [archivePipeline](docs/sdks/crmpipelines/README.md#archivepipeline) - Archive a pipeline
* [createCrmStagePlaybook](docs/sdks/crmpipelines/README.md#createcrmstageplaybook) - Create the guide of a stage
* [findCrmStagePlaybook](docs/sdks/crmpipelines/README.md#findcrmstageplaybook) - Retrieve the guide of a stage
* [saveCrmStagePlaybook](docs/sdks/crmpipelines/README.md#savecrmstageplaybook) - Update the guide of a stage
* [createPipeline](docs/sdks/crmpipelines/README.md#createpipeline) - Create a pipeline
* [listPipelines](docs/sdks/crmpipelines/README.md#listpipelines) - List pipelines
* [getPipeline](docs/sdks/crmpipelines/README.md#getpipeline) - Retrieve a pipeline
* [updatePipeline](docs/sdks/crmpipelines/README.md#updatepipeline) - Update a pipeline
* [previewStageRemap](docs/sdks/crmpipelines/README.md#previewstageremap) - Preview archiving a pipeline or a stage
* [publishCrmStagePlaybook](docs/sdks/crmpipelines/README.md#publishcrmstageplaybook) - Publish the guide of a stage
* [reorderPipelineStages](docs/sdks/crmpipelines/README.md#reorderpipelinestages) - Reorder the stages of a pipeline
* [saveLossReason](docs/sdks/crmpipelines/README.md#savelossreason) - Create or update a loss reason
* [savePipelineStage](docs/sdks/crmpipelines/README.md#savepipelinestage) - Create or update a stage
* [saveStageHealthConfiguration](docs/sdks/crmpipelines/README.md#savestagehealthconfiguration) - Configure the health of a stage

### [CrmSalesGoals](docs/sdks/crmsalesgoals/README.md)

* [crmArchiveSalesGoal](docs/sdks/crmsalesgoals/README.md#crmarchivesalesgoal) - Archive a sales goal
* [crmCreateSalesGoal](docs/sdks/crmsalesgoals/README.md#crmcreatesalesgoal) - Create a sales goal
* [crmListSalesGoals](docs/sdks/crmsalesgoals/README.md#crmlistsalesgoals) - List sales goals
* [crmGetOpportunityHealth](docs/sdks/crmsalesgoals/README.md#crmgetopportunityhealth) - Retrieve the health of an opportunity
* [publicApiV1CrmSalesGoalsBreakdown](docs/sdks/crmsalesgoals/README.md#publicapiv1crmsalesgoalsbreakdown) - Retrieve the breakdown of a goal
* [crmGetSalesGoalDrillThrough](docs/sdks/crmsalesgoals/README.md#crmgetsalesgoaldrillthrough) - List the sales of a goal
* [crmGetSalesGoalProgress](docs/sdks/crmsalesgoals/README.md#crmgetsalesgoalprogress) - Retrieve the progress of a goal
* [publicApiV1CrmSalesGoalsSeries](docs/sdks/crmsalesgoals/README.md#publicapiv1crmsalesgoalsseries) - Retrieve the evolution of a goal
* [crmUpdateSalesGoal](docs/sdks/crmsalesgoals/README.md#crmupdatesalesgoal) - Update a sales goal

### [CrmSalesTeams](docs/sdks/crmsalesteams/README.md)

* [crmArchiveSalesTeam](docs/sdks/crmsalesteams/README.md#crmarchivesalesteam) - Archive a sales team
* [crmCreateSalesTeam](docs/sdks/crmsalesteams/README.md#crmcreatesalesteam) - Create a sales team
* [crmListSalesTeams](docs/sdks/crmsalesteams/README.md#crmlistsalesteams) - List sales teams
* [crmGetSalesTeam](docs/sdks/crmsalesteams/README.md#crmgetsalesteam) - Retrieve a sales team
* [crmUpdateSalesTeam](docs/sdks/crmsalesteams/README.md#crmupdatesalesteam) - Update a sales team
* [crmSetSalesTeamMember](docs/sdks/crmsalesteams/README.md#crmsetsalesteammember) - Set a member of a sales team

### [CrmSavedViews](docs/sdks/crmsavedviews/README.md)

* [crmSavedViewsDelete](docs/sdks/crmsavedviews/README.md#crmsavedviewsdelete) - Delete a saved view
* [crmSavedViewsGet](docs/sdks/crmsavedviews/README.md#crmsavedviewsget) - Retrieve a saved view
* [crmSavedViewsUpdate](docs/sdks/crmsavedviews/README.md#crmsavedviewsupdate) - Update a saved view
* [crmSavedViewsEvaluate](docs/sdks/crmsavedviews/README.md#crmsavedviewsevaluate) - List the records of a saved view
* [crmSavedViewsExport](docs/sdks/crmsavedviews/README.md#crmsavedviewsexport) - Export a saved view
* [crmSavedViewsGetExport](docs/sdks/crmsavedviews/README.md#crmsavedviewsgetexport) - Retrieve the export of a saved view
* [crmSavedViewsGetCreateReceipt](docs/sdks/crmsavedviews/README.md#crmsavedviewsgetcreatereceipt) - Check the result of creating a view
* [crmSavedViewsGetUpdateReceipt](docs/sdks/crmsavedviews/README.md#crmsavedviewsgetupdatereceipt) - Check the result of updating a view
* [crmSavedViewsGetDeleteReceipt](docs/sdks/crmsavedviews/README.md#crmsavedviewsgetdeletereceipt) - Check the result of deleting a view
* [crmSavedViewsList](docs/sdks/crmsavedviews/README.md#crmsavedviewslist) - List saved views
* [crmSavedViewsSave](docs/sdks/crmsavedviews/README.md#crmsavedviewssave) - Create a saved view
* [crmSavedViewsRecoverExport](docs/sdks/crmsavedviews/README.md#crmsavedviewsrecoverexport) - Check the result of requesting an export

### [CrmSpreadsheetImports](docs/sdks/crmspreadsheetimports/README.md)

* [publicApiV1CrmSpreadsheetImportsApply](docs/sdks/crmspreadsheetimports/README.md#publicapiv1crmspreadsheetimportsapply) - Apply an import
* [publicApiV1CrmSpreadsheetImportsShow](docs/sdks/crmspreadsheetimports/README.md#publicapiv1crmspreadsheetimportsshow) - Retrieve an import
* [publicApiV1CrmSpreadsheetImportsApplyOriginal](docs/sdks/crmspreadsheetimports/README.md#publicapiv1crmspreadsheetimportsapplyoriginal) - Check the result of applying an import
* [publicApiV1CrmSpreadsheetImportsRecoveryPreview](docs/sdks/crmspreadsheetimports/README.md#publicapiv1crmspreadsheetimportsrecoverypreview) - Preview the recovery of an import
* [publicApiV1CrmSpreadsheetImportsPreview](docs/sdks/crmspreadsheetimports/README.md#publicapiv1crmspreadsheetimportspreview) - Preview an import

### [CrmTaskLinks](docs/sdks/crmtasklinks/README.md)

* [crmCreateLinkedCrmTask](docs/sdks/crmtasklinks/README.md#crmcreatelinkedcrmtask) - Create a task for a record
* [crmListLinkedCrmTasks](docs/sdks/crmtasklinks/README.md#crmlistlinkedcrmtasks) - List the tasks of a record
* [crmGetCrmTaskActionAvailability](docs/sdks/crmtasklinks/README.md#crmgetcrmtaskactionavailability) - Check what you can do with the tasks of a record
* [crmUnlinkCrmTask](docs/sdks/crmtasklinks/README.md#crmunlinkcrmtask) - Unlink a task from a record
* [crmUpdateLinkedCrmTask](docs/sdks/crmtasklinks/README.md#crmupdatelinkedcrmtask) - Update a linked task

### [DeliveryNotes](docs/sdks/deliverynotes/README.md)

* [publicApiV1DeliveryNotesAssignPresentation](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesassignpresentation) - Assign the delivery-note visual template
* [publicApiV1DeliveryNotesGetPresentation](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesgetpresentation) - Get the delivery-note presentation
* [publicApiV1DeliveryNotesBulkDelete](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesbulkdelete) - Bulk delete delivery notes
* [publicApiV1DeliveryNotesBulkPdf](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesbulkpdf) - Bulk download delivery note PDFs
* [publicApiV1DeliveryNotesBulkSend](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesbulksend) - Bulk send delivery notes
* [publicApiV1DeliveryNotesBulkStatus](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesbulkstatus) - Bulk change delivery note status
* [publicApiV1DeliveryNotesCancel](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotescancel) - Cancel a delivery note
* [publicApiV1DeliveryNotesConvert](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesconvert) - Convert delivery note to invoice
* [publicApiV1DeliveryNotesCreate](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotescreate) - Create a delivery note
* [publicApiV1DeliveryNotesList](docs/sdks/deliverynotes/README.md#publicapiv1deliverynoteslist) - List all delivery notes
* [publicApiV1DeliveryNotesDelete](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesdelete) - Delete a delivery note
* [publicApiV1DeliveryNotesShow](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesshow) - Retrieve a delivery note
* [publicApiV1DeliveryNotesUpdate](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesupdate) - Update a delivery note
* [publicApiV1DeliveryNotesPdf](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotespdf) - Download delivery note PDF
* [publicApiV1DeliveryNotesPackingList](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotespackinglist) - Download the packing list PDF
* [publicApiV1DeliveryNotesShippingLabel](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesshippinglabel) - Download the shipping label PDF
* [publicApiV1DeliveryNotesDuplicate](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesduplicate) - Duplicate a delivery note
* [publicApiV1DeliveryNotesFindByExternalId](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesfindbyexternalid) - Find a delivery note by external ID
* [publicApiV1DeliveryNotesStats](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesstats) - Retrieve delivery note stats
* [publicApiV1DeliveryNotesStatuses](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesstatuses) - List delivery note statuses
* [publicApiV1DeliveryNotesListPresentations](docs/sdks/deliverynotes/README.md#publicapiv1deliverynoteslistpresentations) - List retained delivery-note presentations
* [publicApiV1DeliveryNotesFulfilmentStatuses](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesfulfilmentstatuses) - List delivery note fulfilment statuses
* [publicApiV1DeliveryNotesMarkDelivered](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesmarkdelivered) - Mark delivery note as delivered
* [publicApiV1DeliveryNotesPublicLinkRegenerate](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotespubliclinkregenerate) - Regenerate delivery note public link
* [publicApiV1DeliveryNotesRevisePresentation](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotesrevisepresentation) - Create a delivery-note presentation revision
* [publicApiV1DeliveryNotesSend](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotessend) - Send a delivery note
* [publicApiV1DeliveryNotesSign](docs/sdks/deliverynotes/README.md#publicapiv1deliverynotessign) - Sign a delivery note

#### [DeliveryNotes.FulfilmentStatus](docs/sdks/fulfilmentstatus/README.md)

* [publicApiV1DeliveryNotesFulfilmentStatusTransition](docs/sdks/fulfilmentstatus/README.md#publicapiv1deliverynotesfulfilmentstatustransition) - Transition the fulfilment status of a delivery note

#### [DeliveryNotes.Packages](docs/sdks/packages/README.md)

* [publicApiV1DeliveryNotesPackagesCreate](docs/sdks/packages/README.md#publicapiv1deliverynotespackagescreate) - Add a package to a delivery note
* [publicApiV1DeliveryNotesPackagesList](docs/sdks/packages/README.md#publicapiv1deliverynotespackageslist) - List the packages of a delivery note
* [publicApiV1DeliveryNotesPackagesDelete](docs/sdks/packages/README.md#publicapiv1deliverynotespackagesdelete) - Delete a package of a delivery note
* [publicApiV1DeliveryNotesPackagesUpdate](docs/sdks/packages/README.md#publicapiv1deliverynotespackagesupdate) - Update a package of a delivery note

#### [DeliveryNotes.PickingLines](docs/sdks/pickinglines/README.md)

* [publicApiV1DeliveryNotesPickingLinesPick](docs/sdks/pickinglines/README.md#publicapiv1deliverynotespickinglinespick) - Mark a picking line

#### [DeliveryNotes.PickingList](docs/sdks/pickinglist/README.md)

* [publicApiV1DeliveryNotesPickingListPdf](docs/sdks/pickinglist/README.md#publicapiv1deliverynotespickinglistpdf) - Download the picking list PDF
* [publicApiV1DeliveryNotesPickingListOpen](docs/sdks/pickinglist/README.md#publicapiv1deliverynotespickinglistopen) - Open the picking list of a delivery note
* [publicApiV1DeliveryNotesPickingListShow](docs/sdks/pickinglist/README.md#publicapiv1deliverynotespickinglistshow) - Retrieve the picking list of a delivery note

#### [DeliveryNotes.PickingQueue](docs/sdks/pickingqueue/README.md)

* [publicApiV1DeliveryNotesPickingQueueList](docs/sdks/pickingqueue/README.md#publicapiv1deliverynotespickingqueuelist) - List the delivery note picking queue

#### [DeliveryNotes.PublicLink](docs/sdks/deliverynotespubliclink/README.md)

* [publicApiV1DeliveryNotesPublicLinkGet](docs/sdks/deliverynotespubliclink/README.md#publicapiv1deliverynotespubliclinkget) - Retrieve a delivery note public link
* [publicApiV1DeliveryNotesPublicLinkUpdate](docs/sdks/deliverynotespubliclink/README.md#publicapiv1deliverynotespubliclinkupdate) - Update a delivery note public link

#### [DeliveryNotes.Shipment](docs/sdks/shipment/README.md)

* [publicApiV1DeliveryNotesShipmentShow](docs/sdks/shipment/README.md#publicapiv1deliverynotesshipmentshow) - Retrieve the shipment of a delivery note
* [publicApiV1DeliveryNotesShipmentUpdate](docs/sdks/shipment/README.md#publicapiv1deliverynotesshipmentupdate) - Update the shipment of a delivery note

#### [DeliveryNotes.SignatureAudits](docs/sdks/signatureaudits/README.md)

* [publicApiV1DeliveryNotesSignatureAuditsForget](docs/sdks/signatureaudits/README.md#publicapiv1deliverynotessignatureauditsforget) - Forget delivery note signature PII

### [Developers.RequestLogs](docs/sdks/developersrequestlogs/README.md)

* [publicApiV1DevelopersRequestLogsList](docs/sdks/developersrequestlogs/README.md#publicapiv1developersrequestlogslist) - List your API request logs
* [publicApiV1DevelopersRequestLogsShow](docs/sdks/developersrequestlogs/README.md#publicapiv1developersrequestlogsshow) - Retrieve an API request log

### [Emails](docs/sdks/emails/README.md)

* [publicApiV1EmailsIndicators](docs/sdks/emails/README.md#publicapiv1emailsindicators) - Summarize email delivery per document
* [publicApiV1EmailsList](docs/sdks/emails/README.md#publicapiv1emailslist) - List sent emails
* [publicApiV1EmailsShow](docs/sdks/emails/README.md#publicapiv1emailsshow) - Retrieve a sent email

### [EmployeeBatches](docs/sdks/employeebatches/README.md)

* [publicApiV1EmployeeBatchesCancel](docs/sdks/employeebatches/README.md#publicapiv1employeebatchescancel) - Cancel an employee batch
* [publicApiV1EmployeeBatchesConfirm](docs/sdks/employeebatches/README.md#publicapiv1employeebatchesconfirm) - Confirm an employee batch
* [publicApiV1EmployeeBatchesList](docs/sdks/employeebatches/README.md#publicapiv1employeebatcheslist) - List an employee batch
* [publicApiV1EmployeeBatchesPrepare](docs/sdks/employeebatches/README.md#publicapiv1employeebatchesprepare) - Prepare an employee batch
* [publicApiV1EmployeeBatchesRefreshQuote](docs/sdks/employeebatches/README.md#publicapiv1employeebatchesrefreshquote) - Refresh the quote for an employee batch
* [publicApiV1EmployeeBatchesShow](docs/sdks/employeebatches/README.md#publicapiv1employeebatchesshow) - Retrieve an employee batch

### [EmployeeInvitations](docs/sdks/employeeinvitations/README.md)

* [publicApiV1EmployeeInvitationsCancel](docs/sdks/employeeinvitations/README.md#publicapiv1employeeinvitationscancel) - Cancel an employee invitation
* [publicApiV1EmployeeInvitationsList](docs/sdks/employeeinvitations/README.md#publicapiv1employeeinvitationslist) - List employee invitations
* [publicApiV1EmployeeInvitationsSend](docs/sdks/employeeinvitations/README.md#publicapiv1employeeinvitationssend) - Send an employee invitation
* [publicApiV1EmployeeInvitationsResend](docs/sdks/employeeinvitations/README.md#publicapiv1employeeinvitationsresend) - Resend an employee invitation

### [Employees](docs/sdks/employees/README.md)

* [publicApiV1EmployeesCreate](docs/sdks/employees/README.md#publicapiv1employeescreate) - Create an employee
* [publicApiV1EmployeesList](docs/sdks/employees/README.md#publicapiv1employeeslist) - List all employees
* [publicApiV1EmployeesDeactivate](docs/sdks/employees/README.md#publicapiv1employeesdeactivate) - Deactivate an employee
* [publicApiV1EmployeesFindByExternalId](docs/sdks/employees/README.md#publicapiv1employeesfindbyexternalid) - Find an employee by external ID
* [publicApiV1EmployeesStats](docs/sdks/employees/README.md#publicapiv1employeesstats) - Get employee stats
* [publicApiV1EmployeesReactivate](docs/sdks/employees/README.md#publicapiv1employeesreactivate) - Reactivate an employee
* [publicApiV1EmployeesShow](docs/sdks/employees/README.md#publicapiv1employeesshow) - Retrieve an employee
* [publicApiV1EmployeesUpdate](docs/sdks/employees/README.md#publicapiv1employeesupdate) - Update an employee

### [EmployeeSeatOfferRedemptions](docs/sdks/employeeseatofferredemptions/README.md)

* [publicApiV1EmployeeSeatOfferRedemptionsCancel](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionscancel) - Cancel an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsConfirm](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionsconfirm) - Confirm an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsList](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionslist) - List an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsPrepare](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionsprepare) - Prepare an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionsrefreshquote) - Refresh the quote for an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsShow](docs/sdks/employeeseatofferredemptions/README.md#publicapiv1employeeseatofferredemptionsshow) - Retrieve an employee-seat offer redemption

### [EmployeeSeats](docs/sdks/employeeseats/README.md)

* [publicApiV1EmployeeSeatsCancel](docs/sdks/employeeseats/README.md#publicapiv1employeeseatscancel) - Cancel the employee seat add-on
* [publicApiV1EmployeeSeatsChangeQuantity](docs/sdks/employeeseats/README.md#publicapiv1employeeseatschangequantity) - Sync the employee seat quantity
* [publicApiV1EmployeeSeatsStatus](docs/sdks/employeeseats/README.md#publicapiv1employeeseatsstatus) - Retrieve employee seat billing status
* [publicApiV1EmployeeSeatsUpdate](docs/sdks/employeeseats/README.md#publicapiv1employeeseatsupdate) - Set the contracted employee seats
* [publicApiV1EmployeeSeatsPreview](docs/sdks/employeeseats/README.md#publicapiv1employeeseatspreview) - Preview the employee seat charge
* [publicApiV1EmployeeSeatsSubscribe](docs/sdks/employeeseats/README.md#publicapiv1employeeseatssubscribe) - Subscribe to the employee seat add-on

### [EventCatalog](docs/sdks/eventcatalog/README.md)

* [publicApiV1EventCatalogList](docs/sdks/eventcatalog/README.md#publicapiv1eventcataloglist) - List event types

### [Events](docs/sdks/events/README.md)

* [publicApiV1EventsList](docs/sdks/events/README.md#publicapiv1eventslist) - List all events
* [publicApiV1EventsShow](docs/sdks/events/README.md#publicapiv1eventsshow) - Retrieve an event

### [FaceSubmissions](docs/sdks/facesubmissions/README.md)

* [publicApiV1FaceSubmissionsCancel](docs/sdks/facesubmissions/README.md#publicapiv1facesubmissionscancel) - Request FACe submission cancellation
* [publicApiV1FaceSubmissionsShow](docs/sdks/facesubmissions/README.md#publicapiv1facesubmissionsshow) - Retrieve a durable FACe attempt

### [FixedAssets](docs/sdks/fixedassets/README.md)

* [publicApiV1FixedAssetsCreate](docs/sdks/fixedassets/README.md#publicapiv1fixedassetscreate) - Create a fixed asset
* [publicApiV1FixedAssetsList](docs/sdks/fixedassets/README.md#publicapiv1fixedassetslist) - List fixed assets
* [publicApiV1FixedAssetsDelete](docs/sdks/fixedassets/README.md#publicapiv1fixedassetsdelete) - Delete a fixed asset
* [publicApiV1FixedAssetsShow](docs/sdks/fixedassets/README.md#publicapiv1fixedassetsshow) - Retrieve a fixed asset
* [publicApiV1FixedAssetsUpdate](docs/sdks/fixedassets/README.md#publicapiv1fixedassetsupdate) - Update a fixed asset
* [publicApiV1FixedAssetsDispose](docs/sdks/fixedassets/README.md#publicapiv1fixedassetsdispose) - Dispose of a fixed asset

### [Gestoria](docs/sdks/gestoria/README.md)

* [publicApiV1GestoriaWorkforceSummary](docs/sdks/gestoria/README.md#publicapiv1gestoriaworkforcesummary) - Retrieve the consolidated workforce compliance overview

### [GestoriaSeatOfferRedemptions](docs/sdks/gestoriaseatofferredemptions/README.md)

* [publicApiV1GestoriaSeatOfferRedemptionsCancel](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionscancel) - Cancel a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsConfirm](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionsconfirm) - Confirm a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsList](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionslist) - List a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsPrepare](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionsprepare) - Prepare a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionsrefreshquote) - Refresh the quote for a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsShow](docs/sdks/gestoriaseatofferredemptions/README.md#publicapiv1gestoriaseatofferredemptionsshow) - Retrieve a managed-company-seat offer redemption

### [GoodsReceipts](docs/sdks/goodsreceipts/README.md)

* [publicApiV1GoodsReceiptsBulkStatus](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptsbulkstatus) - Bulk change goods receipt status
* [publicApiV1GoodsReceiptsCancel](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptscancel) - Cancel a goods receipt
* [publicApiV1GoodsReceiptsSheet](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptssheet) - Download goods receipt sheet
* [publicApiV1GoodsReceiptsStats](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptsstats) - Retrieve goods receipt stats
* [publicApiV1GoodsReceiptsStatuses](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptsstatuses) - List goods receipt statuses
* [publicApiV1GoodsReceiptsList](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptslist) - List all goods receipts
* [publicApiV1GoodsReceiptsCreate](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptscreate) - Register a goods receipt
* [publicApiV1GoodsReceiptsPost](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptspost) - Post a goods receipt
* [publicApiV1GoodsReceiptsUpdate](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptsupdate) - Update a goods receipt
* [publicApiV1GoodsReceiptsShow](docs/sdks/goodsreceipts/README.md#publicapiv1goodsreceiptsshow) - Retrieve a goods receipt

#### [GoodsReceipts.Lines](docs/sdks/goodsreceiptslines/README.md)

* [publicApiV1GoodsReceiptsLinesList](docs/sdks/goodsreceiptslines/README.md#publicapiv1goodsreceiptslineslist) - List the lines of a goods receipt

### [Holidays](docs/sdks/holidays/README.md)

* [publicApiV1HolidaysList](docs/sdks/holidays/README.md#publicapiv1holidayslist) - List all holidays
* [publicApiV1HolidaysResolve](docs/sdks/holidays/README.md#publicapiv1holidaysresolve) - Resolve applicable holidays
* [publicApiV1HolidaysShow](docs/sdks/holidays/README.md#publicapiv1holidaysshow) - Retrieve a holiday

### [Integrations.Events](docs/sdks/integrationsevents/README.md)

* [publicApiV1IntegrationsEventsList](docs/sdks/integrationsevents/README.md#publicapiv1integrationseventslist) - List integration events
* [publicApiV1IntegrationsEventsReplay](docs/sdks/integrationsevents/README.md#publicapiv1integrationseventsreplay) - Replay a parked integration event
* [publicApiV1IntegrationsEventsShow](docs/sdks/integrationsevents/README.md#publicapiv1integrationseventsshow) - Retrieve an integration event

### [Invoices](docs/sdks/invoices/README.md)

* [publicApiV1InvoicesAnnul](docs/sdks/invoices/README.md#publicapiv1invoicesannul) - Annul an invoice
* [publicApiV1InvoicesAssignPresentation](docs/sdks/invoices/README.md#publicapiv1invoicesassignpresentation) - Assign the invoice visual template
* [publicApiV1InvoicesGetPresentation](docs/sdks/invoices/README.md#publicapiv1invoicesgetpresentation) - Get the invoice presentation
* [publicApiV1InvoicesAssignRealNumber](docs/sdks/invoices/README.md#publicapiv1invoicesassignrealnumber) - Assign a real invoice number
* [publicApiV1InvoicesBulkCreate](docs/sdks/invoices/README.md#publicapiv1invoicesbulkcreate) - Bulk create invoices
* [publicApiV1InvoicesBulkDelete](docs/sdks/invoices/README.md#publicapiv1invoicesbulkdelete) - Bulk delete invoices
* [publicApiV1InvoicesBulkPdf](docs/sdks/invoices/README.md#publicapiv1invoicesbulkpdf) - Bulk download invoice PDFs
* [publicApiV1InvoicesBulkSend](docs/sdks/invoices/README.md#publicapiv1invoicesbulksend) - Bulk send invoices
* [publicApiV1InvoicesBulkStatus](docs/sdks/invoices/README.md#publicapiv1invoicesbulkstatus) - Bulk change invoice status
* [publicApiV1InvoicesCanAnnul](docs/sdks/invoices/README.md#publicapiv1invoicescanannul) - Check annulment eligibility
* [publicApiV1InvoicesSimplifiedEligibility](docs/sdks/invoices/README.md#publicapiv1invoicessimplifiedeligibility) - Check simplified invoice eligibility
* [publicApiV1InvoicesCorrective](docs/sdks/invoices/README.md#publicapiv1invoicescorrective) - Generate corrective invoice
* [publicApiV1InvoicesCreate](docs/sdks/invoices/README.md#publicapiv1invoicescreate) - Create an invoice
* [publicApiV1InvoicesList](docs/sdks/invoices/README.md#publicapiv1invoiceslist) - List all invoices
* [publicApiV1InvoicesVerifactuCreate](docs/sdks/invoices/README.md#publicapiv1invoicesverifactucreate) - Force-create VeriFactu record for invoice
* [publicApiV1InvoicesVerifactuGet](docs/sdks/invoices/README.md#publicapiv1invoicesverifactuget) - Retrieve invoice VeriFactu record
* [publicApiV1InvoicesCreateRecurring](docs/sdks/invoices/README.md#publicapiv1invoicescreaterecurring) - Create a recurring invoice from an invoice
* [publicApiV1InvoicesDelete](docs/sdks/invoices/README.md#publicapiv1invoicesdelete) - Delete an invoice
* [publicApiV1InvoicesShow](docs/sdks/invoices/README.md#publicapiv1invoicesshow) - Retrieve an invoice
* [publicApiV1InvoicesUpdate](docs/sdks/invoices/README.md#publicapiv1invoicesupdate) - Update an invoice
* [publicApiV1InvoicesFacturae](docs/sdks/invoices/README.md#publicapiv1invoicesfacturae) - Download current or retained Facturae XML
* [publicApiV1InvoicesPdf](docs/sdks/invoices/README.md#publicapiv1invoicespdf) - Download invoice PDF
* [publicApiV1InvoicesDuplicate](docs/sdks/invoices/README.md#publicapiv1invoicesduplicate) - Duplicate an invoice
* [publicApiV1InvoicesExportExcel](docs/sdks/invoices/README.md#publicapiv1invoicesexportexcel) - Export invoices to a spreadsheet
* [publicApiV1InvoicesFindByExternalId](docs/sdks/invoices/README.md#publicapiv1invoicesfindbyexternalid) - Find an invoice by external ID
* [publicApiV1InvoicesFindByNumber](docs/sdks/invoices/README.md#publicapiv1invoicesfindbynumber) - Find an invoice by number
* [publicApiV1InvoicesPdfLink](docs/sdks/invoices/README.md#publicapiv1invoicespdflink) - Generate temporary PDF link
* [publicApiV1InvoicesPublicLinkGet](docs/sdks/invoices/README.md#publicapiv1invoicespubliclinkget) - Retrieve invoice public link
* [publicApiV1InvoicesPublicLinkUpdate](docs/sdks/invoices/README.md#publicapiv1invoicespubliclinkupdate) - Update invoice public link
* [publicApiV1InvoicesStats](docs/sdks/invoices/README.md#publicapiv1invoicesstats) - Get invoice statistics
* [publicApiV1InvoicesIssue](docs/sdks/invoices/README.md#publicapiv1invoicesissue) - Issue an invoice
* [publicApiV1InvoicesListPresentations](docs/sdks/invoices/README.md#publicapiv1invoiceslistpresentations) - List retained invoice presentations
* [publicApiV1InvoicesActivities](docs/sdks/invoices/README.md#publicapiv1invoicesactivities) - List invoice activity
* [publicApiV1InvoicesCorrectives](docs/sdks/invoices/README.md#publicapiv1invoicescorrectives) - List corrective invoices
* [publicApiV1InvoicesPaymentsList](docs/sdks/invoices/README.md#publicapiv1invoicespaymentslist) - List invoice payments
* [publicApiV1InvoicesPaymentsCreate](docs/sdks/invoices/README.md#publicapiv1invoicespaymentscreate) - Register a payment
* [publicApiV1InvoicesStatuses](docs/sdks/invoices/README.md#publicapiv1invoicesstatuses) - List invoice statuses
* [publicApiV1InvoicesMarkPaid](docs/sdks/invoices/README.md#publicapiv1invoicesmarkpaid) - Mark invoice as paid
* [publicApiV1InvoicesMarkSent](docs/sdks/invoices/README.md#publicapiv1invoicesmarksent) - Mark an invoice as sent
* [publicApiV1InvoicesPdfPreview](docs/sdks/invoices/README.md#publicapiv1invoicespdfpreview) - Preview an invoice draft PDF
* [publicApiV1InvoicesReminderPreview](docs/sdks/invoices/README.md#publicapiv1invoicesreminderpreview) - Preview a payment reminder email
* [publicApiV1InvoicesPaymentReceipt](docs/sdks/invoices/README.md#publicapiv1invoicespaymentreceipt) - Download the receipt PDF of a payment
* [publicApiV1InvoicesPublicLinkRegenerate](docs/sdks/invoices/README.md#publicapiv1invoicespubliclinkregenerate) - Regenerate invoice public link
* [publicApiV1InvoicesRefundsCreate](docs/sdks/invoices/README.md#publicapiv1invoicesrefundscreate) - Register a refund on an invoice
* [publicApiV1InvoicesReschedule](docs/sdks/invoices/README.md#publicapiv1invoicesreschedule) - Reschedule an invoice
* [publicApiV1InvoicesPaymentsRevert](docs/sdks/invoices/README.md#publicapiv1invoicespaymentsrevert) - Revert an invoice payment
* [publicApiV1InvoicesRevisePresentation](docs/sdks/invoices/README.md#publicapiv1invoicesrevisepresentation) - Create an invoice presentation revision
* [publicApiV1InvoicesSchedule](docs/sdks/invoices/README.md#publicapiv1invoicesschedule) - Schedule an invoice
* [publicApiV1InvoicesSend](docs/sdks/invoices/README.md#publicapiv1invoicessend) - Send invoice by email
* [publicApiV1InvoicesSendReminder](docs/sdks/invoices/README.md#publicapiv1invoicessendreminder) - Send a payment reminder
* [publicApiV1InvoicesSubstituteSimplified](docs/sdks/invoices/README.md#publicapiv1invoicessubstitutesimplified) - Substitute simplified invoices with full invoice
* [publicApiV1InvoicesUnschedule](docs/sdks/invoices/README.md#publicapiv1invoicesunschedule) - Unschedule an invoice
* [publicApiV1InvoicesUnsend](docs/sdks/invoices/README.md#publicapiv1invoicesunsend) - Unsend an invoice
* [publicApiV1InvoicesVoid](docs/sdks/invoices/README.md#publicapiv1invoicesvoid) - Void an invoice

#### [Invoices.AdministrativeRevisions](docs/sdks/administrativerevisions/README.md)

* [publicApiV1InvoicesAdministrativeRevisionsIndex](docs/sdks/administrativerevisions/README.md#publicapiv1invoicesadministrativerevisionsindex) - Retrieve invoice administrative routing history
* [publicApiV1InvoicesAdministrativeRevisionsStore](docs/sdks/administrativerevisions/README.md#publicapiv1invoicesadministrativerevisionsstore) - Revise invoice administrative routing

#### [Invoices.FaceSubmissions](docs/sdks/invoicesfacesubmissions/README.md)

* [publicApiV1InvoicesFaceSubmissionsList](docs/sdks/invoicesfacesubmissions/README.md#publicapiv1invoicesfacesubmissionslist) - List invoice FACe submissions
* [publicApiV1InvoicesFaceSubmissionsSubmit](docs/sdks/invoicesfacesubmissions/README.md#publicapiv1invoicesfacesubmissionssubmit) - Prepare or continue a FACe submission

#### [Invoices.Quarterly](docs/sdks/quarterly/README.md)

* [publicApiV1InvoicesQuarterlyAvailable](docs/sdks/quarterly/README.md#publicapiv1invoicesquarterlyavailable) - List quarters to export
* [publicApiV1InvoicesQuarterlyDownloadZip](docs/sdks/quarterly/README.md#publicapiv1invoicesquarterlydownloadzip) - Generate quarterly ZIP archive
* [publicApiV1InvoicesQuarterlySendEmail](docs/sdks/quarterly/README.md#publicapiv1invoicesquarterlysendemail) - Email quarterly ZIP to accountant

### [ManagedAccounts](docs/sdks/managedaccounts/README.md)

* [publicApiV1ManagedAccountsList](docs/sdks/managedaccounts/README.md#publicapiv1managedaccountslist) - List managed accounts
* [publicApiV1ManagedAccountsCreate](docs/sdks/managedaccounts/README.md#publicapiv1managedaccountscreate) - Provision a managed account
* [publicApiV1ManagedAccountsProvisioningPreview](docs/sdks/managedaccounts/README.md#publicapiv1managedaccountsprovisioningpreview) - Preview the provisioning of a managed account
* [publicApiV1ManagedAccountsShow](docs/sdks/managedaccounts/README.md#publicapiv1managedaccountsshow) - Retrieve a managed account

#### [ManagedAccounts.AccessLevel](docs/sdks/accesslevel/README.md)

* [publicApiV1ManagedAccountsAccessLevelUpdate](docs/sdks/accesslevel/README.md#publicapiv1managedaccountsaccesslevelupdate) - Change the access level on a managed account

#### [ManagedAccounts.ClaimTokens](docs/sdks/claimtokens/README.md)

* [publicApiV1ManagedAccountsClaimTokensCreate](docs/sdks/claimtokens/README.md#publicapiv1managedaccountsclaimtokenscreate) - Reissue the claim voucher of a managed account

#### [ManagedAccounts.Imports](docs/sdks/managedaccountsimports/README.md)

* [publicApiV1ManagedAccountsImportsCreate](docs/sdks/managedaccountsimports/README.md#publicapiv1managedaccountsimportscreate) - Apply a bulk import of managed accounts
* [publicApiV1ManagedAccountsImportsTemplate](docs/sdks/managedaccountsimports/README.md#publicapiv1managedaccountsimportstemplate) - Download the bulk import template
* [publicApiV1ManagedAccountsImportsPreview](docs/sdks/managedaccountsimports/README.md#publicapiv1managedaccountsimportspreview) - Preview a bulk import of managed accounts

#### [ManagedAccounts.Management](docs/sdks/management/README.md)

* [publicApiV1ManagedAccountsManagementEnd](docs/sdks/management/README.md#publicapiv1managedaccountsmanagementend) - End the management of an account

#### [ManagedAccounts.Plan](docs/sdks/plan/README.md)

* [publicApiV1ManagedAccountsPlanUpdate](docs/sdks/plan/README.md#publicapiv1managedaccountsplanupdate) - Change the plan of a managed account
* [publicApiV1ManagedAccountsPlanPreview](docs/sdks/plan/README.md#publicapiv1managedaccountsplanpreview) - Preview a managed account plan change

### [MonthlyTimeRecordCloses](docs/sdks/monthlytimerecordcloses/README.md)

* [publicApiV1MonthlyTimeRecordClosesCreate](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosescreate) - Close a monthly time record
* [publicApiV1MonthlyTimeRecordClosesList](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordcloseslist) - List all monthly time record closes
* [publicApiV1MonthlyTimeRecordClosesExport](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosesexport) - Download the closed register (RD-ley 8/2019)
* [publicApiV1MonthlyTimeRecordClosesPayrollExport](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosespayrollexport) - Download the payroll export of a closed month
* [publicApiV1MonthlyTimeRecordClosesReport](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosesreport) - Retrieve the report of a closed period
* [publicApiV1MonthlyTimeRecordClosesReopen](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosesreopen) - Reopen a monthly time record close
* [publicApiV1MonthlyTimeRecordClosesSeal](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosesseal) - Seal a monthly time record register
* [publicApiV1MonthlyTimeRecordClosesSealShow](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosessealshow) - Retrieve the seal of a monthly register
* [publicApiV1MonthlyTimeRecordClosesShow](docs/sdks/monthlytimerecordcloses/README.md#publicapiv1monthlytimerecordclosesshow) - Retrieve a monthly time record close

### [Notifications](docs/sdks/notifications/README.md)

* [publicApiV1NotificationsList](docs/sdks/notifications/README.md#publicapiv1notificationslist) - List notifications
* [publicApiV1NotificationsMarkAllRead](docs/sdks/notifications/README.md#publicapiv1notificationsmarkallread) - Mark all notifications as read
* [publicApiV1NotificationsRead](docs/sdks/notifications/README.md#publicapiv1notificationsread) - Mark a notification as read

### [Packs](docs/sdks/packs/README.md)

* [publicApiV1PacksArchive](docs/sdks/packs/README.md#publicapiv1packsarchive) - Archive a pack
* [publicApiV1PacksCreate](docs/sdks/packs/README.md#publicapiv1packscreate) - Create a pack
* [publicApiV1PacksList](docs/sdks/packs/README.md#publicapiv1packslist) - List all packs
* [publicApiV1PacksDelete](docs/sdks/packs/README.md#publicapiv1packsdelete) - Delete a pack
* [publicApiV1PacksShow](docs/sdks/packs/README.md#publicapiv1packsshow) - Retrieve a pack
* [publicApiV1PacksUpdate](docs/sdks/packs/README.md#publicapiv1packsupdate) - Update a pack
* [publicApiV1PacksPriceBreakdown](docs/sdks/packs/README.md#publicapiv1packspricebreakdown) - Get the price breakdown of a pack
* [publicApiV1PacksRestore](docs/sdks/packs/README.md#publicapiv1packsrestore) - Restore a pack

#### [Packs.Images](docs/sdks/packsimages/README.md)

* [publicApiV1PacksImagesDelete](docs/sdks/packsimages/README.md#publicapiv1packsimagesdelete) - Remove a pack image
* [publicApiV1PacksImagesUpdate](docs/sdks/packsimages/README.md#publicapiv1packsimagesupdate) - Update a pack image
* [publicApiV1PacksImagesUpload](docs/sdks/packsimages/README.md#publicapiv1packsimagesupload) - Upload an image to a pack

### [PaymentMethods](docs/sdks/paymentmethods/README.md)

* [publicApiV1PaymentMethodsList](docs/sdks/paymentmethods/README.md#publicapiv1paymentmethodslist) - List payment methods

### [Payouts](docs/sdks/payouts/README.md)

* [publicApiV1PayoutsShow](docs/sdks/payouts/README.md#publicapiv1payoutsshow) - Retrieve a Stripe payout
* [publicApiV1PayoutsList](docs/sdks/payouts/README.md#publicapiv1payoutslist) - List Stripe payouts

### [PayrollExportFormats](docs/sdks/payrollexportformats/README.md)

* [publicApiV1PayrollExportFormatsList](docs/sdks/payrollexportformats/README.md#publicapiv1payrollexportformatslist) - List the supported payroll export formats

### [PdfArtifacts](docs/sdks/pdfartifacts/README.md)

* [publicApiV1PdfArtifactsDownload](docs/sdks/pdfartifacts/README.md#publicapiv1pdfartifactsdownload) - Download the exact retained PDF
* [publicApiV1PdfArtifactsShow](docs/sdks/pdfartifacts/README.md#publicapiv1pdfartifactsshow) - Read PDF artifact metadata
* [publicApiV1PdfArtifactsPrepare](docs/sdks/pdfartifacts/README.md#publicapiv1pdfartifactsprepare) - Prepare an exact presentation PDF
* [publicApiV1PdfArtifactsRender](docs/sdks/pdfartifacts/README.md#publicapiv1pdfartifactsrender) - Render a prepared PDF artifact

### [PdfCommercialIdentities](docs/sdks/pdfcommercialidentities/README.md)

* [publicApiV1PdfCommercialIdentitiesArchive](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesarchive) - Archive a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesCreate](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiescreate) - Create a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesList](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitieslist) - List PDF commercial identities
* [publicApiV1PdfCommercialIdentitiesFind](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesfind) - Retrieve a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesUpdate](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesupdate) - Update PDF commercial identity metadata
* [publicApiV1PdfCommercialIdentitiesImpact](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesimpact) - Inspect the impact of a PDF commercial identity change
* [publicApiV1PdfCommercialIdentitiesRevision](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesrevision) - Retrieve a PDF commercial identity revision
* [publicApiV1PdfCommercialIdentitiesPublishRevision](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiespublishrevision) - Publish a PDF commercial identity revision
* [publicApiV1PdfCommercialIdentitiesRestore](docs/sdks/pdfcommercialidentities/README.md#publicapiv1pdfcommercialidentitiesrestore) - Restore a PDF commercial identity

### [PdfTemplatePreviews](docs/sdks/pdftemplatepreviews/README.md)

* [publicApiV1PdfTemplatePreviewsCreate](docs/sdks/pdftemplatepreviews/README.md#publicapiv1pdftemplatepreviewscreate) - Create a PDF template preview

### [PdfTemplates](docs/sdks/pdftemplates/README.md)

* [publicApiV1PdfTemplatesArchive](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesarchive) - Archive a PDF template
* [publicApiV1PdfTemplatesCreate](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatescreate) - Create a PDF template
* [publicApiV1PdfTemplatesList](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplateslist) - List PDF templates
* [publicApiV1PdfTemplatesDuplicate](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesduplicate) - Duplicate a PDF template
* [publicApiV1PdfTemplatesFind](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesfind) - Retrieve a PDF template
* [publicApiV1PdfTemplatesUpdate](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesupdate) - Update PDF template metadata
* [publicApiV1PdfTemplatesContactDefaultGet](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatescontactdefaultget) - Retrieve a contact PDF template preference
* [publicApiV1PdfTemplatesContactDefaultSet](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatescontactdefaultset) - Set a contact PDF template preference
* [publicApiV1PdfTemplatesDefaultsGet](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesdefaultsget) - Retrieve the PDF template defaults
* [publicApiV1PdfTemplatesDefaultsSet](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesdefaultsset) - Update the PDF template defaults
* [publicApiV1PdfTemplatesImpact](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesimpact) - Inspect the impact of a PDF template change
* [publicApiV1PdfTemplatesAssetGet](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesassetget) - Retrieve a PDF template image
* [publicApiV1PdfTemplatesRevision](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesrevision) - Retrieve a PDF template revision
* [publicApiV1PdfTemplatesPublishRevision](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatespublishrevision) - Publish a PDF template revision
* [publicApiV1PdfTemplatesRestore](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesrestore) - Restore a PDF template
* [publicApiV1PdfTemplatesAssetUpload](docs/sdks/pdftemplates/README.md#publicapiv1pdftemplatesassetupload) - Upload a PDF template image

### [Presence](docs/sdks/presence/README.md)

* [publicApiV1PresenceShow](docs/sdks/presence/README.md#publicapiv1presenceshow) - Retrieve an employee’s live presence
* [publicApiV1PresenceLive](docs/sdks/presence/README.md#publicapiv1presencelive) - Get the live team presence
* [publicApiV1PresenceDaily](docs/sdks/presence/README.md#publicapiv1presencedaily) - List office/remote presence declarations

### [PriceLists](docs/sdks/pricelists/README.md)

* [publicApiV1PriceListsCreate](docs/sdks/pricelists/README.md#publicapiv1pricelistscreate) - Create a price list
* [publicApiV1PriceListsList](docs/sdks/pricelists/README.md#publicapiv1pricelistslist) - List price lists
* [publicApiV1PriceListsDelete](docs/sdks/pricelists/README.md#publicapiv1pricelistsdelete) - Delete a price list
* [publicApiV1PriceListsShow](docs/sdks/pricelists/README.md#publicapiv1pricelistsshow) - Retrieve a price list
* [publicApiV1PriceListsUpdate](docs/sdks/pricelists/README.md#publicapiv1pricelistsupdate) - Update a price list
* [publicApiV1PriceListsOptions](docs/sdks/pricelists/README.md#publicapiv1pricelistsoptions) - List active price list options
* [publicApiV1PriceListsResolve](docs/sdks/pricelists/README.md#publicapiv1pricelistsresolve) - Resolve a catalog price
* [publicApiV1PriceListsResolveMany](docs/sdks/pricelists/README.md#publicapiv1pricelistsresolvemany) - Resolve many catalog prices

#### [PriceLists.Items](docs/sdks/items/README.md)

* [publicApiV1PriceListsItemsDelete](docs/sdks/items/README.md#publicapiv1pricelistsitemsdelete) - Delete a price list item
* [publicApiV1PriceListsItemsList](docs/sdks/items/README.md#publicapiv1pricelistsitemslist) - List price list items
* [publicApiV1PriceListsItemsUpsert](docs/sdks/items/README.md#publicapiv1pricelistsitemsupsert) - Upsert a price list item
* [publicApiV1PriceListsItemsPurgeRetired](docs/sdks/items/README.md#publicapiv1pricelistsitemspurgeretired) - Permanently delete a retired price list item
* [publicApiV1PriceListsItemsReassignRetired](docs/sdks/items/README.md#publicapiv1pricelistsitemsreassignretired) - Reassign a retired price list item

### [Products](docs/sdks/products/README.md)

* [publicApiV1ProductsBulkChannels](docs/sdks/products/README.md#publicapiv1productsbulkchannels) - Bulk publish or withdraw products on the web
* [publicApiV1ProductsBulkDelete](docs/sdks/products/README.md#publicapiv1productsbulkdelete) - Delete multiple products in bulk
* [publicApiV1ProductsBulkStatus](docs/sdks/products/README.md#publicapiv1productsbulkstatus) - Bulk change product active state
* [publicApiV1ProductsBulkUpdateStock](docs/sdks/products/README.md#publicapiv1productsbulkupdatestock) - Update stock for many products
* [publicApiV1ProductsCreate](docs/sdks/products/README.md#publicapiv1productscreate) - Create a product
* [publicApiV1ProductsList](docs/sdks/products/README.md#publicapiv1productslist) - List all products
* [publicApiV1ProductsDelete](docs/sdks/products/README.md#publicapiv1productsdelete) - Delete a product
* [publicApiV1ProductsShow](docs/sdks/products/README.md#publicapiv1productsshow) - Retrieve a product
* [publicApiV1ProductsUpdate](docs/sdks/products/README.md#publicapiv1productsupdate) - Update a product
* [publicApiV1ProductsFindByExternalId](docs/sdks/products/README.md#publicapiv1productsfindbyexternalid) - Find a product by external ID
* [publicApiV1ProductsFindBySku](docs/sdks/products/README.md#publicapiv1productsfindbysku) - Find a product by SKU
* [publicApiV1ProductsLowStockReport](docs/sdks/products/README.md#publicapiv1productslowstockreport) - List products below the stock threshold
* [publicApiV1ProductsActivities](docs/sdks/products/README.md#publicapiv1productsactivities) - List product activity timeline
* [publicApiV1ProductsSalesAnalytics](docs/sdks/products/README.md#publicapiv1productssalesanalytics) - Get product sales analytics
* [publicApiV1ProductsStats](docs/sdks/products/README.md#publicapiv1productsstats) - Get product stats
* [publicApiV1ProductsResolveSelection](docs/sdks/products/README.md#publicapiv1productsresolveselection) - Resolve a catalog selection
* [publicApiV1ProductsSearch](docs/sdks/products/README.md#publicapiv1productssearch) - Search products
* [publicApiV1ProductsToggleActive](docs/sdks/products/README.md#publicapiv1productstoggleactive) - Toggle product active state
* [publicApiV1ProductsUpdateStock](docs/sdks/products/README.md#publicapiv1productsupdatestock) - Update product stock

#### [Products.BaseUnitReplacement](docs/sdks/baseunitreplacement/README.md)

* [publicApiV1ProductsBaseUnitReplacementPreview](docs/sdks/baseunitreplacement/README.md#publicapiv1productsbaseunitreplacementpreview) - Preview a base unit replacement
* [publicApiV1ProductsBaseUnitReplacementCreate](docs/sdks/baseunitreplacement/README.md#publicapiv1productsbaseunitreplacementcreate) - Replace a product by changing its base unit

#### [Products.Configurations](docs/sdks/configurations/README.md)

* [publicApiV1ProductsConfigurationsList](docs/sdks/configurations/README.md#publicapiv1productsconfigurationslist) - List product commercial combinations
* [publicApiV1ProductsConfigurationsImpactPreview](docs/sdks/configurations/README.md#publicapiv1productsconfigurationsimpactpreview) - Preview the impact of restricting a catalog

#### [Products.Gallery](docs/sdks/gallery/README.md)

* [publicApiV1ProductsGalleryDelete](docs/sdks/gallery/README.md#publicapiv1productsgallerydelete) - Remove a gallery image from a product
* [publicApiV1ProductsGalleryDownload](docs/sdks/gallery/README.md#publicapiv1productsgallerydownload) - Download a product gallery image binary
* [publicApiV1ProductsGalleryUpload](docs/sdks/gallery/README.md#publicapiv1productsgalleryupload) - Upload a gallery image to a product

#### [Products.Presentations](docs/sdks/presentations/README.md)

* [publicApiV1ProductsPresentationsCreate](docs/sdks/presentations/README.md#publicapiv1productspresentationscreate) - Create a product presentation
* [publicApiV1ProductsPresentationsList](docs/sdks/presentations/README.md#publicapiv1productspresentationslist) - List product presentations
* [publicApiV1ProductsPresentationsDelete](docs/sdks/presentations/README.md#publicapiv1productspresentationsdelete) - Delete a product presentation
* [publicApiV1ProductsPresentationsUpdate](docs/sdks/presentations/README.md#publicapiv1productspresentationsupdate) - Update a product presentation

#### [Products.ProductOptions](docs/sdks/productoptions/README.md)

* [publicApiV1ProductsOptionsList](docs/sdks/productoptions/README.md#publicapiv1productsoptionslist) - List product option groups

#### [Products.StockMovements](docs/sdks/productsstockmovements/README.md)

* [publicApiV1ProductsStockMovementsList](docs/sdks/productsstockmovements/README.md#publicapiv1productsstockmovementslist) - List stock movements of a product

#### [Products.SupplierOffers](docs/sdks/supplieroffers/README.md)

* [publicApiV1ProductsSupplierOffersCreate](docs/sdks/supplieroffers/README.md#publicapiv1productssupplierofferscreate) - Create a supplier offer
* [publicApiV1ProductsSupplierOffersList](docs/sdks/supplieroffers/README.md#publicapiv1productssupplierofferslist) - List supplier offers
* [publicApiV1ProductsSupplierOffersDelete](docs/sdks/supplieroffers/README.md#publicapiv1productssupplieroffersdelete) - Delete a supplier offer
* [publicApiV1ProductsSupplierOffersUpdate](docs/sdks/supplieroffers/README.md#publicapiv1productssupplieroffersupdate) - Update a supplier offer
* [publicApiV1ProductsSupplierOffersPreferred](docs/sdks/supplieroffers/README.md#publicapiv1productssupplierofferspreferred) - Set the preferred supplier offer

#### [Products.Variants](docs/sdks/variants/README.md)

* [publicApiV1ProductsVariantsCreate](docs/sdks/variants/README.md#publicapiv1productsvariantscreate) - Create a product variant
* [publicApiV1ProductsVariantsList](docs/sdks/variants/README.md#publicapiv1productsvariantslist) - List product variants
* [publicApiV1ProductsVariantsDelete](docs/sdks/variants/README.md#publicapiv1productsvariantsdelete) - Delete a product variant
* [publicApiV1ProductsVariantsUpdate](docs/sdks/variants/README.md#publicapiv1productsvariantsupdate) - Update a product variant

#### [Products.Video](docs/sdks/video/README.md)

* [publicApiV1ProductsVideoDelete](docs/sdks/video/README.md#publicapiv1productsvideodelete) - Remove the product video
* [publicApiV1ProductsVideoUpload](docs/sdks/video/README.md#publicapiv1productsvideoupload) - Upload a video to a product
* [publicApiV1ProductsVideoDownload](docs/sdks/video/README.md#publicapiv1productsvideodownload) - Download the product video binary

### [Proformas](docs/sdks/proformas/README.md)

* [publicApiV1ProformasAccept](docs/sdks/proformas/README.md#publicapiv1proformasaccept) - Accept a proforma
* [publicApiV1ProformasAssignPresentation](docs/sdks/proformas/README.md#publicapiv1proformasassignpresentation) - Assign the proforma visual template
* [publicApiV1ProformasGetPresentation](docs/sdks/proformas/README.md#publicapiv1proformasgetpresentation) - Get the proforma presentation
* [publicApiV1ProformasBulkDelete](docs/sdks/proformas/README.md#publicapiv1proformasbulkdelete) - Bulk delete proformas
* [publicApiV1ProformasBulkPdf](docs/sdks/proformas/README.md#publicapiv1proformasbulkpdf) - Bulk download proforma PDFs
* [publicApiV1ProformasBulkSend](docs/sdks/proformas/README.md#publicapiv1proformasbulksend) - Bulk send proformas
* [publicApiV1ProformasBulkStatus](docs/sdks/proformas/README.md#publicapiv1proformasbulkstatus) - Bulk change proforma status
* [publicApiV1ProformasConvert](docs/sdks/proformas/README.md#publicapiv1proformasconvert) - Convert proforma to invoice
* [publicApiV1ProformasConvertToSalesOrder](docs/sdks/proformas/README.md#publicapiv1proformasconverttosalesorder) - Convert proforma to sales order
* [publicApiV1ProformasCreate](docs/sdks/proformas/README.md#publicapiv1proformascreate) - Create a proforma
* [publicApiV1ProformasList](docs/sdks/proformas/README.md#publicapiv1proformaslist) - List all proformas
* [publicApiV1ProformasDelete](docs/sdks/proformas/README.md#publicapiv1proformasdelete) - Delete a proforma
* [publicApiV1ProformasShow](docs/sdks/proformas/README.md#publicapiv1proformasshow) - Retrieve a proforma
* [publicApiV1ProformasUpdate](docs/sdks/proformas/README.md#publicapiv1proformasupdate) - Update a proforma
* [publicApiV1ProformasPdf](docs/sdks/proformas/README.md#publicapiv1proformaspdf) - Download proforma PDF
* [publicApiV1ProformasDuplicate](docs/sdks/proformas/README.md#publicapiv1proformasduplicate) - Duplicate a proforma
* [publicApiV1ProformasFindByExternalId](docs/sdks/proformas/README.md#publicapiv1proformasfindbyexternalid) - Find a proforma by external ID
* [publicApiV1ProformasPublicLinkGet](docs/sdks/proformas/README.md#publicapiv1proformaspubliclinkget) - Retrieve proforma public link
* [publicApiV1ProformasPublicLinkUpdate](docs/sdks/proformas/README.md#publicapiv1proformaspubliclinkupdate) - Update proforma public link
* [publicApiV1ProformasStats](docs/sdks/proformas/README.md#publicapiv1proformasstats) - Get proforma stats
* [publicApiV1ProformasListPresentations](docs/sdks/proformas/README.md#publicapiv1proformaslistpresentations) - List retained proforma presentations
* [publicApiV1ProformasStatuses](docs/sdks/proformas/README.md#publicapiv1proformasstatuses) - List proforma statuses
* [publicApiV1ProformasPublicLinkRegenerate](docs/sdks/proformas/README.md#publicapiv1proformaspubliclinkregenerate) - Regenerate proforma public link
* [publicApiV1ProformasReject](docs/sdks/proformas/README.md#publicapiv1proformasreject) - Reject a proforma
* [publicApiV1ProformasRevisePresentation](docs/sdks/proformas/README.md#publicapiv1proformasrevisepresentation) - Create a proforma presentation revision
* [publicApiV1ProformasSend](docs/sdks/proformas/README.md#publicapiv1proformassend) - Send proforma by email

### [Projects](docs/sdks/projects/README.md)

* [publicApiV1ProjectsArchive](docs/sdks/projects/README.md#publicapiv1projectsarchive) - Archive a project
* [publicApiV1ProjectsCreate](docs/sdks/projects/README.md#publicapiv1projectscreate) - Create a project
* [publicApiV1ProjectsList](docs/sdks/projects/README.md#publicapiv1projectslist) - List projects
* [publicApiV1ProjectsDelete](docs/sdks/projects/README.md#publicapiv1projectsdelete) - Delete a project
* [publicApiV1ProjectsShow](docs/sdks/projects/README.md#publicapiv1projectsshow) - Retrieve a project
* [publicApiV1ProjectsUpdate](docs/sdks/projects/README.md#publicapiv1projectsupdate) - Update a project
* [publicApiV1ProjectsFindByKey](docs/sdks/projects/README.md#publicapiv1projectsfindbykey) - Find a project by key
* [publicApiV1ProjectsUnarchive](docs/sdks/projects/README.md#publicapiv1projectsunarchive) - Unarchive a project

#### [Projects.Columns](docs/sdks/columns/README.md)

* [publicApiV1ProjectsColumnsCreate](docs/sdks/columns/README.md#publicapiv1projectscolumnscreate) - Create a project column
* [publicApiV1ProjectsColumnsList](docs/sdks/columns/README.md#publicapiv1projectscolumnslist) - List project columns
* [publicApiV1ProjectsColumnsDelete](docs/sdks/columns/README.md#publicapiv1projectscolumnsdelete) - Delete a project column
* [publicApiV1ProjectsColumnsUpdate](docs/sdks/columns/README.md#publicapiv1projectscolumnsupdate) - Update a project column
* [publicApiV1ProjectsColumnsReorder](docs/sdks/columns/README.md#publicapiv1projectscolumnsreorder) - Reorder project columns

#### [Projects.CustomFields](docs/sdks/projectscustomfields/README.md)

* [publicApiV1ProjectsCustomFieldsCreate](docs/sdks/projectscustomfields/README.md#publicapiv1projectscustomfieldscreate) - Create a project custom field
* [publicApiV1ProjectsCustomFieldsList](docs/sdks/projectscustomfields/README.md#publicapiv1projectscustomfieldslist) - List project custom fields
* [publicApiV1ProjectsCustomFieldsDelete](docs/sdks/projectscustomfields/README.md#publicapiv1projectscustomfieldsdelete) - Delete a project custom field
* [publicApiV1ProjectsCustomFieldsUpdate](docs/sdks/projectscustomfields/README.md#publicapiv1projectscustomfieldsupdate) - Update a project custom field

#### [Projects.Tasks](docs/sdks/projectstasks/README.md)

* [publicApiV1ProjectsTasksExport](docs/sdks/projectstasks/README.md#publicapiv1projectstasksexport) - Export project tasks
* [publicApiV1ProjectsTasksImport](docs/sdks/projectstasks/README.md#publicapiv1projectstasksimport) - Import tasks into a project

#### [Projects.TimeInvoices](docs/sdks/timeinvoices/README.md)

* [publicApiV1ProjectsTimeInvoicesCreate](docs/sdks/timeinvoices/README.md#publicapiv1projectstimeinvoicescreate) - Invoice project time
* [publicApiV1ProjectsTimeInvoicesPreview](docs/sdks/timeinvoices/README.md#publicapiv1projectstimeinvoicespreview) - Preview a project time invoice

#### [Projects.TimeSummary](docs/sdks/timesummary/README.md)

* [publicApiV1ProjectsTimeSummaryShow](docs/sdks/timesummary/README.md#publicapiv1projectstimesummaryshow) - Retrieve a project time summary

### [Promotions](docs/sdks/promotions/README.md)

* [publicApiV1PromotionsCancel](docs/sdks/promotions/README.md#publicapiv1promotionscancel) - Cancel a promotion
* [publicApiV1PromotionsCreate](docs/sdks/promotions/README.md#publicapiv1promotionscreate) - Create a promotion
* [publicApiV1PromotionsList](docs/sdks/promotions/README.md#publicapiv1promotionslist) - List all promotions
* [publicApiV1PromotionsDelete](docs/sdks/promotions/README.md#publicapiv1promotionsdelete) - Delete a promotion
* [publicApiV1PromotionsShow](docs/sdks/promotions/README.md#publicapiv1promotionsshow) - Retrieve a promotion
* [publicApiV1PromotionsUpdate](docs/sdks/promotions/README.md#publicapiv1promotionsupdate) - Update a promotion

### [PurchaseInvoices](docs/sdks/purchaseinvoices/README.md)

* [publicApiV1PurchaseInvoicesAttachFile](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesattachfile) - Attach a file to an expense
* [publicApiV1PurchaseInvoicesBulkDelete](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesbulkdelete) - Bulk delete expenses
* [publicApiV1PurchaseInvoicesBulkStatus](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesbulkstatus) - Bulk change expense status
* [publicApiV1PurchaseInvoicesExpenseCategories](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesexpensecategories) - List expense categories
* [publicApiV1PurchaseInvoicesCreate](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicescreate) - Create an expense
* [publicApiV1PurchaseInvoicesList](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoiceslist) - List all expenses
* [publicApiV1PurchaseInvoicesDelete](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesdelete) - Delete an expense
* [publicApiV1PurchaseInvoicesShow](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesshow) - Retrieve an expense
* [publicApiV1PurchaseInvoicesUpdate](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesupdate) - Update an expense
* [publicApiV1PurchaseInvoicesDeleteFile](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesdeletefile) - Remove an expense file
* [publicApiV1PurchaseInvoicesFile](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesfile) - Download the original expense file
* [publicApiV1PurchaseInvoicesPaymentReceipt](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicespaymentreceipt) - Download the receipt PDF of an expense payment
* [publicApiV1PurchaseInvoicesFindByExternalId](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesfindbyexternalid) - Find an expense by external ID
* [publicApiV1PurchaseInvoicesStats](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesstats) - Get expense stats
* [publicApiV1PurchaseInvoicesOverdue](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesoverdue) - List overdue expenses
* [publicApiV1PurchaseInvoicesPending](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicespending) - List pending expenses
* [publicApiV1PurchaseInvoicesListPayments](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoiceslistpayments) - List expense payments
* [publicApiV1PurchaseInvoicesRegisterPayment](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesregisterpayment) - Register an expense payment
* [publicApiV1PurchaseInvoicesMarkPaid](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesmarkpaid) - Mark expense as paid
* [publicApiV1PurchaseInvoicesRegisterRefund](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesregisterrefund) - Register an expense refund
* [publicApiV1PurchaseInvoicesUpdatePayment](docs/sdks/purchaseinvoices/README.md#publicapiv1purchaseinvoicesupdatepayment) - Edit an expense payment

#### [PurchaseInvoices.ExpenseCategories](docs/sdks/expensecategories/README.md)

* [publicApiV1PurchaseInvoicesExpenseCategoriesArchive](docs/sdks/expensecategories/README.md#publicapiv1purchaseinvoicesexpensecategoriesarchive) - Archive an expense category
* [publicApiV1PurchaseInvoicesExpenseCategoriesCreate](docs/sdks/expensecategories/README.md#publicapiv1purchaseinvoicesexpensecategoriescreate) - Create an expense category
* [publicApiV1PurchaseInvoicesExpenseCategoriesRestore](docs/sdks/expensecategories/README.md#publicapiv1purchaseinvoicesexpensecategoriesrestore) - Restore an expense category
* [publicApiV1PurchaseInvoicesExpenseCategoriesUpdate](docs/sdks/expensecategories/README.md#publicapiv1purchaseinvoicesexpensecategoriesupdate) - Rename an expense category

#### [PurchaseInvoices.Match](docs/sdks/match/README.md)

* [publicApiV1PurchaseInvoicesMatchAccept](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchaccept) - Accept the deviation of a purchase invoice match
* [publicApiV1PurchaseInvoicesMatchShow](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchshow) - Get the three-way match of a purchase invoice
* [publicApiV1PurchaseInvoicesMatchLink](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchlink) - Link a purchase invoice to a purchase order
* [publicApiV1PurchaseInvoicesMatchCandidates](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchcandidates) - List purchase orders a purchase invoice can be linked to
* [publicApiV1PurchaseInvoicesMatchReject](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchreject) - Reject a purchase invoice match
* [publicApiV1PurchaseInvoicesMatchUnlink](docs/sdks/match/README.md#publicapiv1purchaseinvoicesmatchunlink) - Unlink a purchase invoice from its purchase order

### [PurchaseOrders](docs/sdks/purchaseorders/README.md)

* [publicApiV1PurchaseOrdersAssignPresentation](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersassignpresentation) - Assign the purchase-order visual template
* [publicApiV1PurchaseOrdersGetPresentation](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersgetpresentation) - Get the purchase-order presentation
* [publicApiV1PurchaseOrdersBulkCreate](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersbulkcreate) - Bulk create purchase orders
* [publicApiV1PurchaseOrdersBulkDelete](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersbulkdelete) - Bulk delete purchase orders
* [publicApiV1PurchaseOrdersBulkStatus](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersbulkstatus) - Bulk change purchase order status
* [publicApiV1PurchaseOrdersCancel](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderscancel) - Cancel a purchase order
* [publicApiV1PurchaseOrdersClose](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersclose) - Close a purchase order
* [publicApiV1PurchaseOrdersConfirm](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersconfirm) - Confirm a purchase order
* [publicApiV1PurchaseOrdersCreate](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderscreate) - Create a purchase order
* [publicApiV1PurchaseOrdersList](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderslist) - List all purchase orders
* [publicApiV1PurchaseOrdersDelete](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersdelete) - Delete a purchase order
* [publicApiV1PurchaseOrdersShow](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersshow) - Retrieve a purchase order
* [publicApiV1PurchaseOrdersUpdate](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersupdate) - Update a purchase order
* [publicApiV1PurchaseOrdersImportTemplate](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersimporttemplate) - Download the purchase order import template
* [publicApiV1PurchaseOrdersPdf](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderspdf) - Download purchase order PDF
* [publicApiV1PurchaseOrdersFindBySupplierReference](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersfindbysupplierreference) - Find a purchase order by supplier reference
* [publicApiV1PurchaseOrdersMatch](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersmatch) - Retrieve the three-way match of a purchase order
* [publicApiV1PurchaseOrdersReceivingPlan](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersreceivingplan) - Retrieve the receiving plan of a purchase order
* [publicApiV1PurchaseOrdersStats](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersstats) - Retrieve purchase order stats
* [publicApiV1PurchaseOrdersImport](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersimport) - Import purchase orders
* [publicApiV1PurchaseOrdersListPresentations](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderslistpresentations) - List retained purchase-order presentations
* [publicApiV1PurchaseOrdersActivities](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersactivities) - List purchase order activity
* [publicApiV1PurchaseOrdersStatuses](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersstatuses) - List purchase order statuses
* [publicApiV1PurchaseOrdersMarkAsSent](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersmarkassent) - Mark a purchase order as sent
* [publicApiV1PurchaseOrdersPreviewImport](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderspreviewimport) - Preview an import of purchase orders
* [publicApiV1PurchaseOrdersRevisePresentation](docs/sdks/purchaseorders/README.md#publicapiv1purchaseordersrevisepresentation) - Create a purchase-order presentation revision
* [publicApiV1PurchaseOrdersSend](docs/sdks/purchaseorders/README.md#publicapiv1purchaseorderssend) - Send a purchase order to its supplier

#### [PurchaseOrders.Imports](docs/sdks/purchaseordersimports/README.md)

* [publicApiV1PurchaseOrdersImportsErrors](docs/sdks/purchaseordersimports/README.md#publicapiv1purchaseordersimportserrors) - Download purchase order import errors
* [publicApiV1PurchaseOrdersImportsShow](docs/sdks/purchaseordersimports/README.md#publicapiv1purchaseordersimportsshow) - Retrieve a purchase order import

#### [PurchaseOrders.Lines](docs/sdks/purchaseorderslines/README.md)

* [publicApiV1PurchaseOrdersLinesCreate](docs/sdks/purchaseorderslines/README.md#publicapiv1purchaseorderslinescreate) - Add a line to a purchase order
* [publicApiV1PurchaseOrdersLinesList](docs/sdks/purchaseorderslines/README.md#publicapiv1purchaseorderslineslist) - List the lines of a purchase order
* [publicApiV1PurchaseOrdersLinesDelete](docs/sdks/purchaseorderslines/README.md#publicapiv1purchaseorderslinesdelete) - Delete a line of a purchase order
* [publicApiV1PurchaseOrdersLinesUpdate](docs/sdks/purchaseorderslines/README.md#publicapiv1purchaseorderslinesupdate) - Update a line of a purchase order

#### [PurchaseOrders.Receipts](docs/sdks/receipts/README.md)

* [publicApiV1PurchaseOrdersReceiptsList](docs/sdks/receipts/README.md#publicapiv1purchaseordersreceiptslist) - List the goods receipts of a purchase order
* [publicApiV1PurchaseOrdersReceiptsCreate](docs/sdks/receipts/README.md#publicapiv1purchaseordersreceiptscreate) - Register a goods receipt for a purchase order

### [PurchaseReceipts](docs/sdks/purchasereceipts/README.md)

* [publicApiV1PurchaseReceiptsCreate](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptscreate) - Create a purchase receipt
* [publicApiV1PurchaseReceiptsList](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptslist) - List purchase receipts
* [publicApiV1PurchaseReceiptsDelete](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsdelete) - Delete a purchase receipt
* [publicApiV1PurchaseReceiptsShow](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsshow) - Retrieve a purchase receipt
* [publicApiV1PurchaseReceiptsUpdate](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsupdate) - Update a purchase receipt
* [publicApiV1PurchaseReceiptsPdf](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptspdf) - Download purchase receipt PDF
* [publicApiV1PurchaseReceiptsFindByExternalId](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsfindbyexternalid) - Find a purchase receipt by external ID
* [publicApiV1PurchaseReceiptsItpSummary](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsitpsummary) - Get the monthly ITP summary
* [publicApiV1PurchaseReceiptsIssue](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsissue) - Issue a purchase receipt
* [publicApiV1PurchaseReceiptsSign](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptssign) - Sign a purchase receipt
* [publicApiV1PurchaseReceiptsVoid](docs/sdks/purchasereceipts/README.md#publicapiv1purchasereceiptsvoid) - Void a purchase receipt

### [PurchaseReorderSuggestions](docs/sdks/purchasereordersuggestions/README.md)

* [publicApiV1PurchaseReorderSuggestionsAccept](docs/sdks/purchasereordersuggestions/README.md#publicapiv1purchasereordersuggestionsaccept) - Accept a reorder suggestion
* [publicApiV1PurchaseReorderSuggestionsList](docs/sdks/purchasereordersuggestions/README.md#publicapiv1purchasereordersuggestionslist) - List reorder suggestions
* [publicApiV1PurchaseReorderSuggestionsPreview](docs/sdks/purchasereordersuggestions/README.md#publicapiv1purchasereordersuggestionspreview) - Preview the drafts of a reorder acceptance

### [PurchaseScanEmails](docs/sdks/purchasescanemails/README.md)

* [publicApiV1PurchaseScanEmailsList](docs/sdks/purchasescanemails/README.md#publicapiv1purchasescanemailslist) - List purchase scanner emails

### [PurchaseScans](docs/sdks/purchasescans/README.md)

* [publicApiV1PurchaseScansArchive](docs/sdks/purchasescans/README.md#publicapiv1purchasescansarchive) - Archive a purchase scan
* [publicApiV1PurchaseScansShow](docs/sdks/purchasescans/README.md#publicapiv1purchasescansshow) - Retrieve a purchase scan
* [publicApiV1PurchaseScansConvert](docs/sdks/purchasescans/README.md#publicapiv1purchasescansconvert) - Create the expense from a scan
* [publicApiV1PurchaseScansSource](docs/sdks/purchasescans/README.md#publicapiv1purchasescanssource) - Download the original document
* [publicApiV1PurchaseScansStats](docs/sdks/purchasescans/README.md#publicapiv1purchasescansstats) - Get purchase scanner stats
* [publicApiV1PurchaseScansDuplicateResolution](docs/sdks/purchasescans/README.md#publicapiv1purchasescansduplicateresolution) - Resolve a duplicate purchase scan
* [publicApiV1PurchaseScansRestore](docs/sdks/purchasescans/README.md#publicapiv1purchasescansrestore) - Restore an archived purchase scan
* [publicApiV1PurchaseScansRetry](docs/sdks/purchasescans/README.md#publicapiv1purchasescansretry) - Retry a failed purchase scan
* [publicApiV1PurchaseScansReview](docs/sdks/purchasescans/README.md#publicapiv1purchasescansreview) - Save the review of a purchase scan
* [publicApiV1PurchaseScansList](docs/sdks/purchasescans/README.md#publicapiv1purchasescanslist) - List purchase scans
* [publicApiV1PurchaseScansCreate](docs/sdks/purchasescans/README.md#publicapiv1purchasescanscreate) - Upload documents to the purchase scanner

### [Quotes](docs/sdks/quotes/README.md)

* [publicApiV1QuotesAccept](docs/sdks/quotes/README.md#publicapiv1quotesaccept) - Accept a quote
* [publicApiV1QuotesAssignPresentation](docs/sdks/quotes/README.md#publicapiv1quotesassignpresentation) - Assign the quote visual template
* [publicApiV1QuotesGetPresentation](docs/sdks/quotes/README.md#publicapiv1quotesgetpresentation) - Get the quote presentation
* [publicApiV1QuotesBulkDelete](docs/sdks/quotes/README.md#publicapiv1quotesbulkdelete) - Bulk delete quotes
* [publicApiV1QuotesBulkPdf](docs/sdks/quotes/README.md#publicapiv1quotesbulkpdf) - Bulk download quote PDFs
* [publicApiV1QuotesBulkSend](docs/sdks/quotes/README.md#publicapiv1quotesbulksend) - Bulk send quotes
* [publicApiV1QuotesBulkStatus](docs/sdks/quotes/README.md#publicapiv1quotesbulkstatus) - Bulk change quote status
* [publicApiV1QuotesConvert](docs/sdks/quotes/README.md#publicapiv1quotesconvert) - Convert quote to invoice
* [publicApiV1QuotesConvertToSalesOrder](docs/sdks/quotes/README.md#publicapiv1quotesconverttosalesorder) - Convert quote to sales order
* [publicApiV1QuotesCreate](docs/sdks/quotes/README.md#publicapiv1quotescreate) - Create a quote
* [publicApiV1QuotesList](docs/sdks/quotes/README.md#publicapiv1quoteslist) - List all quotes
* [publicApiV1QuotesDelete](docs/sdks/quotes/README.md#publicapiv1quotesdelete) - Delete a quote
* [publicApiV1QuotesShow](docs/sdks/quotes/README.md#publicapiv1quotesshow) - Retrieve a quote
* [publicApiV1QuotesUpdate](docs/sdks/quotes/README.md#publicapiv1quotesupdate) - Update a quote
* [publicApiV1QuotesPdf](docs/sdks/quotes/README.md#publicapiv1quotespdf) - Download quote PDF
* [publicApiV1QuotesDuplicate](docs/sdks/quotes/README.md#publicapiv1quotesduplicate) - Duplicate a quote
* [publicApiV1QuotesFindByExternalId](docs/sdks/quotes/README.md#publicapiv1quotesfindbyexternalid) - Find a quote by external ID
* [publicApiV1QuotesPublicLinkGet](docs/sdks/quotes/README.md#publicapiv1quotespubliclinkget) - Retrieve quote public link
* [publicApiV1QuotesPublicLinkUpdate](docs/sdks/quotes/README.md#publicapiv1quotespubliclinkupdate) - Update quote public link
* [publicApiV1QuotesStats](docs/sdks/quotes/README.md#publicapiv1quotesstats) - Get quote stats
* [publicApiV1QuotesListPresentations](docs/sdks/quotes/README.md#publicapiv1quoteslistpresentations) - List retained quote presentations
* [publicApiV1QuotesStatuses](docs/sdks/quotes/README.md#publicapiv1quotesstatuses) - List quote statuses
* [publicApiV1QuotesPublicLinkRegenerate](docs/sdks/quotes/README.md#publicapiv1quotespubliclinkregenerate) - Regenerate quote public link
* [publicApiV1QuotesReject](docs/sdks/quotes/README.md#publicapiv1quotesreject) - Reject a quote
* [publicApiV1QuotesRevisePresentation](docs/sdks/quotes/README.md#publicapiv1quotesrevisepresentation) - Create a quote presentation revision
* [publicApiV1QuotesSend](docs/sdks/quotes/README.md#publicapiv1quotessend) - Send quote by email

### [RecurringInvoices](docs/sdks/recurringinvoices/README.md)

* [publicApiV1RecurringInvoicesActivate](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesactivate) - Activate recurring invoice
* [publicApiV1RecurringInvoicesBulkDelete](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesbulkdelete) - Bulk delete recurring invoices
* [publicApiV1RecurringInvoicesBulkStatus](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesbulkstatus) - Bulk change recurring invoice status
* [publicApiV1RecurringInvoicesCancel](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicescancel) - Cancel recurring invoice
* [publicApiV1RecurringInvoicesCreate](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicescreate) - Create a recurring invoice
* [publicApiV1RecurringInvoicesList](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoiceslist) - List all recurring invoices
* [publicApiV1RecurringInvoicesDelete](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesdelete) - Delete a recurring invoice
* [publicApiV1RecurringInvoicesShow](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesshow) - Retrieve a recurring invoice
* [publicApiV1RecurringInvoicesUpdate](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesupdate) - Update a recurring invoice
* [publicApiV1RecurringInvoicesFindByExternalId](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesfindbyexternalid) - Find a recurring invoice by external ID
* [publicApiV1RecurringInvoicesGenerate](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesgenerate) - Generate an invoice from a recurring template
* [publicApiV1RecurringInvoicesStats](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesstats) - Retrieve recurring invoice stats
* [publicApiV1RecurringInvoicesActivities](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesactivities) - List recurring invoice activity
* [publicApiV1RecurringInvoicesLogs](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoiceslogs) - List recurring invoice execution logs
* [publicApiV1RecurringInvoicesPause](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicespause) - Pause recurring invoice
* [publicApiV1RecurringInvoicesPreview](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicespreview) - Preview upcoming recurring invoice dates
* [publicApiV1RecurringInvoicesResume](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesresume) - Resume recurring invoice
* [publicApiV1RecurringInvoicesSkip](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesskip) - Skip the next recurring invoice generation
* [publicApiV1RecurringInvoicesUnskip](docs/sdks/recurringinvoices/README.md#publicapiv1recurringinvoicesunskip) - Undo the skip of a recurring invoice generation

### [Returns](docs/sdks/returns/README.md)

* [publicApiV1ReturnsApprove](docs/sdks/returns/README.md#publicapiv1returnsapprove) - Approve a return
* [publicApiV1ReturnsCreate](docs/sdks/returns/README.md#publicapiv1returnscreate) - Request a return
* [publicApiV1ReturnsList](docs/sdks/returns/README.md#publicapiv1returnslist) - List all returns
* [publicApiV1ReturnsDelete](docs/sdks/returns/README.md#publicapiv1returnsdelete) - Delete a return
* [publicApiV1ReturnsShow](docs/sdks/returns/README.md#publicapiv1returnsshow) - Retrieve a return
* [publicApiV1ReturnsUpdate](docs/sdks/returns/README.md#publicapiv1returnsupdate) - Update a return
* [publicApiV1ReturnsPdf](docs/sdks/returns/README.md#publicapiv1returnspdf) - Download return sheet PDF
* [publicApiV1ReturnsStatuses](docs/sdks/returns/README.md#publicapiv1returnsstatuses) - List return statuses
* [publicApiV1ReturnsReturnableLines](docs/sdks/returns/README.md#publicapiv1returnsreturnablelines) - List the returnable lines of a document
* [publicApiV1ReturnsOrigins](docs/sdks/returns/README.md#publicapiv1returnsorigins) - List the returnable origins
* [publicApiV1ReturnsRefundPreview](docs/sdks/returns/README.md#publicapiv1returnsrefundpreview) - Preview the refund of a return
* [publicApiV1ReturnsReceive](docs/sdks/returns/README.md#publicapiv1returnsreceive) - Receive a return
* [publicApiV1ReturnsRefund](docs/sdks/returns/README.md#publicapiv1returnsrefund) - Refund a return
* [publicApiV1ReturnsReject](docs/sdks/returns/README.md#publicapiv1returnsreject) - Reject a return
* [publicApiV1ReturnsSend](docs/sdks/returns/README.md#publicapiv1returnssend) - Send a return sheet

#### [Returns.CorrectiveCandidates](docs/sdks/correctivecandidates/README.md)

* [publicApiV1ReturnsCorrectiveCandidatesList](docs/sdks/correctivecandidates/README.md#publicapiv1returnscorrectivecandidateslist) - List the corrective invoice candidates of a return

### [SalesOrders](docs/sdks/salesorders/README.md)

* [publicApiV1SalesOrdersAssignPresentation](docs/sdks/salesorders/README.md#publicapiv1salesordersassignpresentation) - Assign the sales-order visual template
* [publicApiV1SalesOrdersGetPresentation](docs/sdks/salesorders/README.md#publicapiv1salesordersgetpresentation) - Get the sales-order presentation
* [publicApiV1SalesOrdersBulkCreate](docs/sdks/salesorders/README.md#publicapiv1salesordersbulkcreate) - Bulk create sales orders
* [publicApiV1SalesOrdersBulkDelete](docs/sdks/salesorders/README.md#publicapiv1salesordersbulkdelete) - Bulk delete sales orders
* [publicApiV1SalesOrdersBulkStatus](docs/sdks/salesorders/README.md#publicapiv1salesordersbulkstatus) - Bulk change sales order status
* [publicApiV1SalesOrdersCancel](docs/sdks/salesorders/README.md#publicapiv1salesorderscancel) - Cancel a sales order
* [publicApiV1SalesOrdersClose](docs/sdks/salesorders/README.md#publicapiv1salesordersclose) - Close a sales order
* [publicApiV1SalesOrdersConfirm](docs/sdks/salesorders/README.md#publicapiv1salesordersconfirm) - Confirm a sales order
* [publicApiV1SalesOrdersConvertToDeliveryNote](docs/sdks/salesorders/README.md#publicapiv1salesordersconverttodeliverynote) - Convert a sales order to a delivery note
* [publicApiV1SalesOrdersConvertToDeliveryNotes](docs/sdks/salesorders/README.md#publicapiv1salesordersconverttodeliverynotes) - Serve a sales order from several warehouses
* [publicApiV1SalesOrdersConvertToInvoice](docs/sdks/salesorders/README.md#publicapiv1salesordersconverttoinvoice) - Convert a sales order to an invoice
* [publicApiV1SalesOrdersCreate](docs/sdks/salesorders/README.md#publicapiv1salesorderscreate) - Create a sales order
* [publicApiV1SalesOrdersList](docs/sdks/salesorders/README.md#publicapiv1salesorderslist) - List all sales orders
* [publicApiV1SalesOrdersDelete](docs/sdks/salesorders/README.md#publicapiv1salesordersdelete) - Delete a sales order
* [publicApiV1SalesOrdersShow](docs/sdks/salesorders/README.md#publicapiv1salesordersshow) - Retrieve a sales order
* [publicApiV1SalesOrdersUpdate](docs/sdks/salesorders/README.md#publicapiv1salesordersupdate) - Update a sales order
* [publicApiV1SalesOrdersImportTemplate](docs/sdks/salesorders/README.md#publicapiv1salesordersimporttemplate) - Download the sales order import template
* [publicApiV1SalesOrdersPdf](docs/sdks/salesorders/README.md#publicapiv1salesorderspdf) - Download sales order PDF
* [publicApiV1SalesOrdersFindByExternalId](docs/sdks/salesorders/README.md#publicapiv1salesordersfindbyexternalid) - Find a sales order by external id
* [publicApiV1SalesOrdersServingPlan](docs/sdks/salesorders/README.md#publicapiv1salesordersservingplan) - Retrieve the serving plan of a sales order
* [publicApiV1SalesOrdersStats](docs/sdks/salesorders/README.md#publicapiv1salesordersstats) - Retrieve sales order stats
* [publicApiV1SalesOrdersImport](docs/sdks/salesorders/README.md#publicapiv1salesordersimport) - Import sales orders
* [publicApiV1SalesOrdersLinkContact](docs/sdks/salesorders/README.md#publicapiv1salesorderslinkcontact) - Link a contact to a sales order
* [publicApiV1SalesOrdersListPresentations](docs/sdks/salesorders/README.md#publicapiv1salesorderslistpresentations) - List retained sales-order presentations
* [publicApiV1SalesOrdersActivities](docs/sdks/salesorders/README.md#publicapiv1salesordersactivities) - List sales order activity
* [publicApiV1SalesOrdersStatuses](docs/sdks/salesorders/README.md#publicapiv1salesordersstatuses) - List sales order statuses
* [publicApiV1SalesOrdersPreviewImport](docs/sdks/salesorders/README.md#publicapiv1salesorderspreviewimport) - Preview an import of sales orders
* [publicApiV1SalesOrdersPublicLinkRegenerate](docs/sdks/salesorders/README.md#publicapiv1salesorderspubliclinkregenerate) - Regenerate sales order public link
* [publicApiV1SalesOrdersRevisePresentation](docs/sdks/salesorders/README.md#publicapiv1salesordersrevisepresentation) - Create a sales-order presentation revision
* [publicApiV1SalesOrdersSend](docs/sdks/salesorders/README.md#publicapiv1salesorderssend) - Send a sales order

#### [SalesOrders.Buyer](docs/sdks/buyer/README.md)

* [publicApiV1SalesOrdersBuyerUpdate](docs/sdks/buyer/README.md#publicapiv1salesordersbuyerupdate) - Update the buyer of a sales order

#### [SalesOrders.Imports](docs/sdks/salesordersimports/README.md)

* [publicApiV1SalesOrdersImportsErrors](docs/sdks/salesordersimports/README.md#publicapiv1salesordersimportserrors) - Download sales order import errors
* [publicApiV1SalesOrdersImportsShow](docs/sdks/salesordersimports/README.md#publicapiv1salesordersimportsshow) - Retrieve a sales order import

#### [SalesOrders.Lines](docs/sdks/salesorderslines/README.md)

* [publicApiV1SalesOrdersLinesCreate](docs/sdks/salesorderslines/README.md#publicapiv1salesorderslinescreate) - Add a line to a sales order
* [publicApiV1SalesOrdersLinesList](docs/sdks/salesorderslines/README.md#publicapiv1salesorderslineslist) - List the lines of a sales order
* [publicApiV1SalesOrdersLinesDelete](docs/sdks/salesorderslines/README.md#publicapiv1salesorderslinesdelete) - Delete a line of a sales order
* [publicApiV1SalesOrdersLinesUpdate](docs/sdks/salesorderslines/README.md#publicapiv1salesorderslinesupdate) - Update a line of a sales order

#### [SalesOrders.PublicLink](docs/sdks/salesorderspubliclink/README.md)

* [publicApiV1SalesOrdersPublicLinkGet](docs/sdks/salesorderspubliclink/README.md#publicapiv1salesorderspubliclinkget) - Retrieve a sales order public link
* [publicApiV1SalesOrdersPublicLinkUpdate](docs/sdks/salesorderspubliclink/README.md#publicapiv1salesorderspubliclinkupdate) - Update a sales order public link

#### [SalesOrders.ShippingAddress](docs/sdks/shippingaddress/README.md)

* [publicApiV1SalesOrdersShippingAddressUpdate](docs/sdks/shippingaddress/README.md#publicapiv1salesordersshippingaddressupdate) - Update the shipping address of a sales order

### [SelfBilledInvoices](docs/sdks/selfbilledinvoices/README.md)

* [publicApiV1SelfBilledInvoicesAnnul](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesannul) - Annul a self-billed invoice
* [publicApiV1SelfBilledInvoicesCreate](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicescreate) - Create a self-billed invoice
* [publicApiV1SelfBilledInvoicesList](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoiceslist) - List self-billed invoices
* [publicApiV1SelfBilledInvoicesDelete](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesdelete) - Delete a self-billed invoice
* [publicApiV1SelfBilledInvoicesShow](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesshow) - Retrieve a self-billed invoice
* [publicApiV1SelfBilledInvoicesUpdate](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesupdate) - Update a self-billed invoice
* [publicApiV1SelfBilledInvoicesPdf](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicespdf) - Download self-billed invoice PDF
* [publicApiV1SelfBilledInvoicesFindByExternalId](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesfindbyexternalid) - Find a self-billed invoice by external ID
* [publicApiV1SelfBilledInvoicesVerifactuGet](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesverifactuget) - Retrieve self-billed invoice VeriFactu record
* [publicApiV1SelfBilledInvoicesIssue](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesissue) - Issue a self-billed invoice
* [publicApiV1SelfBilledInvoicesAcceptance](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicesacceptance) - Record the decision of the supplier on a self-billed invoice
* [publicApiV1SelfBilledInvoicesSend](docs/sdks/selfbilledinvoices/README.md#publicapiv1selfbilledinvoicessend) - Send a self-billed invoice to the supplier

### [SelfBilling](docs/sdks/selfbilling/README.md)

* [publicApiV1SelfBillingPoliceRegister](docs/sdks/selfbilling/README.md#publicapiv1selfbillingpoliceregister) - Download the police register of a period

### [SelfBillingAgreements](docs/sdks/selfbillingagreements/README.md)

* [publicApiV1SelfBillingAgreementsCreate](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementscreate) - Create a self-billing agreement
* [publicApiV1SelfBillingAgreementsList](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementslist) - List self-billing agreements
* [publicApiV1SelfBillingAgreementsPdf](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementspdf) - Download self-billing agreement PDF
* [publicApiV1SelfBillingAgreementsRevoke](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementsrevoke) - Revoke a self-billing agreement
* [publicApiV1SelfBillingAgreementsShow](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementsshow) - Retrieve a self-billing agreement
* [publicApiV1SelfBillingAgreementsUpdate](docs/sdks/selfbillingagreements/README.md#publicapiv1selfbillingagreementsupdate) - Update a self-billing agreement

#### [SelfBillingAgreements.Document](docs/sdks/document/README.md)

* [publicApiV1SelfBillingAgreementsDocumentDownload](docs/sdks/document/README.md#publicapiv1selfbillingagreementsdocumentdownload) - Download the signed copy of a self-billing agreement
* [publicApiV1SelfBillingAgreementsDocumentUpload](docs/sdks/document/README.md#publicapiv1selfbillingagreementsdocumentupload) - Upload the signed copy of a self-billing agreement

### [SelfBillingSettings](docs/sdks/selfbillingsettings/README.md)

* [publicApiV1SelfBillingSettingsShow](docs/sdks/selfbillingsettings/README.md#publicapiv1selfbillingsettingsshow) - Retrieve the self-billing settings
* [publicApiV1SelfBillingSettingsUpdate](docs/sdks/selfbillingsettings/README.md#publicapiv1selfbillingsettingsupdate) - Update the self-billing settings

### [SepaBatches](docs/sdks/sepabatches/README.md)

* [publicApiV1SepaBatchesAddItems](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesadditems) - Add items to a SEPA batch
* [publicApiV1SepaBatchesCancel](docs/sdks/sepabatches/README.md#publicapiv1sepabatchescancel) - Cancel a SEPA batch
* [publicApiV1SepaBatchesClose](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesclose) - Close a SEPA batch
* [publicApiV1SepaBatchesCreate](docs/sdks/sepabatches/README.md#publicapiv1sepabatchescreate) - Create a SEPA batch
* [publicApiV1SepaBatchesList](docs/sdks/sepabatches/README.md#publicapiv1sepabatcheslist) - List SEPA batches
* [publicApiV1SepaBatchesDelete](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesdelete) - Delete a SEPA batch
* [publicApiV1SepaBatchesShow](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesshow) - Retrieve a SEPA batch
* [publicApiV1SepaBatchesDownloadFile](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesdownloadfile) - Download the file of a SEPA batch
* [publicApiV1SepaBatchesIssue](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesissue) - Issue a SEPA batch
* [publicApiV1SepaBatchesMarkSent](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesmarksent) - Mark a SEPA batch as sent
* [publicApiV1SepaBatchesStatusReport](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesstatusreport) - Upload the status report of a SEPA batch
* [publicApiV1SepaBatchesRemoveItem](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesremoveitem) - Remove an item from a SEPA batch
* [publicApiV1SepaBatchesUpdateItem](docs/sdks/sepabatches/README.md#publicapiv1sepabatchesupdateitem) - Update an item of a SEPA batch

### [SepaCreditorIdentifiers](docs/sdks/sepacreditoridentifiers/README.md)

* [publicApiV1SepaCreditorIdentifiersArchive](docs/sdks/sepacreditoridentifiers/README.md#publicapiv1sepacreditoridentifiersarchive) - Archive a SEPA creditor identifier
* [publicApiV1SepaCreditorIdentifiersCreate](docs/sdks/sepacreditoridentifiers/README.md#publicapiv1sepacreditoridentifierscreate) - Create a SEPA creditor identifier
* [publicApiV1SepaCreditorIdentifiersList](docs/sdks/sepacreditoridentifiers/README.md#publicapiv1sepacreditoridentifierslist) - List SEPA creditor identifiers

### [SepaMandates](docs/sdks/sepamandates/README.md)

* [publicApiV1SepaMandatesConfirmB2b](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesconfirmb2b) - Confirm a B2B SEPA mandate
* [publicApiV1SepaMandatesCreate](docs/sdks/sepamandates/README.md#publicapiv1sepamandatescreate) - Create a SEPA mandate
* [publicApiV1SepaMandatesList](docs/sdks/sepamandates/README.md#publicapiv1sepamandateslist) - List SEPA mandates
* [publicApiV1SepaMandatesDelete](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesdelete) - Delete a SEPA mandate
* [publicApiV1SepaMandatesShow](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesshow) - Retrieve a SEPA mandate
* [publicApiV1SepaMandatesPdf](docs/sdks/sepamandates/README.md#publicapiv1sepamandatespdf) - Download the PDF of a SEPA mandate
* [publicApiV1SepaMandatesSignatureLinkGenerate](docs/sdks/sepamandates/README.md#publicapiv1sepamandatessignaturelinkgenerate) - Generate the signature link of a SEPA mandate
* [publicApiV1SepaMandatesSignatureLink](docs/sdks/sepamandates/README.md#publicapiv1sepamandatessignaturelink) - Retrieve the signature link status of a SEPA mandate
* [publicApiV1SepaMandatesRecordEvidence](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesrecordevidence) - Record the signature of a SEPA mandate
* [publicApiV1SepaMandatesEvidence](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesevidence) - Retrieve the evidence of a SEPA mandate
* [publicApiV1SepaMandatesSignatureLinkRegenerate](docs/sdks/sepamandates/README.md#publicapiv1sepamandatessignaturelinkregenerate) - Regenerate the signature link of a SEPA mandate
* [publicApiV1SepaMandatesRevoke](docs/sdks/sepamandates/README.md#publicapiv1sepamandatesrevoke) - Revoke a SEPA mandate
* [publicApiV1SepaMandatesSignatureLinkRevoke](docs/sdks/sepamandates/README.md#publicapiv1sepamandatessignaturelinkrevoke) - Revoke the signature link of a SEPA mandate
* [publicApiV1SepaMandatesSignatureLinkSend](docs/sdks/sepamandates/README.md#publicapiv1sepamandatessignaturelinksend) - Email the signature link of a SEPA mandate

### [Series](docs/sdks/series/README.md)

* [publicApiV1SeriesArchive](docs/sdks/series/README.md#publicapiv1seriesarchive) - Archive a series
* [publicApiV1SeriesAssignPdfTemplate](docs/sdks/series/README.md#publicapiv1seriesassignpdftemplate) - Assign the PDF template of a series
* [publicApiV1SeriesGetPdfTemplate](docs/sdks/series/README.md#publicapiv1seriesgetpdftemplate) - Retrieve the PDF template of a series
* [publicApiV1SeriesBootstrap](docs/sdks/series/README.md#publicapiv1seriesbootstrap) - Bootstrap the default series of a company
* [publicApiV1SeriesCreate](docs/sdks/series/README.md#publicapiv1seriescreate) - Create a series
* [publicApiV1SeriesList](docs/sdks/series/README.md#publicapiv1serieslist) - List all series
* [publicApiV1SeriesFindByCode](docs/sdks/series/README.md#publicapiv1seriesfindbycode) - Find a series by code
* [publicApiV1SeriesDefault](docs/sdks/series/README.md#publicapiv1seriesdefault) - Get the default series for a document type
* [publicApiV1SeriesActivities](docs/sdks/series/README.md#publicapiv1seriesactivities) - List series activity timeline
* [publicApiV1SeriesStats](docs/sdks/series/README.md#publicapiv1seriesstats) - Get series stats
* [publicApiV1SeriesActive](docs/sdks/series/README.md#publicapiv1seriesactive) - List active series by document type
* [publicApiV1SeriesSetDefault](docs/sdks/series/README.md#publicapiv1seriessetdefault) - Mark a series as default for its type
* [publicApiV1SeriesShow](docs/sdks/series/README.md#publicapiv1seriesshow) - Retrieve a series
* [publicApiV1SeriesUpdate](docs/sdks/series/README.md#publicapiv1seriesupdate) - Update a series
* [publicApiV1SeriesUnarchive](docs/sdks/series/README.md#publicapiv1seriesunarchive) - Unarchive a series

### [Shopify.Stores](docs/sdks/shopifystores/README.md)

* [publicApiV1ShopifyStoresConnectionTest](docs/sdks/shopifystores/README.md#publicapiv1shopifystoresconnectiontest) - Test a Shopify store connection

### [StockAvailability](docs/sdks/stockavailability/README.md)

* [publicApiV1StockAvailabilityBatch](docs/sdks/stockavailability/README.md#publicapiv1stockavailabilitybatch) - Retrieve stock availability in batch
* [publicApiV1StockAvailabilityList](docs/sdks/stockavailability/README.md#publicapiv1stockavailabilitylist) - List stock availability
* [publicApiV1StockAvailabilityShow](docs/sdks/stockavailability/README.md#publicapiv1stockavailabilityshow) - Retrieve the stock availability of an article

#### [StockAvailability.Commitments](docs/sdks/commitments/README.md)

* [publicApiV1StockAvailabilityCommitmentsList](docs/sdks/commitments/README.md#publicapiv1stockavailabilitycommitmentslist) - List the commitments over an article

### [StockMovements](docs/sdks/stockmovements/README.md)

* [publicApiV1StockMovementsList](docs/sdks/stockmovements/README.md#publicapiv1stockmovementslist) - List the stock movements of the company

### [StockReservations](docs/sdks/stockreservations/README.md)

* [publicApiV1StockReservationsCreate](docs/sdks/stockreservations/README.md#publicapiv1stockreservationscreate) - Create a stock reservation
* [publicApiV1StockReservationsList](docs/sdks/stockreservations/README.md#publicapiv1stockreservationslist) - List all stock reservations
* [publicApiV1StockReservationsFindByHolder](docs/sdks/stockreservations/README.md#publicapiv1stockreservationsfindbyholder) - Find the stock reservations of a holder
* [publicApiV1StockReservationsStatuses](docs/sdks/stockreservations/README.md#publicapiv1stockreservationsstatuses) - List stock reservation statuses
* [publicApiV1StockReservationsRelease](docs/sdks/stockreservations/README.md#publicapiv1stockreservationsrelease) - Release a stock reservation
* [publicApiV1StockReservationsReleaseByHolder](docs/sdks/stockreservations/README.md#publicapiv1stockreservationsreleasebyholder) - Release the stock reservations of a holder
* [publicApiV1StockReservationsShow](docs/sdks/stockreservations/README.md#publicapiv1stockreservationsshow) - Retrieve a stock reservation

### [StockTransfers](docs/sdks/stocktransfers/README.md)

* [publicApiV1StockTransfersCancel](docs/sdks/stocktransfers/README.md#publicapiv1stocktransferscancel) - Cancel a stock transfer
* [publicApiV1StockTransfersCreate](docs/sdks/stocktransfers/README.md#publicapiv1stocktransferscreate) - Create a stock transfer
* [publicApiV1StockTransfersList](docs/sdks/stocktransfers/README.md#publicapiv1stocktransferslist) - List all stock transfers
* [publicApiV1StockTransfersDispatch](docs/sdks/stocktransfers/README.md#publicapiv1stocktransfersdispatch) - Dispatch a stock transfer
* [publicApiV1StockTransfersPdf](docs/sdks/stocktransfers/README.md#publicapiv1stocktransferspdf) - Download stock transfer note PDF
* [publicApiV1StockTransfersStatuses](docs/sdks/stocktransfers/README.md#publicapiv1stocktransfersstatuses) - List stock transfer statuses
* [publicApiV1StockTransfersReceive](docs/sdks/stocktransfers/README.md#publicapiv1stocktransfersreceive) - Receive a stock transfer
* [publicApiV1StockTransfersSend](docs/sdks/stocktransfers/README.md#publicapiv1stocktransferssend) - Send a stock transfer note
* [publicApiV1StockTransfersShow](docs/sdks/stocktransfers/README.md#publicapiv1stocktransfersshow) - Retrieve a stock transfer
* [publicApiV1StockTransfersUpdate](docs/sdks/stocktransfers/README.md#publicapiv1stocktransfersupdate) - Update a stock transfer

#### [StockTransfers.Lines](docs/sdks/stocktransferslines/README.md)

* [publicApiV1StockTransfersLinesCreate](docs/sdks/stocktransferslines/README.md#publicapiv1stocktransferslinescreate) - Add a line to a stock transfer
* [publicApiV1StockTransfersLinesList](docs/sdks/stocktransferslines/README.md#publicapiv1stocktransferslineslist) - List the lines of a stock transfer
* [publicApiV1StockTransfersLinesDelete](docs/sdks/stocktransferslines/README.md#publicapiv1stocktransferslinesdelete) - Remove a line from a stock transfer
* [publicApiV1StockTransfersLinesUpdate](docs/sdks/stocktransferslines/README.md#publicapiv1stocktransferslinesupdate) - Update a line of a stock transfer

#### [StockTransfers.Preparation](docs/sdks/preparation/README.md)

* [publicApiV1StockTransfersPreparationUpdate](docs/sdks/preparation/README.md#publicapiv1stocktransferspreparationupdate) - Save the preparation of a stock transfer

### [Storefront.Availability](docs/sdks/availability/README.md)

* [publicApiV1StorefrontAvailabilityBulkResolve](docs/sdks/availability/README.md#publicapiv1storefrontavailabilitybulkresolve) - Resolve storefront availability in bulk
* [publicApiV1StorefrontAvailabilityShow](docs/sdks/availability/README.md#publicapiv1storefrontavailabilityshow) - Retrieve storefront availability

### [Storefront.CatalogSelections](docs/sdks/catalogselections/README.md)

* [publicApiV1StorefrontCatalogSelectionsResolve](docs/sdks/catalogselections/README.md#publicapiv1storefrontcatalogselectionsresolve) - Resolve a storefront catalog selection

### [Storefront.Categories](docs/sdks/categories/README.md)

* [publicApiV1StorefrontCategoriesList](docs/sdks/categories/README.md#publicapiv1storefrontcategorieslist) - List storefront categories

### [Storefront.Orders](docs/sdks/orders/README.md)

* [publicApiV1StorefrontOrdersConfirmPayment](docs/sdks/orders/README.md#publicapiv1storefrontordersconfirmpayment) - Confirm the payment of a storefront order
* [publicApiV1StorefrontOrdersCreate](docs/sdks/orders/README.md#publicapiv1storefrontorderscreate) - Create a storefront order
* [publicApiV1StorefrontOrdersShow](docs/sdks/orders/README.md#publicapiv1storefrontordersshow) - Retrieve a storefront order
* [publicApiV1StorefrontOrdersTracking](docs/sdks/orders/README.md#publicapiv1storefrontorderstracking) - Retrieve the shipment tracking of a storefront order
* [publicApiV1StorefrontOrdersCheckout](docs/sdks/orders/README.md#publicapiv1storefrontorderscheckout) - Start the checkout of a storefront order

#### [Storefront.Orders.BuyerIdentity](docs/sdks/buyeridentity/README.md)

* [publicApiV1StorefrontOrdersBuyerIdentityUpdate](docs/sdks/buyeridentity/README.md#publicapiv1storefrontordersbuyeridentityupdate) - Update the buyer fiscal identity of a storefront order

### [Storefront.Prices](docs/sdks/prices/README.md)

* [publicApiV1StorefrontPricesBulkResolve](docs/sdks/prices/README.md#publicapiv1storefrontpricesbulkresolve) - Resolve storefront prices in bulk
* [publicApiV1StorefrontPricesResolve](docs/sdks/prices/README.md#publicapiv1storefrontpricesresolve) - Resolve a storefront price

### [Storefront.Products](docs/sdks/storefrontproducts/README.md)

* [publicApiV1StorefrontProductsList](docs/sdks/storefrontproducts/README.md#publicapiv1storefrontproductslist) - List storefront products
* [publicApiV1StorefrontProductsSearch](docs/sdks/storefrontproducts/README.md#publicapiv1storefrontproductssearch) - Search storefront products
* [publicApiV1StorefrontProductsShow](docs/sdks/storefrontproducts/README.md#publicapiv1storefrontproductsshow) - Retrieve a storefront product

#### [Storefront.Products.Images](docs/sdks/productsimages/README.md)

* [publicApiV1StorefrontProductsImagesList](docs/sdks/productsimages/README.md#publicapiv1storefrontproductsimageslist) - List the images of a storefront product

#### [Storefront.Products.Presentations](docs/sdks/storefrontpresentations/README.md)

* [publicApiV1StorefrontProductsPresentationsList](docs/sdks/storefrontpresentations/README.md#publicapiv1storefrontproductspresentationslist) - List the presentations of a storefront product

#### [Storefront.Products.ProductOptions](docs/sdks/storefrontproductoptions/README.md)

* [publicApiV1StorefrontProductsOptionsList](docs/sdks/storefrontproductoptions/README.md#publicapiv1storefrontproductsoptionslist) - List the options of a storefront product

#### [Storefront.Products.Variants](docs/sdks/storefrontvariants/README.md)

* [publicApiV1StorefrontProductsVariantsList](docs/sdks/storefrontvariants/README.md#publicapiv1storefrontproductsvariantslist) - List the variants of a storefront product

### [Storefront.Sessions](docs/sdks/sessions/README.md)

* [publicApiV1StorefrontSessionsCreate](docs/sdks/sessions/README.md#publicapiv1storefrontsessionscreate) - Create a cart session
* [publicApiV1StorefrontSessionsRevalidate](docs/sdks/sessions/README.md#publicapiv1storefrontsessionsrevalidate) - Revalidate a cart session
* [publicApiV1StorefrontSessionsShow](docs/sdks/sessions/README.md#publicapiv1storefrontsessionsshow) - Retrieve a cart session
* [publicApiV1StorefrontSessionsUpdate](docs/sdks/sessions/README.md#publicapiv1storefrontsessionsupdate) - Update a cart session

### [StorefrontKeys](docs/sdks/storefrontkeys/README.md)

* [publicApiV1StorefrontKeysCreate](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeyscreate) - Create a publishable storefront key
* [publicApiV1StorefrontKeysList](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeyslist) - List publishable storefront keys
* [publicApiV1StorefrontKeysScopes](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeysscopes) - List assignable storefront key scopes
* [publicApiV1StorefrontKeysRevoke](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeysrevoke) - Revoke a publishable storefront key
* [publicApiV1StorefrontKeysRotateSecret](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeysrotatesecret) - Rotate a storefront key secret
* [publicApiV1StorefrontKeysShow](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeysshow) - Retrieve a publishable storefront key
* [publicApiV1StorefrontKeysUpdate](docs/sdks/storefrontkeys/README.md#publicapiv1storefrontkeysupdate) - Update a publishable storefront key

### [Stores](docs/sdks/stores/README.md)

* [publicApiV1StoresCreate](docs/sdks/stores/README.md#publicapiv1storescreate) - Connect a store
* [publicApiV1StoresIndex](docs/sdks/stores/README.md#publicapiv1storesindex) - List connected stores
* [publicApiV1StoresDisconnect](docs/sdks/stores/README.md#publicapiv1storesdisconnect) - Disconnect a store
* [publicApiV1StoresShow](docs/sdks/stores/README.md#publicapiv1storesshow) - Retrieve a connected store
* [publicApiV1StoresUpdate](docs/sdks/stores/README.md#publicapiv1storesupdate) - Update store settings

#### [Stores.ProductLinks](docs/sdks/productlinks/README.md)

* [publicApiV1StoresProductLinksList](docs/sdks/productlinks/README.md#publicapiv1storesproductlinkslist) - List the product links of a store
* [publicApiV1StoresProductLinksShow](docs/sdks/productlinks/README.md#publicapiv1storesproductlinksshow) - Retrieve a product link of a store

### [StripeAutoinvoicing.Accounts](docs/sdks/accounts/README.md)

* [publicApiV1StripeAutoinvoicingAccountsDisconnect](docs/sdks/accounts/README.md#publicapiv1stripeautoinvoicingaccountsdisconnect) - Disconnect a connected Stripe account
* [publicApiV1StripeAutoinvoicingAccountsShow](docs/sdks/accounts/README.md#publicapiv1stripeautoinvoicingaccountsshow) - Retrieve a connected Stripe account
* [publicApiV1StripeAutoinvoicingAccountsUpdate](docs/sdks/accounts/README.md#publicapiv1stripeautoinvoicingaccountsupdate) - Update a connected Stripe account
* [publicApiV1StripeAutoinvoicingAccountsList](docs/sdks/accounts/README.md#publicapiv1stripeautoinvoicingaccountslist) - List connected Stripe accounts

#### [StripeAutoinvoicing.Accounts.ChargeRules](docs/sdks/chargerules/README.md)

* [publicApiV1StripeAutoinvoicingAccountsChargeRulesCreate](docs/sdks/chargerules/README.md#publicapiv1stripeautoinvoicingaccountschargerulescreate) - Create a charge treatment rule
* [publicApiV1StripeAutoinvoicingAccountsChargeRulesList](docs/sdks/chargerules/README.md#publicapiv1stripeautoinvoicingaccountschargeruleslist) - List charge treatment rules of a connected Stripe account
* [publicApiV1StripeAutoinvoicingAccountsChargeRulesDelete](docs/sdks/chargerules/README.md#publicapiv1stripeautoinvoicingaccountschargerulesdelete) - Delete a charge treatment rule
* [publicApiV1StripeAutoinvoicingAccountsChargeRulesUpdate](docs/sdks/chargerules/README.md#publicapiv1stripeautoinvoicingaccountschargerulesupdate) - Update a charge treatment rule
* [publicApiV1StripeAutoinvoicingAccountsChargeRulesReorder](docs/sdks/chargerules/README.md#publicapiv1stripeautoinvoicingaccountschargerulesreorder) - Reorder the charge treatment rules

#### [StripeAutoinvoicing.Accounts.NonInvoicedCharges](docs/sdks/noninvoicedcharges/README.md)

* [publicApiV1StripeAutoinvoicingAccountsNonInvoicedChargesList](docs/sdks/noninvoicedcharges/README.md#publicapiv1stripeautoinvoicingaccountsnoninvoicedchargeslist) - List non-invoiced charges of a connected Stripe account

### [StripeAutoinvoicing.Authorizations](docs/sdks/authorizations/README.md)

* [publicApiV1StripeAutoinvoicingAuthorizationsCreate](docs/sdks/authorizations/README.md#publicapiv1stripeautoinvoicingauthorizationscreate) - Start a Stripe Connect authorization

### [StripeAutoinvoicing.Config](docs/sdks/config/README.md)

* [publicApiV1StripeAutoinvoicingConfigShow](docs/sdks/config/README.md#publicapiv1stripeautoinvoicingconfigshow) - Retrieve Stripe autoinvoicing config
* [publicApiV1StripeAutoinvoicingConfigUpdate](docs/sdks/config/README.md#publicapiv1stripeautoinvoicingconfigupdate) - Update Stripe autoinvoicing config

### [StripeAutoinvoicing.Correctives](docs/sdks/correctives/README.md)

* [publicApiV1StripeAutoinvoicingCorrectivesList](docs/sdks/correctives/README.md#publicapiv1stripeautoinvoicingcorrectiveslist) - List Stripe autoinvoiced correctives

### [StripeAutoinvoicing.Payments](docs/sdks/payments/README.md)

* [publicApiV1StripeAutoinvoicingPaymentsList](docs/sdks/payments/README.md#publicapiv1stripeautoinvoicingpaymentslist) - List Stripe autoinvoiced charges

### [TaskLabels](docs/sdks/tasklabels/README.md)

* [publicApiV1TaskLabelsCreate](docs/sdks/tasklabels/README.md#publicapiv1tasklabelscreate) - Create a task label
* [publicApiV1TaskLabelsList](docs/sdks/tasklabels/README.md#publicapiv1tasklabelslist) - List task labels
* [publicApiV1TaskLabelsDelete](docs/sdks/tasklabels/README.md#publicapiv1tasklabelsdelete) - Delete a task label
* [publicApiV1TaskLabelsShow](docs/sdks/tasklabels/README.md#publicapiv1tasklabelsshow) - Retrieve a task label
* [publicApiV1TaskLabelsUpdate](docs/sdks/tasklabels/README.md#publicapiv1tasklabelsupdate) - Update a task label

### [Tasks](docs/sdks/tasks/README.md)

* [publicApiV1TasksAssign](docs/sdks/tasks/README.md#publicapiv1tasksassign) - Assign a task
* [publicApiV1TasksBulkStatus](docs/sdks/tasks/README.md#publicapiv1tasksbulkstatus) - Bulk change task status
* [publicApiV1TasksBulkDelete](docs/sdks/tasks/README.md#publicapiv1tasksbulkdelete) - Bulk delete tasks
* [publicApiV1TasksBulkUpdate](docs/sdks/tasks/README.md#publicapiv1tasksbulkupdate) - Bulk update tasks
* [publicApiV1TasksStatus](docs/sdks/tasks/README.md#publicapiv1tasksstatus) - Change task status
* [publicApiV1TasksCreate](docs/sdks/tasks/README.md#publicapiv1taskscreate) - Create a task
* [publicApiV1TasksSearch](docs/sdks/tasks/README.md#publicapiv1taskssearch) - Search tasks
* [publicApiV1TasksDelete](docs/sdks/tasks/README.md#publicapiv1tasksdelete) - Delete a task
* [publicApiV1TasksShow](docs/sdks/tasks/README.md#publicapiv1tasksshow) - Retrieve a task
* [publicApiV1TasksUpdate](docs/sdks/tasks/README.md#publicapiv1tasksupdate) - Update a task
* [publicApiV1TasksDuplicate](docs/sdks/tasks/README.md#publicapiv1tasksduplicate) - Duplicate a task
* [publicApiV1TasksFindByKey](docs/sdks/tasks/README.md#publicapiv1tasksfindbykey) - Find a task by key
* [publicApiV1TasksLinked](docs/sdks/tasks/README.md#publicapiv1taskslinked) - List tasks linked to an entity
* [publicApiV1TasksReposition](docs/sdks/tasks/README.md#publicapiv1tasksreposition) - Reposition a task
* [publicApiV1TasksMove](docs/sdks/tasks/README.md#publicapiv1tasksmove) - Move a task to another project
* [publicApiV1TasksUnassign](docs/sdks/tasks/README.md#publicapiv1tasksunassign) - Unassign a task

#### [Tasks.Activities](docs/sdks/activities/README.md)

* [publicApiV1TasksActivitiesList](docs/sdks/activities/README.md#publicapiv1tasksactivitieslist) - List task activity

#### [Tasks.Attachments](docs/sdks/attachments/README.md)

* [publicApiV1TasksAttachmentsDelete](docs/sdks/attachments/README.md#publicapiv1tasksattachmentsdelete) - Delete a task attachment
* [publicApiV1TasksAttachmentsShow](docs/sdks/attachments/README.md#publicapiv1tasksattachmentsshow) - Retrieve a task attachment
* [publicApiV1TasksAttachmentsDownload](docs/sdks/attachments/README.md#publicapiv1tasksattachmentsdownload) - Download a task attachment
* [publicApiV1TasksAttachmentsList](docs/sdks/attachments/README.md#publicapiv1tasksattachmentslist) - List task attachments
* [publicApiV1TasksAttachmentsCreate](docs/sdks/attachments/README.md#publicapiv1tasksattachmentscreate) - Upload a task attachment

#### [Tasks.Comments](docs/sdks/comments/README.md)

* [publicApiV1TasksCommentsCreate](docs/sdks/comments/README.md#publicapiv1taskscommentscreate) - Create a task comment
* [publicApiV1TasksCommentsList](docs/sdks/comments/README.md#publicapiv1taskscommentslist) - List task comments
* [publicApiV1TasksCommentsDelete](docs/sdks/comments/README.md#publicapiv1taskscommentsdelete) - Delete a task comment
* [publicApiV1TasksCommentsUpdate](docs/sdks/comments/README.md#publicapiv1taskscommentsupdate) - Update a task comment

#### [Tasks.CustomFields](docs/sdks/taskscustomfields/README.md)

* [publicApiV1TasksCustomFieldsSet](docs/sdks/taskscustomfields/README.md#publicapiv1taskscustomfieldsset) - Set a task custom field value

#### [Tasks.EntityLinks](docs/sdks/entitylinks/README.md)

* [publicApiV1TasksEntityLinksCreate](docs/sdks/entitylinks/README.md#publicapiv1tasksentitylinkscreate) - Link a task to an entity
* [publicApiV1TasksEntityLinksList](docs/sdks/entitylinks/README.md#publicapiv1tasksentitylinkslist) - List task entity links
* [publicApiV1TasksEntityLinksDelete](docs/sdks/entitylinks/README.md#publicapiv1tasksentitylinksdelete) - Unlink a task from an entity

#### [Tasks.ExternalLinks](docs/sdks/externallinks/README.md)

* [publicApiV1TasksExternalLinksCreate](docs/sdks/externallinks/README.md#publicapiv1tasksexternallinkscreate) - Create a task external link
* [publicApiV1TasksExternalLinksList](docs/sdks/externallinks/README.md#publicapiv1tasksexternallinkslist) - List task external links
* [publicApiV1TasksExternalLinksDelete](docs/sdks/externallinks/README.md#publicapiv1tasksexternallinksdelete) - Delete a task external link

#### [Tasks.Labels](docs/sdks/labels/README.md)

* [publicApiV1TasksLabelsAssign](docs/sdks/labels/README.md#publicapiv1taskslabelsassign) - Assign a label to a task
* [publicApiV1TasksLabelsUnassign](docs/sdks/labels/README.md#publicapiv1taskslabelsunassign) - Remove a label from a task

#### [Tasks.Relations](docs/sdks/relations/README.md)

* [publicApiV1TasksRelationsCreate](docs/sdks/relations/README.md#publicapiv1tasksrelationscreate) - Create a task relation
* [publicApiV1TasksRelationsList](docs/sdks/relations/README.md#publicapiv1tasksrelationslist) - List task relations
* [publicApiV1TasksRelationsDelete](docs/sdks/relations/README.md#publicapiv1tasksrelationsdelete) - Delete a task relation

#### [Tasks.TimeEntries](docs/sdks/taskstimeentries/README.md)

* [publicApiV1TasksTimeEntriesDelete](docs/sdks/taskstimeentries/README.md#publicapiv1taskstimeentriesdelete) - Delete a task time entry
* [publicApiV1TasksTimeEntriesShow](docs/sdks/taskstimeentries/README.md#publicapiv1taskstimeentriesshow) - Retrieve a task time entry
* [publicApiV1TasksTimeEntriesUpdate](docs/sdks/taskstimeentries/README.md#publicapiv1taskstimeentriesupdate) - Update a task time entry
* [publicApiV1TasksTimeEntriesList](docs/sdks/taskstimeentries/README.md#publicapiv1taskstimeentrieslist) - List task time entries
* [publicApiV1TasksTimeEntriesCreate](docs/sdks/taskstimeentries/README.md#publicapiv1taskstimeentriescreate) - Create a task time entry

#### [Tasks.Timer](docs/sdks/timer/README.md)

* [publicApiV1TasksTimerStart](docs/sdks/timer/README.md#publicapiv1taskstimerstart) - Start a task timer

#### [Tasks.UploadLinks](docs/sdks/uploadlinks/README.md)

* [publicApiV1TasksUploadLinksCreate](docs/sdks/uploadlinks/README.md#publicapiv1tasksuploadlinkscreate) - Create a task upload link

### [TaskTimers](docs/sdks/tasktimers/README.md)

* [publicApiV1TaskTimersCurrent](docs/sdks/tasktimers/README.md#publicapiv1tasktimerscurrent) - Retrieve the running task timer
* [publicApiV1TaskTimersStop](docs/sdks/tasktimers/README.md#publicapiv1tasktimersstop) - Stop the running task timer

### [TaxCatalog](docs/sdks/taxcatalog/README.md)

* [publicApiV1TaxCatalogShow](docs/sdks/taxcatalog/README.md#publicapiv1taxcatalogshow) - Retrieve the tax catalog

### [Taxes](docs/sdks/taxes/README.md)

* [publicApiV1TaxesCalculate](docs/sdks/taxes/README.md#publicapiv1taxescalculate) - Calculate a tax over a base amount
* [publicApiV1TaxesCalculateTotals](docs/sdks/taxes/README.md#publicapiv1taxescalculatetotals) - Calculate totals for a set of lines
* [publicApiV1TaxesIsInUse](docs/sdks/taxes/README.md#publicapiv1taxesisinuse) - Check whether a tax is in use
* [publicApiV1TaxesCreate](docs/sdks/taxes/README.md#publicapiv1taxescreate) - Create a tax
* [publicApiV1TaxesList](docs/sdks/taxes/README.md#publicapiv1taxeslist) - List all taxes
* [publicApiV1TaxesDelete](docs/sdks/taxes/README.md#publicapiv1taxesdelete) - Delete a tax
* [publicApiV1TaxesShow](docs/sdks/taxes/README.md#publicapiv1taxesshow) - Retrieve a tax
* [publicApiV1TaxesUpdate](docs/sdks/taxes/README.md#publicapiv1taxesupdate) - Update a tax
* [publicApiV1TaxesActive](docs/sdks/taxes/README.md#publicapiv1taxesactive) - List active taxes
* [publicApiV1TaxesDefaults](docs/sdks/taxes/README.md#publicapiv1taxesdefaults) - Get default taxes for a document type
* [publicApiV1TaxesStats](docs/sdks/taxes/README.md#publicapiv1taxesstats) - Get tax stats
* [publicApiV1TaxesByType](docs/sdks/taxes/README.md#publicapiv1taxesbytype) - List taxes filtered by type
* [publicApiV1TaxesForPurchases](docs/sdks/taxes/README.md#publicapiv1taxesforpurchases) - List taxes applicable to purchases
* [publicApiV1TaxesForSales](docs/sdks/taxes/README.md#publicapiv1taxesforsales) - List taxes applicable to sales
* [publicApiV1TaxesSetDefault](docs/sdks/taxes/README.md#publicapiv1taxessetdefault) - Mark a tax as the default for its type
* [publicApiV1TaxesSetDefaultForDocument](docs/sdks/taxes/README.md#publicapiv1taxessetdefaultfordocument) - Set tax default for a document type
* [publicApiV1TaxesToggle](docs/sdks/taxes/README.md#publicapiv1taxestoggle) - Toggle tax active state

### [TaxReportPayments](docs/sdks/taxreportpayments/README.md)

* [publicApiV1TaxReportPaymentsList](docs/sdks/taxreportpayments/README.md#publicapiv1taxreportpaymentslist) - List tax report payments
* [publicApiV1TaxReportPaymentsShow](docs/sdks/taxreportpayments/README.md#publicapiv1taxreportpaymentsshow) - Retrieve a tax report payment

### [TaxReports](docs/sdks/taxreports/README.md)

* [publicApiV1TaxReportsDownload](docs/sdks/taxreports/README.md#publicapiv1taxreportsdownload) - Download tax report file
* [publicApiV1TaxReportsFindByPeriod](docs/sdks/taxreports/README.md#publicapiv1taxreportsfindbyperiod) - Find a tax report by period
* [publicApiV1TaxReportsGenerate130](docs/sdks/taxreports/README.md#publicapiv1taxreportsgenerate130) - Generate Modelo 130
* [publicApiV1TaxReportsGenerate303](docs/sdks/taxreports/README.md#publicapiv1taxreportsgenerate303) - Generate Modelo 303
* [publicApiV1TaxReportsGenerate347](docs/sdks/taxreports/README.md#publicapiv1taxreportsgenerate347) - Generate Modelo 347
* [publicApiV1TaxReportsActivities](docs/sdks/taxreports/README.md#publicapiv1taxreportsactivities) - List tax report activities
* [publicApiV1TaxReportsStats](docs/sdks/taxreports/README.md#publicapiv1taxreportsstats) - Retrieve tax report stats
* [publicApiV1TaxReportsFilings](docs/sdks/taxreports/README.md#publicapiv1taxreportsfilings) - List the filing marks of the Modelo 130
* [publicApiV1TaxReportsHistory](docs/sdks/taxreports/README.md#publicapiv1taxreportshistory) - List tax report history
* [publicApiV1TaxReportsMarkFiled](docs/sdks/taxreports/README.md#publicapiv1taxreportsmarkfiled) - Mark a Modelo 130 quarter as filed
* [publicApiV1TaxReportsPreview](docs/sdks/taxreports/README.md#publicapiv1taxreportspreview) - Preview a tax report
* [publicApiV1TaxReportsReopenFiled](docs/sdks/taxreports/README.md#publicapiv1taxreportsreopenfiled) - Reopen a filed Modelo 130 quarter

### [TimeBalances](docs/sdks/timebalances/README.md)

* [publicApiV1TimeBalancesEmployee](docs/sdks/timebalances/README.md#publicapiv1timebalancesemployee) - Retrieve an employee’s time balance for a period
* [publicApiV1TimeBalancesMonthlySheet](docs/sdks/timebalances/README.md#publicapiv1timebalancesmonthlysheet) - Retrieve an employee’s monthly time sheet
* [publicApiV1TimeBalancesTeamSummary](docs/sdks/timebalances/README.md#publicapiv1timebalancesteamsummary) - Retrieve the team time balance summary

### [TimeCorrections](docs/sdks/timecorrections/README.md)

* [publicApiV1TimeCorrectionsApprove](docs/sdks/timecorrections/README.md#publicapiv1timecorrectionsapprove) - Approve a time entry correction
* [publicApiV1TimeCorrectionsList](docs/sdks/timecorrections/README.md#publicapiv1timecorrectionslist) - List all time entry corrections
* [publicApiV1TimeCorrectionsCreate](docs/sdks/timecorrections/README.md#publicapiv1timecorrectionscreate) - Request a time entry correction
* [publicApiV1TimeCorrectionsReject](docs/sdks/timecorrections/README.md#publicapiv1timecorrectionsreject) - Reject a time entry correction
* [publicApiV1TimeCorrectionsShow](docs/sdks/timecorrections/README.md#publicapiv1timecorrectionsshow) - Retrieve a time entry correction

### [TimeEntries](docs/sdks/timeentries/README.md)

* [publicApiV1TimeEntriesClockIn](docs/sdks/timeentries/README.md#publicapiv1timeentriesclockin) - Clock in an employee
* [publicApiV1TimeEntriesClockOut](docs/sdks/timeentries/README.md#publicapiv1timeentriesclockout) - Clock out an employee
* [publicApiV1TimeEntriesCurrent](docs/sdks/timeentries/README.md#publicapiv1timeentriescurrent) - Retrieve an employee’s current workday state
* [publicApiV1TimeEntriesList](docs/sdks/timeentries/README.md#publicapiv1timeentrieslist) - List all time entries
* [publicApiV1TimeEntriesPause](docs/sdks/timeentries/README.md#publicapiv1timeentriespause) - Start a pause
* [publicApiV1TimeEntriesManual](docs/sdks/timeentries/README.md#publicapiv1timeentriesmanual) - Record a manual retroactive entry
* [publicApiV1TimeEntriesResume](docs/sdks/timeentries/README.md#publicapiv1timeentriesresume) - Resume from a pause
* [publicApiV1TimeEntriesShow](docs/sdks/timeentries/README.md#publicapiv1timeentriesshow) - Retrieve a time entry

#### [TimeEntries.Chain](docs/sdks/timeentrieschain/README.md)

* [publicApiV1TimeEntriesChainValidate](docs/sdks/timeentrieschain/README.md#publicapiv1timeentrieschainvalidate) - Validate the time record hash chain

### [TimeTrackingSettings](docs/sdks/timetrackingsettings/README.md)

* [publicApiV1TimeTrackingSettingsShow](docs/sdks/timetrackingsettings/README.md#publicapiv1timetrackingsettingsshow) - Retrieve the time tracking settings
* [publicApiV1TimeTrackingSettingsUpdate](docs/sdks/timetrackingsettings/README.md#publicapiv1timetrackingsettingsupdate) - Update the time tracking settings

### [TransportDocuments](docs/sdks/transportdocuments/README.md)

* [publicApiV1TransportDocumentsCancel](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentscancel) - Cancel a transport document
* [publicApiV1TransportDocumentsClose](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsclose) - Close a transport document
* [publicApiV1TransportDocumentsCreate](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentscreate) - Create a transport document
* [publicApiV1TransportDocumentsIndex](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsindex) - List all transport documents
* [publicApiV1TransportDocumentsDelete](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsdelete) - Delete a draft transport document
* [publicApiV1TransportDocumentsShow](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsshow) - Retrieve a transport document
* [publicApiV1TransportDocumentsUpdate](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsupdate) - Update a draft transport document
* [publicApiV1TransportDocumentsIssuanceProof](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsissuanceproof) - Download transport document issuance proof
* [publicApiV1TransportDocumentsPdf](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentspdf) - Download transport document PDF
* [publicApiV1TransportDocumentsEvidence](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsevidence) - List transport document issuance evidence
* [publicApiV1TransportDocumentsQr](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsqr) - Download transport document QR code
* [publicApiV1TransportDocumentsStatuses](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsstatuses) - List transport document statuses
* [publicApiV1TransportDocumentsIssue](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsissue) - Issue a transport document
* [publicApiV1TransportDocumentsModify](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsmodify) - Modify an issued transport document
* [publicApiV1TransportDocumentsReopen](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentsreopen) - Reopen a transport document
* [publicApiV1TransportDocumentsSend](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentssend) - Send a transport document by email
* [publicApiV1TransportDocumentsSupersede](docs/sdks/transportdocuments/README.md#publicapiv1transportdocumentssupersede) - Mark a transport document as superseded

### [TreasuryAlertRules](docs/sdks/treasuryalertrules/README.md)

* [publicApiV1TreasuryAlertRulesCreate](docs/sdks/treasuryalertrules/README.md#publicapiv1treasuryalertrulescreate) - Create a treasury alert rule
* [publicApiV1TreasuryAlertRulesList](docs/sdks/treasuryalertrules/README.md#publicapiv1treasuryalertruleslist) - List treasury alert rules
* [publicApiV1TreasuryAlertRulesDelete](docs/sdks/treasuryalertrules/README.md#publicapiv1treasuryalertrulesdelete) - Delete a treasury alert rule
* [publicApiV1TreasuryAlertRulesShow](docs/sdks/treasuryalertrules/README.md#publicapiv1treasuryalertrulesshow) - Retrieve a treasury alert rule
* [publicApiV1TreasuryAlertRulesUpdate](docs/sdks/treasuryalertrules/README.md#publicapiv1treasuryalertrulesupdate) - Update a treasury alert rule

### [TreasuryBudgets](docs/sdks/treasurybudgets/README.md)

* [publicApiV1TreasuryBudgetsCreate](docs/sdks/treasurybudgets/README.md#publicapiv1treasurybudgetscreate) - Create a treasury budget
* [publicApiV1TreasuryBudgetsList](docs/sdks/treasurybudgets/README.md#publicapiv1treasurybudgetslist) - List treasury budgets
* [publicApiV1TreasuryBudgetsDelete](docs/sdks/treasurybudgets/README.md#publicapiv1treasurybudgetsdelete) - Delete a treasury budget
* [publicApiV1TreasuryBudgetsShow](docs/sdks/treasurybudgets/README.md#publicapiv1treasurybudgetsshow) - Retrieve a treasury budget
* [publicApiV1TreasuryBudgetsUpdate](docs/sdks/treasurybudgets/README.md#publicapiv1treasurybudgetsupdate) - Update a treasury budget

### [TreasuryDetectedRecurrences](docs/sdks/treasurydetectedrecurrences/README.md)

* [publicApiV1TreasuryDetectedRecurrencesDismiss](docs/sdks/treasurydetectedrecurrences/README.md#publicapiv1treasurydetectedrecurrencesdismiss) - Dismiss a detected recurring outflow
* [publicApiV1TreasuryDetectedRecurrencesList](docs/sdks/treasurydetectedrecurrences/README.md#publicapiv1treasurydetectedrecurrenceslist) - List detected recurring outflows
* [publicApiV1TreasuryDetectedRecurrencesRestore](docs/sdks/treasurydetectedrecurrences/README.md#publicapiv1treasurydetectedrecurrencesrestore) - Restore a dismissed recurring outflow

### [TreasuryForecast](docs/sdks/treasuryforecast/README.md)

* [publicApiV1TreasuryForecastShow](docs/sdks/treasuryforecast/README.md#publicapiv1treasuryforecastshow) - Retrieve the treasury forecast

### [TreasuryOverview](docs/sdks/treasuryoverview/README.md)

* [publicApiV1TreasuryOverviewShow](docs/sdks/treasuryoverview/README.md#publicapiv1treasuryoverviewshow) - Retrieve the treasury overview

### [TreasuryReports](docs/sdks/treasuryreports/README.md)

* [publicApiV1TreasuryReportsBudgetVsActual](docs/sdks/treasuryreports/README.md#publicapiv1treasuryreportsbudgetvsactual) - Compare the budgets with the real spend
* [publicApiV1TreasuryReportsPosition](docs/sdks/treasuryreports/README.md#publicapiv1treasuryreportsposition) - Retrieve the treasury position
* [publicApiV1TreasuryReportsRealVsForecast](docs/sdks/treasuryreports/README.md#publicapiv1treasuryreportsrealvsforecast) - Compare the real cash flow with the forecast
* [publicApiV1TreasuryReportsUnreconciledAging](docs/sdks/treasuryreports/README.md#publicapiv1treasuryreportsunreconciledaging) - Retrieve the aging of the unreconciled movements

### [TreasuryScenarios](docs/sdks/treasuryscenarios/README.md)

* [publicApiV1TreasuryScenariosCreate](docs/sdks/treasuryscenarios/README.md#publicapiv1treasuryscenarioscreate) - Create a treasury forecast scenario
* [publicApiV1TreasuryScenariosList](docs/sdks/treasuryscenarios/README.md#publicapiv1treasuryscenarioslist) - List treasury forecast scenarios
* [publicApiV1TreasuryScenariosDelete](docs/sdks/treasuryscenarios/README.md#publicapiv1treasuryscenariosdelete) - Delete a treasury forecast scenario
* [publicApiV1TreasuryScenariosShow](docs/sdks/treasuryscenarios/README.md#publicapiv1treasuryscenariosshow) - Retrieve a treasury forecast scenario
* [publicApiV1TreasuryScenariosUpdate](docs/sdks/treasuryscenarios/README.md#publicapiv1treasuryscenariosupdate) - Update a treasury forecast scenario

### [TreasuryScheduledItems](docs/sdks/treasuryscheduleditems/README.md)

* [publicApiV1TreasuryScheduledItemsCreate](docs/sdks/treasuryscheduleditems/README.md#publicapiv1treasuryscheduleditemscreate) - Create a scheduled treasury item
* [publicApiV1TreasuryScheduledItemsList](docs/sdks/treasuryscheduleditems/README.md#publicapiv1treasuryscheduleditemslist) - List scheduled treasury items
* [publicApiV1TreasuryScheduledItemsDelete](docs/sdks/treasuryscheduleditems/README.md#publicapiv1treasuryscheduleditemsdelete) - Delete a scheduled treasury item
* [publicApiV1TreasuryScheduledItemsShow](docs/sdks/treasuryscheduleditems/README.md#publicapiv1treasuryscheduleditemsshow) - Retrieve a scheduled treasury item
* [publicApiV1TreasuryScheduledItemsUpdate](docs/sdks/treasuryscheduleditems/README.md#publicapiv1treasuryscheduleditemsupdate) - Update a scheduled treasury item

### [Users](docs/sdks/users/README.md)

* [publicApiV1UsersMe](docs/sdks/users/README.md#publicapiv1usersme) - Retrieve the current user
* [publicApiV1UsersList](docs/sdks/users/README.md#publicapiv1userslist) - List users

### [VatRegisters](docs/sdks/vatregisters/README.md)

* [publicApiV1VatRegistersExport](docs/sdks/vatregisters/README.md#publicapiv1vatregistersexport) - Export the VAT registers
* [publicApiV1VatRegistersSummary](docs/sdks/vatregisters/README.md#publicapiv1vatregisterssummary) - Retrieve a VAT register summary

### [Verifactu](docs/sdks/verifactu/README.md)

* [publicApiV1VerifactuConfig](docs/sdks/verifactu/README.md#publicapiv1verifactuconfig) - Retrieve VeriFactu config
* [publicApiV1VerifactuStats](docs/sdks/verifactu/README.md#publicapiv1verifactustats) - Get VeriFactu stats

#### [Verifactu.AeatAccess](docs/sdks/aeataccess/README.md)

* [publicApiV1VerifactuAeatAccessList](docs/sdks/aeataccess/README.md#publicapiv1verifactuaeataccesslist) - List AEAT access records
* [publicApiV1VerifactuAeatAccessShow](docs/sdks/aeataccess/README.md#publicapiv1verifactuaeataccessshow) - Retrieve an AEAT access record

#### [Verifactu.Certificates](docs/sdks/certificates/README.md)

* [publicApiV1VerifactuCertificatesActivate](docs/sdks/certificates/README.md#publicapiv1verifactucertificatesactivate) - Activate a company certificate
* [publicApiV1VerifactuCertificatesActive](docs/sdks/certificates/README.md#publicapiv1verifactucertificatesactive) - Retrieve the active certificate
* [publicApiV1VerifactuCertificatesList](docs/sdks/certificates/README.md#publicapiv1verifactucertificateslist) - List company certificates
* [publicApiV1VerifactuCertificatesUpload](docs/sdks/certificates/README.md#publicapiv1verifactucertificatesupload) - Upload a company certificate
* [publicApiV1VerifactuCertificatesRevoke](docs/sdks/certificates/README.md#publicapiv1verifactucertificatesrevoke) - Revoke a company certificate

#### [Verifactu.Chain](docs/sdks/verifactuchain/README.md)

* [publicApiV1VerifactuChainValidate](docs/sdks/verifactuchain/README.md#publicapiv1verifactuchainvalidate) - Validate the VeriFactu hash chain

#### [Verifactu.Declaracion](docs/sdks/declaracion/README.md)

* [publicApiV1VerifactuDeclaracionHistory](docs/sdks/declaracion/README.md#publicapiv1verifactudeclaracionhistory) - List declaración responsable history
* [publicApiV1VerifactuDeclaracionCurrent](docs/sdks/declaracion/README.md#publicapiv1verifactudeclaracioncurrent) - Retrieve the current declaración responsable

#### [Verifactu.Events](docs/sdks/verifactuevents/README.md)

* [publicApiV1VerifactuEventsXml](docs/sdks/verifactuevents/README.md#publicapiv1verifactueventsxml) - Download the XML of a VeriFactu event
* [publicApiV1VerifactuEventsSummary](docs/sdks/verifactuevents/README.md#publicapiv1verifactueventssummary) - Get VeriFactu event summary
* [publicApiV1VerifactuEventsList](docs/sdks/verifactuevents/README.md#publicapiv1verifactueventslist) - List VeriFactu events
* [publicApiV1VerifactuEventsRetry](docs/sdks/verifactuevents/README.md#publicapiv1verifactueventsretry) - Retry a VeriFactu event
* [publicApiV1VerifactuEventsShow](docs/sdks/verifactuevents/README.md#publicapiv1verifactueventsshow) - Retrieve a VeriFactu event

#### [Verifactu.Records](docs/sdks/records/README.md)

* [publicApiV1VerifactuRecordsXml](docs/sdks/records/README.md#publicapiv1verifacturecordsxml) - Download the XML of a VeriFactu record
* [publicApiV1VerifactuRecordsXmlArchive](docs/sdks/records/README.md#publicapiv1verifacturecordsxmlarchive) - Download the signed XML archive of a period
* [publicApiV1VerifactuRecordsFindByCsv](docs/sdks/records/README.md#publicapiv1verifacturecordsfindbycsv) - Find a VeriFactu record by AEAT CSV
* [publicApiV1VerifactuRecordsFindByHuella](docs/sdks/records/README.md#publicapiv1verifacturecordsfindbyhuella) - Find a VeriFactu record by hash
* [publicApiV1VerifactuRecordsFindByInvoiceNumber](docs/sdks/records/README.md#publicapiv1verifacturecordsfindbyinvoicenumber) - Find a VeriFactu record by invoice number
* [publicApiV1VerifactuRecordsActivities](docs/sdks/records/README.md#publicapiv1verifacturecordsactivities) - List VeriFactu record activity timeline
* [publicApiV1VerifactuRecordsList](docs/sdks/records/README.md#publicapiv1verifacturecordslist) - List VeriFactu records
* [publicApiV1VerifactuRecordsRetryBlocked](docs/sdks/records/README.md#publicapiv1verifacturecordsretryblocked) - Retry every blocked VeriFactu record
* [publicApiV1VerifactuRecordsRetry](docs/sdks/records/README.md#publicapiv1verifacturecordsretry) - Retry VeriFactu transmission
* [publicApiV1VerifactuRecordsShow](docs/sdks/records/README.md#publicapiv1verifacturecordsshow) - Retrieve a VeriFactu record
* [publicApiV1VerifactuRecordsSubsanar](docs/sdks/records/README.md#publicapiv1verifacturecordssubsanar) - Subsanar a VeriFactu record

#### [Verifactu.Representation](docs/sdks/representation/README.md)

* [publicApiV1VerifactuRepresentationShow](docs/sdks/representation/README.md#publicapiv1verifacturepresentationshow) - Retrieve the active representation
* [publicApiV1VerifactuRepresentationRegister](docs/sdks/representation/README.md#publicapiv1verifacturepresentationregister) - Register a representation
* [publicApiV1VerifactuRepresentationRevoke](docs/sdks/representation/README.md#publicapiv1verifacturepresentationrevoke) - Revoke the active representation

#### [Verifactu.RequirementRemissions](docs/sdks/requirementremissions/README.md)

* [publicApiV1VerifactuRequirementRemissionsCreate](docs/sdks/requirementremissions/README.md#publicapiv1verifacturequirementremissionscreate) - Create a requirement remission
* [publicApiV1VerifactuRequirementRemissionsList](docs/sdks/requirementremissions/README.md#publicapiv1verifacturequirementremissionslist) - List requirement remissions
* [publicApiV1VerifactuRequirementRemissionsLines](docs/sdks/requirementremissions/README.md#publicapiv1verifacturequirementremissionslines) - List the records of a requirement remission
* [publicApiV1VerifactuRequirementRemissionsPreview](docs/sdks/requirementremissions/README.md#publicapiv1verifacturequirementremissionspreview) - Preview a requirement remission
* [publicApiV1VerifactuRequirementRemissionsShow](docs/sdks/requirementremissions/README.md#publicapiv1verifacturequirementremissionsshow) - Retrieve a requirement remission

#### [Verifactu.Settings](docs/sdks/settings/README.md)

* [publicApiV1VerifactuSettingsUpdate](docs/sdks/settings/README.md#publicapiv1verifactusettingsupdate) - Update VeriFactu settings

### [Warehouses](docs/sdks/warehouses/README.md)

* [publicApiV1WarehousesDelete](docs/sdks/warehouses/README.md#publicapiv1warehousesdelete) - Archive a warehouse
* [publicApiV1WarehousesShow](docs/sdks/warehouses/README.md#publicapiv1warehousesshow) - Retrieve a warehouse
* [publicApiV1WarehousesUpdate](docs/sdks/warehouses/README.md#publicapiv1warehousesupdate) - Update a warehouse
* [publicApiV1WarehousesCreate](docs/sdks/warehouses/README.md#publicapiv1warehousescreate) - Create a warehouse
* [publicApiV1WarehousesList](docs/sdks/warehouses/README.md#publicapiv1warehouseslist) - List all warehouses
* [publicApiV1WarehousesImportTemplate](docs/sdks/warehouses/README.md#publicapiv1warehousesimporttemplate) - Download the warehouse import template
* [publicApiV1WarehousesFindByCode](docs/sdks/warehouses/README.md#publicapiv1warehousesfindbycode) - Find a warehouse by code
* [publicApiV1WarehousesDefault](docs/sdks/warehouses/README.md#publicapiv1warehousesdefault) - Retrieve the default warehouse
* [publicApiV1WarehousesImport](docs/sdks/warehouses/README.md#publicapiv1warehousesimport) - Import warehouses
* [publicApiV1WarehousesStatuses](docs/sdks/warehouses/README.md#publicapiv1warehousesstatuses) - List warehouse statuses
* [publicApiV1WarehousesMarkAsDefault](docs/sdks/warehouses/README.md#publicapiv1warehousesmarkasdefault) - Mark a warehouse as default
* [publicApiV1WarehousesPreviewImport](docs/sdks/warehouses/README.md#publicapiv1warehousespreviewimport) - Preview an import of warehouses

#### [Warehouses.Imports](docs/sdks/warehousesimports/README.md)

* [publicApiV1WarehousesImportsErrors](docs/sdks/warehousesimports/README.md#publicapiv1warehousesimportserrors) - Download warehouse import errors
* [publicApiV1WarehousesImportsShow](docs/sdks/warehousesimports/README.md#publicapiv1warehousesimportsshow) - Retrieve a warehouse import

#### [Warehouses.Locations](docs/sdks/locations/README.md)

* [publicApiV1WarehousesLocationsDelete](docs/sdks/locations/README.md#publicapiv1warehouseslocationsdelete) - Archive a location of a warehouse
* [publicApiV1WarehousesLocationsShow](docs/sdks/locations/README.md#publicapiv1warehouseslocationsshow) - Retrieve a location of a warehouse
* [publicApiV1WarehousesLocationsUpdate](docs/sdks/locations/README.md#publicapiv1warehouseslocationsupdate) - Update a location of a warehouse
* [publicApiV1WarehousesLocationsCreate](docs/sdks/locations/README.md#publicapiv1warehouseslocationscreate) - Create a location in a warehouse
* [publicApiV1WarehousesLocationsList](docs/sdks/locations/README.md#publicapiv1warehouseslocationslist) - List the locations of a warehouse

### [WarehouseStock](docs/sdks/warehousestock/README.md)

* [publicApiV1WarehouseStockImportTemplate](docs/sdks/warehousestock/README.md#publicapiv1warehousestockimporttemplate) - Download the warehouse stock import template
* [publicApiV1WarehouseStockImport](docs/sdks/warehousestock/README.md#publicapiv1warehousestockimport) - Import initial stock per warehouse
* [publicApiV1WarehouseStockPreviewImport](docs/sdks/warehousestock/README.md#publicapiv1warehousestockpreviewimport) - Preview an import of initial stock per warehouse

#### [WarehouseStock.Imports](docs/sdks/warehousestockimports/README.md)

* [publicApiV1WarehouseStockImportsErrors](docs/sdks/warehousestockimports/README.md#publicapiv1warehousestockimportserrors) - Download warehouse stock import errors
* [publicApiV1WarehouseStockImportsShow](docs/sdks/warehousestockimports/README.md#publicapiv1warehousestockimportsshow) - Retrieve a warehouse stock import

### [WebhookEndpoints](docs/sdks/webhookendpoints/README.md)

* [publicApiV1WebhookEndpointsCreate](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointscreate) - Create a webhook endpoint
* [publicApiV1WebhookEndpointsList](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointslist) - List all webhook endpoints
* [publicApiV1WebhookEndpointsDelete](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointsdelete) - Delete a webhook endpoint
* [publicApiV1WebhookEndpointsShow](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointsshow) - Retrieve a webhook endpoint
* [publicApiV1WebhookEndpointsUpdate](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointsupdate) - Update a webhook endpoint
* [publicApiV1WebhookEndpointsPing](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointsping) - Ping webhook endpoint
* [publicApiV1WebhookEndpointsRotateSecret](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointsrotatesecret) - Rotate webhook secret
* [publicApiV1WebhookEndpointsTestEvent](docs/sdks/webhookendpoints/README.md#publicapiv1webhookendpointstestevent) - Send a test event

#### [WebhookEndpoints.Deliveries](docs/sdks/webhookendpointsdeliveries/README.md)

* [publicApiV1WebhookEndpointsDeliveriesList](docs/sdks/webhookendpointsdeliveries/README.md#publicapiv1webhookendpointsdeliverieslist) - List webhook deliveries
* [publicApiV1WebhookEndpointsDeliveriesReplay](docs/sdks/webhookendpointsdeliveries/README.md#publicapiv1webhookendpointsdeliveriesreplay) - Replay webhook delivery
* [publicApiV1WebhookEndpointsDeliveriesShow](docs/sdks/webhookendpointsdeliveries/README.md#publicapiv1webhookendpointsdeliveriesshow) - Retrieve webhook delivery

### [Woocommerce.Stores](docs/sdks/woocommercestores/README.md)

* [publicApiV1WoocommerceStoresConnectionTest](docs/sdks/woocommercestores/README.md#publicapiv1woocommercestoresconnectiontest) - Test a WooCommerce store connection

### [WorkSchedules](docs/sdks/workschedules/README.md)

* [publicApiV1WorkSchedulesArchive](docs/sdks/workschedules/README.md#publicapiv1workschedulesarchive) - Archive a work schedule
* [publicApiV1WorkSchedulesAssign](docs/sdks/workschedules/README.md#publicapiv1workschedulesassign) - Assign a schedule to an employee
* [publicApiV1WorkSchedulesCreate](docs/sdks/workschedules/README.md#publicapiv1workschedulescreate) - Create a work schedule
* [publicApiV1WorkSchedulesList](docs/sdks/workschedules/README.md#publicapiv1workscheduleslist) - List all work schedules
* [publicApiV1WorkSchedulesEmployeeSchedule](docs/sdks/workschedules/README.md#publicapiv1workschedulesemployeeschedule) - Get an employee’s schedule on a date
* [publicApiV1WorkSchedulesStats](docs/sdks/workschedules/README.md#publicapiv1workschedulesstats) - Get work schedule stats
* [publicApiV1WorkSchedulesAssignments](docs/sdks/workschedules/README.md#publicapiv1workschedulesassignments) - List a schedule’s assignments
* [publicApiV1WorkSchedulesShow](docs/sdks/workschedules/README.md#publicapiv1workschedulesshow) - Retrieve a work schedule
* [publicApiV1WorkSchedulesUpdate](docs/sdks/workschedules/README.md#publicapiv1workschedulesupdate) - Update a work schedule
* [publicApiV1WorkSchedulesUnarchive](docs/sdks/workschedules/README.md#publicapiv1workschedulesunarchive) - Unarchive a work schedule
* [publicApiV1WorkSchedulesUnassign](docs/sdks/workschedules/README.md#publicapiv1workschedulesunassign) - Unassign a schedule from an employee

</details>
<!-- End Available Resources and Operations [operations] -->

<!-- Start Retries [retries] -->
## Retries

Some of the endpoints in this SDK support retries. If you use the SDK without any configuration, it will fall back to the default retry strategy provided by the API. However, the default retry strategy can be overridden on a per-operation basis, or across the entire SDK.

To change the default retry strategy for a single API call, simply provide an `Options` object built with a `RetryConfig` object to the call:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils\Retry;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->bankRuleProposals->publicApiV1BankRuleProposalsAccept(
    company: 'c8025ef0-ed09-433f-a599-76659c969c1e',
    bankRuleProposal: 'fc3f0a82-d90e-4cf5-ba79-6ab83b6255b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    options: Utils\Options->builder()->setRetryConfig(
        new Retry\RetryConfigBackoff(
            initialInterval: 1,
            maxInterval:     50,
            exponent:        1.1,
            maxElapsedTime:  100,
            retryConnectionErrors: false,
        ))->build()

);

if ($response->object !== null) {
    // handle response
}
```

If you'd like to override the default retry strategy for all operations that support retries, you can pass a `RetryConfig` object to the `SDKBuilder->setRetryConfig` function when initializing the SDK:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils\Retry;

$sdk = Sdk\Factuarea::builder()
    ->setRetryConfig(
        new Retry\RetryConfigBackoff(
            initialInterval: 1,
            maxInterval:     50,
            exponent:        1.1,
            maxElapsedTime:  100,
            retryConnectionErrors: false,
        )
  )
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->bankRuleProposals->publicApiV1BankRuleProposalsAccept(
    company: 'c8025ef0-ed09-433f-a599-76659c969c1e',
    bankRuleProposal: 'fc3f0a82-d90e-4cf5-ba79-6ab83b6255b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
<!-- End Retries [retries] -->

<!-- Start Error Handling [errors] -->
## Error Handling

Handling errors in this SDK should largely match your expectations. All operations return a response object or throw an exception.

By default an API error will raise a `Errors\APIException` exception, which has the following properties:

| Property       | Type                                    | Description           |
|----------------|-----------------------------------------|-----------------------|
| `$message`     | *string*                                | The error message     |
| `$statusCode`  | *int*                                   | The HTTP status code  |
| `$rawResponse` | *?\Psr\Http\Message\ResponseInterface*  | The raw HTTP response |
| `$body`        | *string*                                | The response content  |

When custom error responses are specified for an operation, the SDK may also throw their associated exception. You can refer to respective *Errors* tables in SDK docs for more details on possible exception types for each operation. For example, the `publicApiV1BankRuleProposalsAccept` method throws the following exceptions:

| Error Type          | Status Code                       | Content Type     |
| ------------------- | --------------------------------- | ---------------- |
| Errors\Error        | 400, 401, 402, 403, 404, 422, 429 | application/json |
| Errors\Error        | 500                               | application/json |
| Errors\APIException | 4XX, 5XX                          | \*/\*            |

### Example

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Errors;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

try {
    $response = $sdk->bankRuleProposals->publicApiV1BankRuleProposalsAccept(
        company: 'c8025ef0-ed09-433f-a599-76659c969c1e',
        bankRuleProposal: 'fc3f0a82-d90e-4cf5-ba79-6ab83b6255b8',
        idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
        factuareaVersion: LocalDate::parse('2026-06-01')

    );

    if ($response->object !== null) {
        // handle response
    }
} catch (Errors\ErrorThrowable $e) {
    // handle $e->$container data
    throw $e;
} catch (Errors\ErrorThrowable $e) {
    // handle $e->$container data
    throw $e;
} catch (Errors\APIException $e) {
    // handle default exception
    throw $e;
}
```
<!-- End Error Handling [errors] -->

<!-- Start Server Selection [server] -->
## Server Selection

### Override Server URL Per-Client

The default server can be overridden globally using the `setServerUrl(string $serverUrl)` builder method when initializing the SDK client instance. For example:
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setServerURL('https://api.factuarea.com/v1')
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->bankRuleProposals->publicApiV1BankRuleProposalsAccept(
    company: 'c8025ef0-ed09-433f-a599-76659c969c1e',
    bankRuleProposal: 'fc3f0a82-d90e-4cf5-ba79-6ab83b6255b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
<!-- End Server Selection [server] -->

<!-- Placeholder for Future Speakeasy SDK Sections -->

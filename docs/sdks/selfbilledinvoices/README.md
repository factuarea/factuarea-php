# SelfBilledInvoices

## Overview

### Available Operations

* [publicApiV1SelfBilledInvoicesAnnul](#publicapiv1selfbilledinvoicesannul) - Annul a self-billed invoice
* [publicApiV1SelfBilledInvoicesCreate](#publicapiv1selfbilledinvoicescreate) - Create a self-billed invoice
* [publicApiV1SelfBilledInvoicesList](#publicapiv1selfbilledinvoiceslist) - List self-billed invoices
* [publicApiV1SelfBilledInvoicesDelete](#publicapiv1selfbilledinvoicesdelete) - Delete a self-billed invoice
* [publicApiV1SelfBilledInvoicesShow](#publicapiv1selfbilledinvoicesshow) - Retrieve a self-billed invoice
* [publicApiV1SelfBilledInvoicesUpdate](#publicapiv1selfbilledinvoicesupdate) - Update a self-billed invoice
* [publicApiV1SelfBilledInvoicesPdf](#publicapiv1selfbilledinvoicespdf) - Download self-billed invoice PDF
* [publicApiV1SelfBilledInvoicesFindByExternalId](#publicapiv1selfbilledinvoicesfindbyexternalid) - Find a self-billed invoice by external ID
* [publicApiV1SelfBilledInvoicesVerifactuGet](#publicapiv1selfbilledinvoicesverifactuget) - Retrieve self-billed invoice VeriFactu record
* [publicApiV1SelfBilledInvoicesIssue](#publicapiv1selfbilledinvoicesissue) - Issue a self-billed invoice
* [publicApiV1SelfBilledInvoicesAcceptance](#publicapiv1selfbilledinvoicesacceptance) - Record the decision of the supplier on a self-billed invoice
* [publicApiV1SelfBilledInvoicesSend](#publicapiv1selfbilledinvoicessend) - Send a self-billed invoice to the supplier

## publicApiV1SelfBilledInvoicesAnnul

Annul a self-billed invoice that is issued, accepted or rejected. IRREVERSIBLE: it requires an `Idempotency-Key`.
- The invoice keeps its number and is marked as annulled, its expense is cancelled and its VERI*FACTU record is annulled. A `reason` is required.
- If that expense has a bank payment in progress it returns 422 `business_rule_violation` (`expense_payment_in_progress`); if its quarter is already filed, 422 `purchase_invoice_fiscal_period_filed`. Nothing changes. A draft or an annulled invoice returns 422 `invalid_status_transition`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.annul" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/annul" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAnnulRequest(
    company: 'fa521ed5-67ac-4d0a-bf65-04e853eefc5a',
    selfBilledInvoice: '995789a6-296c-4975-8251-c6a3e235b495',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AnnulSelfBilledInvoiceRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAnnul(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.annul" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/annul" example="parameter_unknown" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAnnulRequest(
    company: 'fddd4c0d-e6f6-4581-b772-c41fd4f293fe',
    selfBilledInvoice: 'b711275d-d64d-478d-8a06-0ba8f5fe115e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AnnulSelfBilledInvoiceRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAnnul(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.annul" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/annul" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAnnulRequest(
    company: 'bde39692-aac8-4df8-b386-cbfb4efee657',
    selfBilledInvoice: 'ae25308b-5d50-4797-9847-b59770886ba9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AnnulSelfBilledInvoiceRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAnnul(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.annul" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/annul" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAnnulRequest(
    company: '775d004e-9a87-4408-8b90-546318ac304c',
    selfBilledInvoice: 'fa455a31-8cef-4ce9-9255-568c90b9aad0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AnnulSelfBilledInvoiceRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAnnul(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.annul" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/annul" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAnnulRequest(
    company: '98a11abe-9f88-47f8-acfb-6915b2f62deb',
    selfBilledInvoice: '3c411a99-f0f7-4860-ab67-a1c7efb9cd8f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AnnulSelfBilledInvoiceRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAnnul(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                    | Type                                                                                                                         | Required                                                                                                                     | Description                                                                                                                  |
| ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                   | [Operations\PublicApiV1SelfBilledInvoicesAnnulRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesAnnulRequest.md) | :heavy_check_mark:                                                                                                           | The request object to use for the request.                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesAnnulResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesAnnulResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBilledInvoicesCreate

Create as a draft the invoice that your company issues in the name and on behalf of a supplier, under a prior agreement.
- Required: `supplier_id`, `operation_on` and `vat_treatment` (`reverse_charge`, `standard` or `exempt`, the last with `exemption_cause`). A draft has no number, no expense and no VERI*FACTU record.
- No agreement in force for the supplier: 422 `self_billing_agreement_required`; cash of 1,000.00 EUR or more: 422 `cash_payment_limit_exceeded`; duplicate `external_id`: 409 `resource_already_exists`. Returns 201 with a `Location` header.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.create" method="post" path="/companies/{company}/self-billed-invoices" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateSelfBilledInvoiceRequest(
    supplierId: '01507995-d576-46ad-9fd2-2b89d4c164cb',
    operationOn: LocalDate::parse('2024-11-26'),
    vatTreatment: Components\CreateSelfBilledInvoiceRequestVatTreatment::Standard,
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesCreate(
    company: '1f4f2fc3-6651-4460-b174-3d977f00d6a5',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.create" method="post" path="/companies/{company}/self-billed-invoices" example="parameter_unknown" -->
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

$body = new Components\CreateSelfBilledInvoiceRequest(
    supplierId: '01507995-d576-46ad-9fd2-2b89d4c164cb',
    operationOn: LocalDate::parse('2024-11-26'),
    vatTreatment: Components\CreateSelfBilledInvoiceRequestVatTreatment::Standard,
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesCreate(
    company: 'a2b1a414-c67a-4274-9c5f-113cb259395b',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.create" method="post" path="/companies/{company}/self-billed-invoices" example="retired_active_profile_header" -->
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

$body = new Components\CreateSelfBilledInvoiceRequest(
    supplierId: '01507995-d576-46ad-9fd2-2b89d4c164cb',
    operationOn: LocalDate::parse('2024-11-26'),
    vatTreatment: Components\CreateSelfBilledInvoiceRequestVatTreatment::Standard,
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesCreate(
    company: 'ff495e14-0344-4005-b945-078d7744c6d1',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.create" method="post" path="/companies/{company}/self-billed-invoices" example="success" -->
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

$body = new Components\CreateSelfBilledInvoiceRequest(
    supplierId: '01507995-d576-46ad-9fd2-2b89d4c164cb',
    operationOn: LocalDate::parse('2024-11-26'),
    vatTreatment: Components\CreateSelfBilledInvoiceRequestVatTreatment::Standard,
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesCreate(
    company: '41f67756-ec9d-48a4-a5f4-3138283d2e92',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.create" method="post" path="/companies/{company}/self-billed-invoices" example="unsupported_api_version" -->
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

$body = new Components\CreateSelfBilledInvoiceRequest(
    supplierId: '01507995-d576-46ad-9fd2-2b89d4c164cb',
    operationOn: LocalDate::parse('2024-11-26'),
    vatTreatment: Components\CreateSelfBilledInvoiceRequestVatTreatment::Standard,
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesCreate(
    company: 'bff9f6ae-ff20-48c9-8155-14be1bdef467',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateSelfBilledInvoiceRequest](../../Models/Components/CreateSelfBilledInvoiceRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesCreateResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SelfBilledInvoicesList

Return the self-billed invoices of your company, cursor-paginated (`limit`, `starting_after`, `ending_before`).
- Filter by `status` (`draft`, `issued`, `accepted`, `rejected`, `annulled`), `supplier_id`, `agreement_id`, `vat_treatment`, issue-date range (`issued_from`, `issued_to`) and `number`; `search` and `sort` (`issued_on`) are also accepted. The filters combine with AND.
- Each item is the complete invoice, with its lines. A draft has no `number` and no issue date.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.list" method="get" path="/companies/{company}/self-billed-invoices" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesListRequest(
    company: 'b2be893b-2d4b-4582-a3cb-f90461f80740',
    sort: Operations\PublicApiV1SelfBilledInvoicesListSort::MinusIssuedOn,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SelfBilledInvoicesListRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesListRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesListResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBilledInvoicesDelete

Delete a draft self-billed invoice; it returns no content.
- Only a draft can be deleted: it has no number and no expense. Any other status returns 422 `invalid_status_transition`; to retire an issued invoice, annul it.
- An invoice of another company answers like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.delete" method="delete" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}" -->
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



$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesDelete(
    company: 'f495fdf4-c3f3-4b07-88e9-f532ad662e87',
    selfBilledInvoice: 'e0864c71-f6f4-43ba-90bd-ea3bc46846cc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `selfBilledInvoice`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the self-billed invoice.                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesDeleteResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBilledInvoicesShow

Retrieve one self-billed invoice by its `id`, complete: the supplier, your company as it was when issued, the lines, the amounts, the decision of the supplier, the date the copy was sent and the expense it created.
- A draft shows the supplier read live from the contact. The signature image of the decision is never returned.
- An invoice of another company answers 404 `resource_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.show" method="get" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}" example="success" -->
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



$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesShow(
    company: 'c2539913-c071-476d-9216-6759a28e72c3',
    selfBilledInvoice: 'f29985cc-764f-4f09-8433-f31751907781',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `selfBilledInvoice`                                                                                                                                                                                                                                                                                                                                                          | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billed invoice.                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesShowResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBilledInvoicesUpdate

Partially update a draft self-billed invoice: only the keys you send change, and `lines` replaces every line. The agreement in force of the supplier is resolved again on every edit.
- An issued, accepted, rejected or annulled invoice cannot be edited and returns 422 `invalid_status_transition`.
- A cash payment of 1,000.00 EUR or more returns 422 `cash_payment_limit_exceeded`; a duplicate `external_id` returns 409 `resource_already_exists`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.update" method="patch" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesUpdateRequest(
    company: 'dcbd9985-8912-49de-82ab-105186952473',
    selfBilledInvoice: 'b0e28f29-6965-4c1f-ab5e-116d8c20d2c9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\PublicApiV1SelfBilledInvoicesUpdateRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesUpdateRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesUpdateResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SelfBilledInvoicesPdf

Download the self-billed invoice as a binary PDF stream (`application/pdf`). Pass `?download=1` for `Content-Disposition: attachment`; otherwise it is served `inline`.
- The supplier is the issuer and your company the recipient, with the legend «Facturación por el destinatario» («Inversión del sujeto pasivo» in reverse charge), the breakdown and the QR code of the VERI*FACTU record when there is one.
- A draft is stamped «BORRADOR» and shows no number; an annulled invoice is stamped «ANULADA». Requires the `pdfs:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.pdf" method="get" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/pdf" -->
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



$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesPdf(
    company: 'b4c6243e-c63c-4ad5-8d65-890006671123',
    selfBilledInvoice: '7f8d5051-42bb-49fe-8605-6cff90f50fb4',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `selfBilledInvoice`                                                                                                                                                                                                                                                                                                                                                          | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billed invoice.                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `download`                                                                                                                                                                                                                                                                                                                                                                   | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `1` to get the PDF as an attachment (`Content-Disposition: attachment`) instead of inline.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesPdfResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesPdfResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBilledInvoicesFindByExternalId

Look up a single self-billed invoice by its `external_id` (sent in the JSON body), the integration key that maps it to a record in a third-party system (ERP/CRM/e-commerce). It is a read-only `POST`: nothing is created or changed. Returns the matching invoice or 404 `resource_not_found` if none uses that external_id within your company.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.find_by_external_id" method="post" path="/companies/{company}/self-billed-invoices/find-by-external-id" example="factuarea_version_invalid_format" -->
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

$body = new Components\FindSelfBilledInvoiceByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesFindByExternalId(
    company: 'a8307d9d-0207-4c16-b32a-e8709e0e5e19',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.find_by_external_id" method="post" path="/companies/{company}/self-billed-invoices/find-by-external-id" example="parameter_unknown" -->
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

$body = new Components\FindSelfBilledInvoiceByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesFindByExternalId(
    company: '38ea8ff3-4c7e-4470-9b5d-b1b8955a96fd',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.find_by_external_id" method="post" path="/companies/{company}/self-billed-invoices/find-by-external-id" example="retired_active_profile_header" -->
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

$body = new Components\FindSelfBilledInvoiceByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesFindByExternalId(
    company: '21c463fa-9773-4f5b-9fae-eac6e399d3a1',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.find_by_external_id" method="post" path="/companies/{company}/self-billed-invoices/find-by-external-id" example="success" -->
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

$body = new Components\FindSelfBilledInvoiceByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesFindByExternalId(
    company: 'aa616fe0-29e0-4fb6-b682-988442fde85f',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.find_by_external_id" method="post" path="/companies/{company}/self-billed-invoices/find-by-external-id" example="unsupported_api_version" -->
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

$body = new Components\FindSelfBilledInvoiceByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesFindByExternalId(
    company: '26d862b0-510c-456f-9f85-8677cf0bfc41',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\FindSelfBilledInvoiceByExternalIdRequest](../../Models/Components/FindSelfBilledInvoiceByExternalIdRequest.md)                                                                                                                                                                                                                                                   | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesFindByExternalIdResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesFindByExternalIdResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBilledInvoicesVerifactuGet

Return the VeriFactu record of a self-billed invoice, which lives in the chain of its supplier (`chain_scope` `issuer`), or `data: null` when the invoice has no record yet (a draft, or VeriFactu not active for your company).
- `data.self_billed_invoice_id` is the invoice `id`. `can_subsanar` is always `false`: to correct it, annul the invoice and issue another one.
- An invoice of another company answers 404 `resource_not_found`. Requires the `self_billing:read` scope.

### Example Usage: no_record

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.verifactu_get" method="get" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/verifactu" example="no_record" -->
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



$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesVerifactuGet(
    company: 'fa7edd30-818c-44f5-b390-da69a345114b',
    selfBilledInvoice: '5bdcc27f-3eb8-4cd5-a375-e2be3087dbbe',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->selfBilledInvoiceVeriFactuRecord !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.verifactu_get" method="get" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/verifactu" example="success" -->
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



$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesVerifactuGet(
    company: '95679ed3-cb26-4e4b-be79-6f2c56c1ac1a',
    selfBilledInvoice: 'a8b9c96b-91de-4944-bb5f-1e2196eeccce',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->selfBilledInvoiceVeriFactuRecord !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `selfBilledInvoice`                                                                                                                                                                                                                                                                                                                                                          | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billed invoice.                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesVerifactuGetResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesVerifactuGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBilledInvoicesIssue

Issue a draft self-billed invoice. IRREVERSIBLE: it requires an `Idempotency-Key`.
- In one step it takes the next number of the series of the agreement, freezes the supplier and company data and creates the expense; if any step fails nothing is issued and no number is used.
- It needs an agreement in force on `operation_on` (422 `self_billing_agreement_required` or `self_billing_agreement_not_effective`), a supplier with a valid Spanish tax ID (422 `supplier_not_identified_business`) and a line (422 `document_has_no_lines`). A taken expense number returns 409 `expense_number_taken`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.issue" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/issue" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesIssueRequest(
    company: '5185217c-d553-4be2-858f-b994b18e4d8b',
    selfBilledInvoice: 'e80a2f79-1f75-4730-89c0-c674f9e3ea86',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesIssue(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                    | Type                                                                                                                         | Required                                                                                                                     | Description                                                                                                                  |
| ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                   | [Operations\PublicApiV1SelfBilledInvoicesIssueRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesIssueRequest.md) | :heavy_check_mark:                                                                                                           | The request object to use for the request.                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesIssueResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesIssueResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SelfBilledInvoicesAcceptance

Record that the supplier accepts or rejects an issued self-billed invoice. IRREVERSIBLE: it requires an `Idempotency-Key`.
- The decision is recorded once: a rejection needs a `reason` and afterwards the invoice can only be annulled. A second decision returns 422 `invalid_status_transition`.
- `in_person_signature` requires `signature`, a PNG or JPEG image sent as base64 (up to 512 KB once decoded), stored privately and never returned (402 `storage_quota_exceeded` when the quota is exhausted).
- `accepted_at` cannot be in the future or before the issue date.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.acceptance" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/acceptance" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest(
    company: '5324a202-974c-47f1-abf3-5612735a8376',
    selfBilledInvoice: '4c7cef79-2fb0-4954-8ac0-3d7f74f0314b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RecordSelfBilledInvoiceAcceptanceRequest(
        decision: Components\RecordSelfBilledInvoiceAcceptanceRequestDecision::Accepted,
        method: Components\RecordSelfBilledInvoiceAcceptanceRequestMethod::InPersonSignature,
        acceptedAt: LocalDate::parse('2025-05-27'),
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAcceptance(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.acceptance" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/acceptance" example="parameter_unknown" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest(
    company: '3a47032f-f5c3-41c3-a34a-d9e377da07cb',
    selfBilledInvoice: 'f438d458-0d93-44bf-8da5-f669091527b5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RecordSelfBilledInvoiceAcceptanceRequest(
        decision: Components\RecordSelfBilledInvoiceAcceptanceRequestDecision::Accepted,
        method: Components\RecordSelfBilledInvoiceAcceptanceRequestMethod::InPersonSignature,
        acceptedAt: LocalDate::parse('2025-05-27'),
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAcceptance(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.acceptance" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/acceptance" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest(
    company: '43c836c2-f9a5-457d-a938-b4d32b95b029',
    selfBilledInvoice: '59dd4b51-0bed-403a-a9e1-f0a1fb2d802b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RecordSelfBilledInvoiceAcceptanceRequest(
        decision: Components\RecordSelfBilledInvoiceAcceptanceRequestDecision::Accepted,
        method: Components\RecordSelfBilledInvoiceAcceptanceRequestMethod::InPersonSignature,
        acceptedAt: LocalDate::parse('2025-05-27'),
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAcceptance(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.acceptance" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/acceptance" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest(
    company: '3b6cba59-7c5e-447e-90fa-5bbadf689ff1',
    selfBilledInvoice: '457d2414-5ab1-4907-8242-adb3bb92fc91',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RecordSelfBilledInvoiceAcceptanceRequest(
        decision: Components\RecordSelfBilledInvoiceAcceptanceRequestDecision::Accepted,
        method: Components\RecordSelfBilledInvoiceAcceptanceRequestMethod::InPersonSignature,
        acceptedAt: LocalDate::parse('2025-05-27'),
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAcceptance(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.acceptance" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/acceptance" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest(
    company: 'e1aca363-9511-4898-be58-caad48568310',
    selfBilledInvoice: '1143e26e-c42c-40a8-9f99-ed9771f8f55d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RecordSelfBilledInvoiceAcceptanceRequest(
        decision: Components\RecordSelfBilledInvoiceAcceptanceRequestDecision::Accepted,
        method: Components\RecordSelfBilledInvoiceAcceptanceRequestMethod::InPersonSignature,
        acceptedAt: LocalDate::parse('2025-05-27'),
    ),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesAcceptance(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\PublicApiV1SelfBilledInvoicesAcceptanceRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesAcceptanceRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesAcceptanceResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesAcceptanceResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 402, 403, 404, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SelfBilledInvoicesSend

Email the supplier a copy of an issued or accepted self-billed invoice, with its PDF attached. IRREVERSIBLE: it requires an `Idempotency-Key`, because a delivered email cannot be withdrawn.
- It goes to the email of the supplier contact, or to `to` when you send it; `subject` and `message` are optional. With no address at all it returns 422 `missing_required_param`.
- The delivery date is stored in `sent_at`. A draft, rejected or annulled invoice returns 422 `invalid_status_transition`; a failure of the email service returns 500.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billed_invoices.send" method="post" path="/companies/{company}/self-billed-invoices/{self_billed_invoice}/send" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1SelfBilledInvoicesSendRequest(
    company: '28287180-e394-416b-aa63-e2ce2fa46f5b',
    selfBilledInvoice: '892bd0c8-c63a-4449-ab08-9665fc876c4b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBilledInvoices->publicApiV1SelfBilledInvoicesSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SelfBilledInvoicesSendRequest](../../Models/Operations/PublicApiV1SelfBilledInvoicesSendRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SelfBilledInvoicesSendResponse](../../Models/Operations/PublicApiV1SelfBilledInvoicesSendResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# PurchaseInvoices.Match

## Overview

### Available Operations

* [publicApiV1PurchaseInvoicesMatchAccept](#publicapiv1purchaseinvoicesmatchaccept) - Accept the deviation of a purchase invoice match
* [publicApiV1PurchaseInvoicesMatchShow](#publicapiv1purchaseinvoicesmatchshow) - Get the three-way match of a purchase invoice
* [publicApiV1PurchaseInvoicesMatchLink](#publicapiv1purchaseinvoicesmatchlink) - Link a purchase invoice to a purchase order
* [publicApiV1PurchaseInvoicesMatchCandidates](#publicapiv1purchaseinvoicesmatchcandidates) - List purchase orders a purchase invoice can be linked to
* [publicApiV1PurchaseInvoicesMatchReject](#publicapiv1purchaseinvoicesmatchreject) - Reject a purchase invoice match
* [publicApiV1PurchaseInvoicesMatchUnlink](#publicapiv1purchaseinvoicesmatchunlink) - Unlink a purchase invoice from its purchase order

## publicApiV1PurchaseInvoicesMatchAccept

Accept the deviation of the three-way match and settle it as matched; the written reason is required and is published afterwards in `resolution`, with when and who (person or API key) decided.
- Needs the WRITE scope of the PURCHASE ORDER.
- Irreversible when nothing is left to invoice: a received order this invoice completes becomes BILLED, a terminal state; otherwise it stays open for the rest of the invoices.
- Requires an `Idempotency-Key` when your credential policy demands it; repeating the key returns the first result.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: '7eca2862-1982-437a-bc52-601e33a9b9ae',
    purchaseInvoice: '024239b8-c533-462b-b616-fc1507c9e25a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: 'a9ed8940-3227-4e8b-8a5d-08cd331aeab9',
    purchaseInvoice: 'e49f878e-3d39-43eb-adf9-be7a273d47b9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: 'cdf25a6c-1d72-4d8b-b9f9-99ec2ed16c21',
    purchaseInvoice: 'a46f3b18-a64f-412d-a5a4-8fade58d2fcf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: 'ef1d64f8-c65a-4c1e-a182-2d860c46de38',
    purchaseInvoice: 'a1e20061-de9f-4033-9d8b-16a128946ff3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: 'b62d6e4a-e113-4fc0-b478-9412d40bccf9',
    purchaseInvoice: 'dac7519f-a9d9-4ce2-a993-ca5dea9a5eb7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: '8a64f12d-5a48-4fad-8e58-d2fcf9510f49',
    purchaseInvoice: '25cc09ba-cb52-4d6f-839c-2be31bb37a1a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: '454e3934-d276-47ba-86c6-dcd250eb1ac4',
    purchaseInvoice: 'd071fbd2-c306-462d-9cf8-460dd0d52078',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.accept" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/accept" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest(
    company: '510f4922-5cc0-49ba-acb5-2d6f39c2be31',
    purchaseInvoice: 'b37a1a3e-f1d6-44f8-bc65-ac1e1822d860',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchAccept(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1PurchaseInvoicesMatchAcceptRequest](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchAcceptRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchAcceptResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchAcceptResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseInvoicesMatchShow

Read the three-way match of a supplier invoice from the invoice: its status, the linked order and its current status, the line detail with the deviations and their effect in euros (without and with VAT), the lines left out, the tolerance in force, whether resolving it closes the order, whether it can be resolved now, the current decision in `resolution` and its stock effect.
- Needs the READ scope of the PURCHASE ORDER.
- Without a linked order it answers `not_applicable` with `stock.previously_linked_order` naming the order it was last unlinked from. An invoice of another company answers 404.

### Example Usage: deviation_waiting_for_a_decision

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.show" method="get" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match" example="deviation_waiting_for_a_decision" -->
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



$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchShow(
    company: 'a874f815-675a-4cac-843e-c9e172f4b4b7',
    purchaseInvoice: '72855024-0fe5-47f7-8203-84e36d862def',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: not_linked_after_unlinking

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.show" method="get" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match" example="not_linked_after_unlinking" -->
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



$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchShow(
    company: 'a0f7f1db-5e4f-4154-875f-16d0544c3442',
    purchaseInvoice: 'b4747a33-f409-47d9-95a1-2321a56ef5c3',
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
| `purchaseInvoice`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the purchase invoice.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchShowResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PurchaseInvoicesMatchLink

Link a supplier invoice to a purchase order and evaluate the three-way match: per line, what was received, already invoiced by other matched invoices and still invoiceable, the deviations and their effect in euros; plus `excluded_line_items`, the tolerance, whether it closes the order and its stock effect.
- Invoicing less than what is invoiceable matches, more deviates; the order is billed once received with nothing left to invoice.
- Needs the write scope of the PURCHASE ORDER; an order of another company answers 404. Find orders with the candidates operation; undo with the unlink one.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '93744909-66a6-4d89-bcb2-0706b95f2da6',
    purchaseInvoice: 'fcddbc1e-c939-42e2-9d0e-1d8265a93a7d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '5748e121-1cc9-41a8-9c49-71e89a5376e1',
    purchaseInvoice: '2ef51eb8-3b25-40bb-b57e-cacae2db4e47',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '9ee1ef31-2934-49fa-9671-2613817ad2b7',
    purchaseInvoice: '7ab64836-8b81-4aa3-a808-2f8746a4cd0a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '47270c7a-9c2c-408b-8004-902a1848fc30',
    purchaseInvoice: 'f3b88637-2a0b-4774-aa32-776e7df4b80d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invoiced_below_what_arrived

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="invoiced_below_what_arrived" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '5bc7be7e-391a-4b35-9790-fe0e896d692b',
    purchaseInvoice: '940d9c5a-78b2-4782-a4a3-7c25ba4a6f5d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '7e932b2a-2845-413f-9649-7339677b6cef',
    purchaseInvoice: '5dd193b3-6b50-48c9-8a7e-c951c6159086',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '12dde57b-a6e6-49fb-b0aa-50ff7cb5a5ea',
    purchaseInvoice: 'ad5b7ffc-439d-427c-b79f-e348ca5d43cd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: repeats_what_was_already_invoiced

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="repeats_what_was_already_invoiced" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: 'cde86b8a-2fc4-4697-ba99-2d16ce171f34',
    purchaseInvoice: '864d4aa0-d483-4ed4-bc89-5fd29ea730ae',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    purchaseInvoice: '8be9a702-c21b-49ca-a551-acac594e22cf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: second_invoice_matches

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="second_invoice_matches" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: 'ffecb0ca-fc2d-4e73-903c-293924d514dc',
    purchaseInvoice: '01ce4599-4c03-41cc-b641-81bf5950245f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.link" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/link" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest(
    company: '12fc399f-fecb-40ca-9fc2-de7303c29392',
    purchaseInvoice: 'd514dc70-1ce4-4599-a4c0-31cc64181bf5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkPurchaseInvoiceToPurchaseOrderRequest(
        purchaseOrderId: 'cfa9e0d9-bbb8-49bc-b83f-3cb6c733eefc',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1PurchaseInvoicesMatchLinkRequest](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchLinkRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchLinkResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchLinkResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseInvoicesMatchCandidates

List up to ten purchase orders of the invoice supplier it could be linked to, those whose reference matches the invoice first, each with whether it can be matched now (`eligible`, `ineligible_reason`), its receipts, what is received and not invoiced, what is pending to receive and, when eligible, a preview of the match. Nothing is saved.
- Needs the READ scope of the PURCHASE ORDER.
- Only for an invoice that can still be edited: any other answers 422 `business_rule_violation` with subcode `purchase_invoice_not_editable_in_current_state`. An invoice of another company answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.candidates" method="get" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/candidates" example="one_eligible_one_waiting_for_its_receipt" -->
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



$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchCandidates(
    company: 'a4815f74-5080-4eab-a1dc-9309049ab2a8',
    purchaseInvoice: 'dac8b396-3de7-4335-a461-b0868111ef99',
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
| `purchaseInvoice`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the purchase invoice.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchCandidatesResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchCandidatesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseInvoicesMatchReject

Reject the three-way match of a supplier invoice. The body carries the reason in writing and it is required. The response is the match of that invoice with its resulting state and its line detail, and the decision and its reason are published afterwards in `resolution`. Like its two siblings, it needs the WRITE scope of the PURCHASE ORDER and not the one of the invoice. The invoice stops being able to move forward, but cancelling it stays open, so this one is not published as irreversible. Rejecting the match of an invoice of another company returns 404, identical to one that does not exist.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: '516799d7-297e-4c8c-82db-4c3d49ecc2b9',
    purchaseInvoice: 'fbc526bd-ba35-4634-9e85-72aa79c4d9ef',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: 'f6821213-381c-4ba0-9465-4cafd7d20b59',
    purchaseInvoice: '2ffd9e28-1724-4a7a-918d-a0c8fc2d2178',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: '89a7ff16-f58f-45a6-b29a-57ad05046891',
    purchaseInvoice: '239dada8-5245-44a1-94ad-22ba5c3198cb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: 'aa38c04c-1735-4ad6-a015-dab8cc8060ee',
    purchaseInvoice: 'b2237d29-4803-428c-9138-a53993b0b39e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: 'f5f7e1e3-03f3-4c6e-bee6-4edbc8214761',
    purchaseInvoice: '91309d29-bda5-4853-a66d-22dee397bc0e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: '852454a1-4ad2-42ba-85c3-198cb40a5728',
    purchaseInvoice: 'db35a8d2-d68e-4046-9c87-fc7877f18295',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: 'c1156e6f-b229-45b0-a2e1-80b243844a5b',
    purchaseInvoice: '60c30196-ea24-4f2a-9539-dd3930f2c212',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.reject" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/reject" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest(
    company: '0a57282d-b35a-48d2-9d68-e046c87fc787',
    purchaseInvoice: 'f182956a-a38c-404c-b173-5ad6015dab8c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ResolvePurchaseInvoiceMatchRequest(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1PurchaseInvoicesMatchRejectRequest](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchRejectRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchRejectResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchRejectResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseInvoicesMatchUnlink

Undo the link of a supplier invoice with its purchase order: the match goes back to `not_applicable`, the current decision stops applying and `stock.previously_linked_order` names the released order, with whether recording the invoice will now move stock. Linking again redoes it.
- Needs the WRITE scope of the PURCHASE ORDER; no body.
- Not linked: 422 subcode `purchase_invoice_not_linked`; no longer editable: 422 subcode `purchase_invoice_not_editable_in_current_state`. A billed order stays billed. An invoice of another company answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_invoices.match.unlink" method="post" path="/companies/{company}/purchase-invoices/{purchase_invoice}/match/unlink" example="unlinked" -->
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



$response = $sdk->purchaseInvoices->match->publicApiV1PurchaseInvoicesMatchUnlink(
    company: 'b50d8c60-6f5e-4235-b939-085c58f55303',
    purchaseInvoice: '8c576904-7d4c-4f51-a594-53017e7b6975',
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
| `purchaseInvoice`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the purchase invoice.                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1PurchaseInvoicesMatchUnlinkResponse](../../Models/Operations/PublicApiV1PurchaseInvoicesMatchUnlinkResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
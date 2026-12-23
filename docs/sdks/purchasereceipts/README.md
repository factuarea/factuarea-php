# PurchaseReceipts

## Overview

### Available Operations

* [publicApiV1PurchaseReceiptsCreate](#publicapiv1purchasereceiptscreate) - Create a purchase receipt
* [publicApiV1PurchaseReceiptsList](#publicapiv1purchasereceiptslist) - List purchase receipts
* [publicApiV1PurchaseReceiptsDelete](#publicapiv1purchasereceiptsdelete) - Delete a purchase receipt
* [publicApiV1PurchaseReceiptsShow](#publicapiv1purchasereceiptsshow) - Retrieve a purchase receipt
* [publicApiV1PurchaseReceiptsUpdate](#publicapiv1purchasereceiptsupdate) - Update a purchase receipt
* [publicApiV1PurchaseReceiptsPdf](#publicapiv1purchasereceiptspdf) - Download purchase receipt PDF
* [publicApiV1PurchaseReceiptsFindByExternalId](#publicapiv1purchasereceiptsfindbyexternalid) - Find a purchase receipt by external ID
* [publicApiV1PurchaseReceiptsItpSummary](#publicapiv1purchasereceiptsitpsummary) - Get the monthly ITP summary
* [publicApiV1PurchaseReceiptsIssue](#publicapiv1purchasereceiptsissue) - Issue a purchase receipt
* [publicApiV1PurchaseReceiptsSign](#publicapiv1purchasereceiptssign) - Sign a purchase receipt
* [publicApiV1PurchaseReceiptsVoid](#publicapiv1purchasereceiptsvoid) - Void a purchase receipt

## publicApiV1PurchaseReceiptsCreate

Create a purchase receipt as a draft: the document with which you record what you buy from a private individual. It is not an invoice.
- Only `seller.name` and `payment_method` are required; complete the rest with the update operation. A draft consumes no number and creates no expense. `series_id` (optional) picks the series it is numbered in when issued.
- A cash payment of 1,000.00 EUR or more returns 422 `cash_payment_limit_exceeded`; a company-type contact as the seller, 422 `seller_must_be_private_individual`.
- A duplicate `external_id` returns 409 `resource_already_exists`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.create" method="post" path="/companies/{company}/purchase-receipts" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreatePurchaseReceiptV1Request(
    seller: new Components\CreatePurchaseReceiptV1RequestSeller(
        name: '<value>',
    ),
    paymentMethod: Components\CreatePurchaseReceiptV1RequestPaymentMethod::BankTransfer,
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsCreate(
    company: 'dcc84d67-bcc6-48f1-8b78-e28890f5ab29',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.create" method="post" path="/companies/{company}/purchase-receipts" example="parameter_unknown" -->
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

$body = new Components\CreatePurchaseReceiptV1Request(
    seller: new Components\CreatePurchaseReceiptV1RequestSeller(
        name: '<value>',
    ),
    paymentMethod: Components\CreatePurchaseReceiptV1RequestPaymentMethod::BankTransfer,
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsCreate(
    company: '010be7a1-a4c0-41d3-9ddd-5097e537c3f4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.create" method="post" path="/companies/{company}/purchase-receipts" example="retired_active_profile_header" -->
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

$body = new Components\CreatePurchaseReceiptV1Request(
    seller: new Components\CreatePurchaseReceiptV1RequestSeller(
        name: '<value>',
    ),
    paymentMethod: Components\CreatePurchaseReceiptV1RequestPaymentMethod::BankTransfer,
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsCreate(
    company: '0bc96bdb-d71b-4f33-a2a6-ee2b665c7416',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.create" method="post" path="/companies/{company}/purchase-receipts" example="success" -->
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

$body = new Components\CreatePurchaseReceiptV1Request(
    seller: new Components\CreatePurchaseReceiptV1RequestSeller(
        name: '<value>',
    ),
    paymentMethod: Components\CreatePurchaseReceiptV1RequestPaymentMethod::BankTransfer,
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsCreate(
    company: '9465b2f2-f88c-4eb6-bfd5-dc80a9a1f20f',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.create" method="post" path="/companies/{company}/purchase-receipts" example="unsupported_api_version" -->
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

$body = new Components\CreatePurchaseReceiptV1Request(
    seller: new Components\CreatePurchaseReceiptV1RequestSeller(
        name: '<value>',
    ),
    paymentMethod: Components\CreatePurchaseReceiptV1RequestPaymentMethod::BankTransfer,
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsCreate(
    company: '75269b2c-e98f-4926-9973-7fa87ce0437e',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreatePurchaseReceiptV1Request](../../Models/Components/CreatePurchaseReceiptV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsCreateResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PurchaseReceiptsList

Return the purchase receipts of your company, cursor-paginated (`limit`, `starting_after`, `ending_before`).
- Filter by `status` (`draft`, `issued`, `voided`), issue-date range (`issued_from`, `issued_to`), `seller_name` and `external_id`; the filters combine with AND.
- Each item is the complete receipt, with the identity document and the address of the seller. A draft has no `number` and no issue date.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.list" method="get" path="/companies/{company}/purchase-receipts" example="success" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsListRequest(
    company: '74e01601-5cc2-479a-8d64-7cdbaa48b1b2',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1PurchaseReceiptsListRequest](../../Models/Operations/PublicApiV1PurchaseReceiptsListRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsListResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseReceiptsDelete

Delete a draft purchase receipt; it returns no content.
- Only a draft can be deleted: it has no number and no expense. An issued or voided receipt returns 422 `invalid_status_transition`; to retire an issued one, void it.
- A receipt of another company answers like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.delete" method="delete" path="/companies/{company}/purchase-receipts/{purchase_receipt}" -->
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



$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsDelete(
    company: '759a1095-c77a-4d62-a142-948a9dabcf5a',
    purchaseReceipt: 'c3bfc905-8f84-46fb-a19b-e3557ac32c0a',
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
| `purchaseReceipt`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the purchase receipt.                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsDeleteResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseReceiptsShow

Retrieve one purchase receipt by its `id`, complete: the seller with the identity document and the address, the lines, the signatures captured (never the image), the buying company as it was when issued and the ITP estimate.
- A receipt of another company answers 404 `resource_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.show" method="get" path="/companies/{company}/purchase-receipts/{purchase_receipt}" example="success" -->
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



$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsShow(
    company: '566c3498-6460-4925-907c-82a26af6221d',
    purchaseReceipt: 'df9ef74c-9b54-453c-8052-8ffd089d7198',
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
| `purchaseReceipt`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the purchase receipt.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsShowResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PurchaseReceiptsUpdate

Partially update a draft purchase receipt: only sent keys change; `seller` and `lines` replace the previous value.
- A signed draft loses all its signatures (response `signatures: []`, images deleted) when the edit changes what was signed: the seller, any line, the total, `payment_method` or `vehicle_plate`. `notes`, `external_id`, `series_id`, the checks and identical values keep them.
- `series_id` sets the series it is numbered in when issued; `null` clears it (default series).
- An issued or voided receipt returns 422 `invalid_status_transition`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.update" method="patch" path="/companies/{company}/purchase-receipts/{purchase_receipt}" example="success" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsUpdateRequest(
    company: '6fce6bf8-bf6d-40ac-b23a-d573c19eed06',
    purchaseReceipt: '4083a8fb-00c9-4b2b-a37b-b4235762dff6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1PurchaseReceiptsUpdateRequest](../../Models/Operations/PublicApiV1PurchaseReceiptsUpdateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsUpdateResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PurchaseReceiptsPdf

Download the purchase receipt as a binary PDF stream (`application/pdf`). Pass `?download=1` for `Content-Disposition: attachment`; otherwise it is served `inline`.
- The document is titled «Justificante de compra», never an invoice, with the seller, the lines, the payment method and two signature boxes; the data are those frozen when it was issued.
- A draft is stamped «BORRADOR» and shows no number; a voided receipt is stamped «ANULADO». Requires the `pdfs:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.pdf" method="get" path="/companies/{company}/purchase-receipts/{purchase_receipt}/pdf" -->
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



$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsPdf(
    company: 'ec04bc68-780d-4545-938e-655569b425e4',
    purchaseReceipt: 'b0f88f7a-11e6-40d7-ad57-4fa345a2e73c',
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
| `purchaseReceipt`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the purchase receipt.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `download`                                                                                                                                                                                                                                                                                                                                                                   | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `1` to get the PDF as an attachment (`Content-Disposition: attachment`) instead of inline.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsPdfResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsPdfResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PurchaseReceiptsFindByExternalId

Look up a single purchase receipt by its `external_id` (sent in the JSON body), the integration key that maps it to a record in a third-party system (ERP/CRM/e-commerce). It is a read-only `POST`: nothing is created or changed. Returns the matching receipt or 404 `resource_not_found` if none uses that external_id within your company.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.find_by_external_id" method="post" path="/companies/{company}/purchase-receipts/find-by-external-id" example="factuarea_version_invalid_format" -->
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

$body = new Components\FindPurchaseReceiptByExternalIdV1Request(
    externalId: '<id>',
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsFindByExternalId(
    company: '0ecd98c7-2356-4fac-b9ca-36ecc053e9a2',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.find_by_external_id" method="post" path="/companies/{company}/purchase-receipts/find-by-external-id" example="parameter_unknown" -->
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

$body = new Components\FindPurchaseReceiptByExternalIdV1Request(
    externalId: '<id>',
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsFindByExternalId(
    company: '8ad837eb-f317-432e-9ce2-28fbf0c3d578',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.find_by_external_id" method="post" path="/companies/{company}/purchase-receipts/find-by-external-id" example="retired_active_profile_header" -->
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

$body = new Components\FindPurchaseReceiptByExternalIdV1Request(
    externalId: '<id>',
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsFindByExternalId(
    company: '8a38712c-b996-4209-8ec4-90d58cd45ceb',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.find_by_external_id" method="post" path="/companies/{company}/purchase-receipts/find-by-external-id" example="success" -->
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

$body = new Components\FindPurchaseReceiptByExternalIdV1Request(
    externalId: '<id>',
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsFindByExternalId(
    company: '187c132b-437c-4e3a-9c38-2fa37429a3fc',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.find_by_external_id" method="post" path="/companies/{company}/purchase-receipts/find-by-external-id" example="unsupported_api_version" -->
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

$body = new Components\FindPurchaseReceiptByExternalIdV1Request(
    externalId: '<id>',
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsFindByExternalId(
    company: '6ddd7662-d882-4dc5-876d-c490fe355306',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\FindPurchaseReceiptByExternalIdV1Request](../../Models/Components/FindPurchaseReceiptByExternalIdV1Request.md)                                                                                                                                                                                                                                                   | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsFindByExternalIdResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsFindByExternalIdResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseReceiptsItpSummary

Return the monthly summary of the estimated ITP (transfer tax) of the purchase receipts: how many were issued and not voided in `month` (`YYYY-MM`), their total and the estimated ITP.
- `monthly_aggregate_eligible` flags a month above 100 purchases with every one at 1,000 EUR or less, and `regional_regime` the Andalusian (model 601) and Canary monthly regimes.
- It is only an estimate: Factuarea files nothing, and the self-assessment (model 600) is filed by your company.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.itp_summary" method="get" path="/companies/{company}/purchase-receipts/itp-summary" example="success" -->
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



$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsItpSummary(
    company: 'cc530b3f-76cf-464a-b6f7-0101b590235e',
    month: '<value>',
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
| `month`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Month to summarize, as `YYYY-MM` (for example `2026-12`). A month without its leading zero, or outside `01` to `12`, returns 422 `invalid_param_value`.                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsItpSummaryResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsItpSummaryResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseReceiptsIssue

Issue a draft purchase receipt. IRREVERSIBLE: it requires an `Idempotency-Key`.
- In one step it takes the next number of the series the draft chose (`series_id`) or, if none, of the default series, freezes the seller and your company data, estimates the ITP and creates the matching expense. If any step fails nothing is issued and no number is consumed.
- It needs at least one line, the identity of the seller checked and the declaration of private individual: 422 `seller_identity_not_verified` or `document_has_no_lines`. A chosen series archived since returns 422 on `series_id`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.issue" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/issue" example="success" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsIssueRequest(
    company: '4bd25db7-cecb-47a5-8ccb-af14e64ed273',
    purchaseReceipt: 'eba7a579-0daf-472b-bc8c-2b0ccb035cca',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsIssue(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1PurchaseReceiptsIssueRequest](../../Models/Operations/PublicApiV1PurchaseReceiptsIssueRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsIssueResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsIssueResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PurchaseReceiptsSign

Capture the signature of the `seller` or of the `company` on a draft or issued purchase receipt, from a PNG or JPEG image sent as base64 (up to 512 KB once decoded).
- A new signature of the same role replaces the previous one. The image is stored privately and printed on the PDF; it is never returned.
- An SVG or an unreadable image returns 422 `invalid_param_value` on `signature`; a voided receipt returns 422 `invalid_status_transition`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.sign" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/sign" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsSignRequest(
    company: '6b9977ea-8559-4894-9caa-d4423f7ff46f',
    purchaseReceipt: '2a403573-ff44-4f6f-a690-6b5e2a1c5319',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SignPurchaseReceiptV1Request(
        role: Components\SignPurchaseReceiptV1RequestRole::Company,
        signerName: '<value>',
        signature: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsSign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.sign" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/sign" example="parameter_unknown" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsSignRequest(
    company: 'c49c66a5-a561-4e82-833c-592972ee9283',
    purchaseReceipt: 'fc672459-3501-4f82-830e-f87e1971fd9b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SignPurchaseReceiptV1Request(
        role: Components\SignPurchaseReceiptV1RequestRole::Company,
        signerName: '<value>',
        signature: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsSign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.sign" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/sign" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsSignRequest(
    company: 'ade4dd87-558b-4681-91b7-0092d32f361b',
    purchaseReceipt: 'dba936ef-d615-4200-94fe-cf5ac34a6e82',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SignPurchaseReceiptV1Request(
        role: Components\SignPurchaseReceiptV1RequestRole::Company,
        signerName: '<value>',
        signature: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsSign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.sign" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/sign" example="success" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsSignRequest(
    company: '499294d7-34d0-4312-a54d-c7010148ec9c',
    purchaseReceipt: 'f2cfac42-bd97-4eb4-9b7e-c8607645bad4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SignPurchaseReceiptV1Request(
        role: Components\SignPurchaseReceiptV1RequestRole::Company,
        signerName: '<value>',
        signature: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsSign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.sign" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/sign" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsSignRequest(
    company: '7d9dd8e3-84ec-45c9-bd29-47ab5aa25293',
    purchaseReceipt: '8e727156-25a3-42d9-b0e3-9238ea8048fc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SignPurchaseReceiptV1Request(
        role: Components\SignPurchaseReceiptV1RequestRole::Company,
        signerName: '<value>',
        signature: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsSign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1PurchaseReceiptsSignRequest](../../Models/Operations/PublicApiV1PurchaseReceiptsSignRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsSignResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsSignResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 402, 403, 404, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PurchaseReceiptsVoid

Void an issued purchase receipt. IRREVERSIBLE: it requires an `Idempotency-Key`.
- The receipt keeps its number and is marked as voided, and its expense is cancelled. A `reason` is required.
- If that expense has a bank payment in progress it returns 422 `business_rule_violation` (`expense_payment_in_progress`); if its quarter is already filed, 422 `purchase_invoice_fiscal_period_filed`. Nothing changes. A draft returns 422 `invalid_status_transition`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.void" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/void" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsVoidRequest(
    company: '78f4c94e-79c6-436f-a567-1c0f26341d26',
    purchaseReceipt: 'b9b681e7-9ebe-4918-a399-2c30c2b23886',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VoidPurchaseReceiptV1Request(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsVoid(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.void" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/void" example="parameter_unknown" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsVoidRequest(
    company: '89975b84-66b3-45e5-b68d-cf0b2f6dc774',
    purchaseReceipt: '818f5af0-fde7-4770-8632-38e8c728a59d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VoidPurchaseReceiptV1Request(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsVoid(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.void" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/void" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsVoidRequest(
    company: '3f939931-1df5-4437-bff0-a216b4504832',
    purchaseReceipt: 'b1aa26bd-11ae-46d4-b5cf-ace711a3c465',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VoidPurchaseReceiptV1Request(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsVoid(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.void" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/void" example="success" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsVoidRequest(
    company: '20ba594d-4286-4d63-9971-23eea1972c85',
    purchaseReceipt: 'fdbc07ff-d7fa-414b-b337-37b493d84d04',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VoidPurchaseReceiptV1Request(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsVoid(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_receipts.void" method="post" path="/companies/{company}/purchase-receipts/{purchase_receipt}/void" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseReceiptsVoidRequest(
    company: 'cc6f7703-490d-406a-ad88-06d3067df66a',
    purchaseReceipt: '1498e6ba-e3eb-433d-a65d-02ac553517cf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VoidPurchaseReceiptV1Request(
        reason: '<value>',
    ),
);

$response = $sdk->purchaseReceipts->publicApiV1PurchaseReceiptsVoid(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1PurchaseReceiptsVoidRequest](../../Models/Operations/PublicApiV1PurchaseReceiptsVoidRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1PurchaseReceiptsVoidResponse](../../Models/Operations/PublicApiV1PurchaseReceiptsVoidResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
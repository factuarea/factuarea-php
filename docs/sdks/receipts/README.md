# PurchaseOrders.Receipts

## Overview

### Available Operations

* [publicApiV1PurchaseOrdersReceiptsList](#publicapiv1purchaseordersreceiptslist) - List the goods receipts of a purchase order
* [publicApiV1PurchaseOrdersReceiptsCreate](#publicapiv1purchaseordersreceiptscreate) - Register a goods receipt for a purchase order

## publicApiV1PurchaseOrdersReceiptsList

List the goods receipts registered against one purchase order, taking the order from the path, with cursor-based pagination and a filter by `status` so you can ask for the posted ones only. It returns exactly the same documents the goods receipt listing returns filtered by that order. It needs the READ scope of the GOODS RECEIPT, not the one of the purchase order: the module that gates receiving goods is the purchase order one, but the scope that authorizes this call is the scope of the receipt.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.list" method="get" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsListRequest(
    company: '54b0feca-03e2-4590-8c4e-32d529a79193',
    purchaseOrder: 'e658c8af-eaf1-4bde-aba1-078a32004963',
    sort: Operations\PublicApiV1PurchaseOrdersReceiptsListSort::MinusReceivedOn,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\PublicApiV1PurchaseOrdersReceiptsListRequest](../../Models/Operations/PublicApiV1PurchaseOrdersReceiptsListRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\PublicApiV1PurchaseOrdersReceiptsListResponse](../../Models/Operations/PublicApiV1PurchaseOrdersReceiptsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseOrdersReceiptsCreate

Register a goods receipt against the purchase order of the path, with the same effect, rules and response as the goods receipt resource; it is created and NOT posted, and `lines` may be empty.
- Optional `id` (UUID v7): repeated with this order it returns the receipt with 200; already used, 409 `resource_already_exists`.
- A line may declare goods NOT accepted and a `location_id`; rejecting more than ORDERED is 422 `goods_receipt_rejection_invalid`, accepting more than pending 422 `goods_receipt_exceeds_ordered_quantity`.
- Needs the WRITE scope of the GOODS RECEIPT.

### Example Usage: accepted_only

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="accepted_only" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: '65fe2056-db4b-4dcc-a8e3-b0055ef73b0f',
    purchaseOrder: '4e8d6450-fb54-40a2-920a-ad465ecdf451',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: 'df90f37e-fb71-4655-8858-1ddda3e1ae12',
    purchaseOrder: '1720a43e-3caa-44f8-aa5b-f800886ce34f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: 'e0b0e88c-f1d5-4d52-a18c-2a83887956d7',
    purchaseOrder: 'a5717588-758d-4442-88e7-66d0bd847d1f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: 'ad6c09cd-b7d7-4e53-891a-4b5ed5152bda',
    purchaseOrder: '7681bd1f-1252-470f-82bf-6b0284e8ce89',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: '736dfeef-2660-48da-9c9e-cbefac6fc496',
    purchaseOrder: '59822261-1ed3-4fb0-97d5-a97f3f9bc505',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: '51f8138b-fa82-4a88-acc2-552b5bfea482',
    purchaseOrder: 'b9a0cbb1-20c5-419b-9006-9373d9c9cab3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: 'a1966600-841c-4077-9ec6-347cbbd710f2',
    purchaseOrder: '0d3def44-d115-4e36-bdb6-689c1ffa98b1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: '77e7db8d-c3f4-4e13-964d-b6b91b500b24',
    purchaseOrder: '0a746cf6-9562-484a-9477-fcac652ae2ce',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: '2e865fe2-056d-4b4b-adcc-8e3b0055ef73',
    purchaseOrder: '0f84e8d6-450f-4b54-90a2-20aad465ecdf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: with_rejection

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.receipts.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/receipts" example="with_rejection" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest(
    company: 'c09cdb7d-7e53-491a-a4b5-ed5152bda076',
    purchaseOrder: '1bd1f125-270f-42bf-a6b0-284e8ce8912e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RegisterGoodsReceiptRequest(
        receivedOn: LocalDate::parse('2025-05-06'),
        lines: [],
    ),
);

$response = $sdk->purchaseOrders->receipts->publicApiV1PurchaseOrdersReceiptsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\PublicApiV1PurchaseOrdersReceiptsCreateRequest](../../Models/Operations/PublicApiV1PurchaseOrdersReceiptsCreateRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\PublicApiV1PurchaseOrdersReceiptsCreateResponse](../../Models/Operations/PublicApiV1PurchaseOrdersReceiptsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
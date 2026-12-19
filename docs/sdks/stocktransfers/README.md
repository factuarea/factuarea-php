# StockTransfers

## Overview

### Available Operations

* [publicApiV1StockTransfersCancel](#publicapiv1stocktransferscancel) - Cancel a stock transfer
* [publicApiV1StockTransfersCreate](#publicapiv1stocktransferscreate) - Create a stock transfer
* [publicApiV1StockTransfersList](#publicapiv1stocktransferslist) - List all stock transfers
* [publicApiV1StockTransfersDispatch](#publicapiv1stocktransfersdispatch) - Dispatch a stock transfer
* [publicApiV1StockTransfersPdf](#publicapiv1stocktransferspdf) - Download stock transfer note PDF
* [publicApiV1StockTransfersStatuses](#publicapiv1stocktransfersstatuses) - List stock transfer statuses
* [publicApiV1StockTransfersReceive](#publicapiv1stocktransfersreceive) - Receive a stock transfer
* [publicApiV1StockTransfersSend](#publicapiv1stocktransferssend) - Send a stock transfer note
* [publicApiV1StockTransfersShow](#publicapiv1stocktransfersshow) - Retrieve a stock transfer
* [publicApiV1StockTransfersUpdate](#publicapiv1stocktransfersupdate) - Update a stock transfer

## publicApiV1StockTransfersCancel

Cancel a stock transfer and return it as cancelled, with an optional `reason` (up to 500 characters) published as `cancel_reason` and in the `stock_transfer.cancelled` event.
- A draft or dispatched transfer can be cancelled; a received one returns 422 with the invalid-transition code.
- Cancelling a DISPATCHED transfer gives back to the origin what was dispatched and not received yet; what was received stays at the destination. A draft moves nothing.
- Irreversible (cancelled is terminal): requires an `Idempotency-Key` when the policy of your credential demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.cancel" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/cancel" -->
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

$request = new Operations\PublicApiV1StockTransfersCancelRequest(
    company: 'c9587866-5c9a-4723-aa0d-b43f12907063',
    stockTransfer: '17bab35b-489d-4da6-a5aa-8affb0adf50f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelStockTransferRequest(
        reason: 'La tienda de Barcelona recibió el material de otro proveedor.',
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCancel(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1StockTransfersCancelRequest](../../Models/Operations/PublicApiV1StockTransfersCancelRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1StockTransfersCancelResponse](../../Models/Operations/PublicApiV1StockTransfersCancelResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersCreate

Create a transfer of goods between two of your warehouses in `draft` status in ONE atomic step: header, optional planned transport (carrier, departure, arrival, load, tracking number) and up to 100 lines (article, variant, quantity with four decimals, locations and a note).
- The destination must be another warehouse of the same company and neither can be archived (422 `business_rule_violation`, subcode `warehouse_archived`); a rejected line creates nothing.
- The number is unique per company and is NOT fiscal: it consumes no series.
- Creating it moves no stock.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="api_key_expired" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '1f73af82-da6c-4f04-a690-b63746fe0abb',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="api_key_revoked" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '0e72330f-16ad-4595-a319-43765df4b5b3',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '1bcce32f-123f-458e-b4e2-33f693c95065',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="invalid_api_key" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: 'e6a75283-52e7-4a14-8572-f1e5536e0454',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="ip_not_allowed" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '1bdfa1d5-a080-4ca3-a215-6a2241caaf27',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="missing_api_key" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '4dc69a38-513c-494d-b08b-0d1a8762167a',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="retired_active_profile_header" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.create" method="post" path="/companies/{company}/stock-transfers" example="unsupported_api_version" -->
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

$body = new Components\CreateStockTransferRequest(
    originWarehouseId: 'b9b00013-cee5-47f4-9d05-6f020d470c49',
    destinationWarehouseId: '1bcce32f-123f-458e-b4e2-33f693c95065',
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersCreate(
    company: '68714771-a420-4333-ae82-897c12a25c48',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateStockTransferRequest](../../Models/Components/CreateStockTransferRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                              | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1StockTransfersCreateResponse](../../Models/Operations/PublicApiV1StockTransfersCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1StockTransfersList

List your stock transfers with cursor-based pagination. Filter by status, by origin or destination warehouse — both by their public id —, by number and by the dispatch and reception dates, search free text over the number and the notes, and sort by creation, number or dispatch date. A date filter given as a plain day covers that whole day. Each transfer comes back with its two warehouses, its moments and its lines, and each line with what it dispatches, what has been received and what is still pending, derived from those two.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.list" method="get" path="/companies/{company}/stock-transfers" -->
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

$request = new Operations\PublicApiV1StockTransfersListRequest(
    company: 'c1b2d52d-5e35-4d18-a421-4d6b84ad579b',
    sort: Operations\PublicApiV1StockTransfersListSort::MinusCreated,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1StockTransfersListRequest](../../Models/Operations/PublicApiV1StockTransfersListRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1StockTransfersListResponse](../../Models/Operations/PublicApiV1StockTransfersListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersDispatch

Dispatch a stock transfer: the goods leave the ORIGIN warehouse and stay in transit until received. It takes no body.
- An OUTGOING movement per line lowers the origin balance (tracked articles, stock management active); the goods count as in transit at the destination until received.
- A transfer with no lines, or already dispatched, returns 422.
- Irreversible: cancelling later gives back what was not received. Requires an `Idempotency-Key` when your credential's policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.dispatch" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/dispatch" -->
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



$response = $sdk->stockTransfers->publicApiV1StockTransfersDispatch(
    company: 'd4cf350c-babf-4dc1-b114-d0d25836d025',
    stockTransfer: '975a65a2-f5b0-44ad-a1ea-fecbea8a667c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `stockTransfer`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the stock transfer.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1StockTransfersDispatchResponse](../../Models/Operations/PublicApiV1StockTransfersDispatchResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersPdf

Download the note of a stock transfer as a PDF (`application/pdf`). `?download=1` serves it as an attachment, otherwise `inline`; `?copies=1..3` repeats the note in the same PDF, each copy on its own page.
The note carries both warehouses, the planned transport, the lines with their location, note and dispatched quantity, the received quantity once something has arrived, the weight and two signature blocks. No amounts: a transfer moves goods, not money.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.pdf" method="get" path="/companies/{company}/stock-transfers/{stock_transfer}/pdf" -->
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

$request = new Operations\PublicApiV1StockTransfersPdfRequest(
    company: '5cb992be-b209-40df-aa81-edf519b6317c',
    stockTransfer: '5ccb8a45-7445-4272-9c96-29558bbd3680',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersPdf(
    request: $request
);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\PublicApiV1StockTransfersPdfRequest](../../Models/Operations/PublicApiV1StockTransfersPdfRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\PublicApiV1StockTransfersPdfResponse](../../Models/Operations/PublicApiV1StockTransfersPdfResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersStatuses

Returns the closed catalog of stock transfer statuses with their public `value`, their localized `label` and what a transfer in each status still admits — whether it can be edited, dispatched, received or cancelled. Use it to populate filters and status pickers instead of hard-coding values. It contains the four statuses a transfer can reach — draft, dispatched, received and cancelled — and the last two are terminal and admit nothing. The catalog enumerates STATUSES and not transition targets: a transfer is born a draft, and no transition leads back to it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.statuses" method="get" path="/companies/{company}/stock-transfers/statuses" -->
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



$response = $sdk->stockTransfers->publicApiV1StockTransfersStatuses(
    company: 'e172408d-5201-4c96-a40b-6918e58257b3',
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
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StockTransfersStatusesResponse](../../Models/Operations/PublicApiV1StockTransfersStatusesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StockTransfersReceive

Receive a stock transfer in full or in part: per line, the quantity received and optionally the location it was put away in; unnamed lines receive nothing.
- Cumulative and validated whole: more than pending is 422 and records nothing; the transfer is received once every line is complete.
- Every reception, partial ones included, writes the INCOMING movement at the destination and lowers what is in transit; the location is informative (archived or of another warehouse: 422 `stock_transfer_location_invalid`).
- Irreversible: requires an `Idempotency-Key` when your credential policy demands it.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '8a6659e3-a8e2-4a30-9025-e1a92f3e570b',
    stockTransfer: 'f781501b-344a-4724-9ca1-e0c9ff2eb8b6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '7eb591ab-f981-406e-aba7-af4ea52861fa',
    stockTransfer: '0a3e6372-e859-40db-94d4-611e18fbac9f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: 'f0499819-5a4f-4206-b647-af5c58316344',
    stockTransfer: '68b87bc8-3356-465e-b7a5-a774cd3ad517',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '9d38fb81-b949-4366-a7e4-c28ded5d45b5',
    stockTransfer: 'b5f0db94-ada2-4a5a-a75f-6b0d00a7038e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '049fcb59-427a-47c9-a53c-1ad2a363e12d',
    stockTransfer: '3628aca3-989b-4ee7-b134-02e657c1d8d6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '04998195-a4f2-4066-947a-f5c58316344d',
    stockTransfer: '8b87bc83-3566-45e7-8a5a-774cd3ad517f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '58a3ad5b-732d-4454-bc77-c087aaa99f70',
    stockTransfer: '1053ba41-4db8-43a5-b041-d78ec044da04',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.receive" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/receive" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1StockTransfersReceiveRequest(
    company: '39d38fb8-1b94-4936-967e-4c28ded5d45b',
    stockTransfer: 'ab5f0db9-4ada-42a5-ba75-f6b0d00a7038',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveStockTransferRequest(
        lines: [
            new Components\ReceiveStockTransferRequestLine(
                stockTransferLineId: '0199aa00-0000-7000-8000-000000000001',
                quantity: '2.0000',
                destinationLocationId: '0199aa00-0000-7000-8000-000000000002',
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1StockTransfersReceiveRequest](../../Models/Operations/PublicApiV1StockTransfersReceiveRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1StockTransfersReceiveResponse](../../Models/Operations/PublicApiV1StockTransfersReceiveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersSend

Send the note of a stock transfer by email with the document attached; the answer is `202`, meaning the email was queued, never delivered.
- Body: `to` (REQUIRED here, a warehouse has no email), optional `cc`/`bcc`, and `subject`/`body` overrides; omitting `to` returns 422 with `param: to`; the language is not accepted.
- Irreversible: requires an `Idempotency-Key` when the policy of your credential demands it.
- A cancelled transfer returns 422 `stock_transfer_not_sendable`; a delivery failure returns 500 `send_failed`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: 'f5965590-127e-4280-ac2d-5061f203412c',
    stockTransfer: 'bed671e8-3831-4ec4-848b-f891c2c1ad32',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: 'ed2d7b38-765d-4d0e-9ac3-b747bebccbe5',
    stockTransfer: '471144d8-b270-4e0d-bf5b-2e9afa584479',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: 'b1de1b42-326e-45bb-b22c-986f6e7e6816',
    stockTransfer: '29228267-63b9-46cc-8662-273f743471f0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: '3da195ca-1b7f-4496-b83d-599e73218870',
    stockTransfer: 'a64cf535-9c01-4c22-9c3d-7826d6bf2629',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: 'bb3b9d39-ef2f-450c-ba5c-eee3db444b77',
    stockTransfer: '282efe84-17d8-49e7-80d0-3a5c351495e7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: '1de1b423-26e5-4bb2-82c9-86f6e7e6816c',
    stockTransfer: '92282676-3b96-4cc6-b622-73f743471f01',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: '14b0727e-252f-4383-9665-74a0749e2ca6',
    stockTransfer: 'fc8f5937-8373-4534-9b3e-dee7b48f3d0b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.send" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/send" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1StockTransfersSendRequest(
    company: 'f3da195c-a1b7-4f49-8683-d599e7321887',
    stockTransfer: 'da64cf53-59c0-41c2-a2c3-d7826d6bf262',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendStockTransferV1Request(
        to: [],
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1StockTransfersSendRequest](../../Models/Operations/PublicApiV1StockTransfersSendRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1StockTransfersSendResponse](../../Models/Operations/PublicApiV1StockTransfersSendResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersShow

Retrieve a stock transfer by its `id`, with its number, its status, its origin and destination warehouses, the moment it was dispatched, the moment it was fully received, its notes, its planned transport, its weight and its lines. A transfer that is still a draft carries neither moment, and one received in parts carries the dispatch moment only, because the reception moment is the one of the COMPLETE reception. A transfer of another company answers exactly like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.show" method="get" path="/companies/{company}/stock-transfers/{stock_transfer}" -->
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



$response = $sdk->stockTransfers->publicApiV1StockTransfersShow(
    company: 'c995162e-8d63-493b-8be6-286a6f1e9d3a',
    stockTransfer: 'a66b4907-0e96-4a35-9916-c408f64a7261',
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
| `stockTransfer`                                                                                                                                                                                                                                                                                                                                                              | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the stock transfer.                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StockTransfersShowResponse](../../Models/Operations/PublicApiV1StockTransfersShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StockTransfersUpdate

Update the header of a stock transfer: its notes and its planned transport (carrier, departure, arrival, load, tracking number). Partial: what you do not send keeps its value and `null` clears it.
- Notes and transport change while it is a draft; once dispatched only the tracking number and the planned arrival can (422 `stock_transfer_transport_locked`).
- The warehouses are frozen since creation (422 `stock_transfer_warehouses_frozen`).
- Returns the whole transfer.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.update" method="patch" path="/companies/{company}/stock-transfers/{stock_transfer}" -->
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

$request = new Operations\PublicApiV1StockTransfersUpdateRequest(
    company: '493c8cea-62a8-4ee8-861a-51b8cd9a80d4',
    stockTransfer: '4aaf7e38-a524-493b-a746-ec0253f67590',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateStockTransferRequest(
        transport: new Components\UpdateStockTransferRequestTransport(
            plannedArrivalOn: LocalDate::parse('2026-03-20'),
            trackingNumber: 'SEUR-48213977',
        ),
    ),
);

$response = $sdk->stockTransfers->publicApiV1StockTransfersUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1StockTransfersUpdateRequest](../../Models/Operations/PublicApiV1StockTransfersUpdateRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1StockTransfersUpdateResponse](../../Models/Operations/PublicApiV1StockTransfersUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
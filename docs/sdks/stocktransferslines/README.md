# StockTransfers.Lines

## Overview

### Available Operations

* [publicApiV1StockTransfersLinesCreate](#publicapiv1stocktransferslinescreate) - Add a line to a stock transfer
* [publicApiV1StockTransfersLinesList](#publicapiv1stocktransferslineslist) - List the lines of a stock transfer
* [publicApiV1StockTransfersLinesDelete](#publicapiv1stocktransferslinesdelete) - Remove a line from a stock transfer
* [publicApiV1StockTransfersLinesUpdate](#publicapiv1stocktransferslinesupdate) - Update a line of a stock transfer

## publicApiV1StockTransfersLinesCreate

Add one line to a stock transfer without resending the ones it already has: the article, its variant when it has one, the quantity (four decimals) and an optional note. That quantity is the one the line will dispatch, and the quantity received starts at zero. Lines can only be added while the transfer is a DRAFT: once it has been dispatched the call is rejected as a business rule violation, with 422 and never 403. Returns the line that was created, with its public id. It is not published as irreversible, because a line added to a draft is removed again with its sibling operation.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: 'ace58610-c137-45c3-839d-f6e857c00781',
    stockTransfer: '43d955ec-a4e2-438a-8553-889b77481d81',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: '2cdb04e3-6871-4ef2-8e57-1dbfe4bb5dc6',
    stockTransfer: '7154e266-4e9d-4a62-b03b-9c58f6b84c0b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: 'fc70ef9e-561e-4796-a100-f82e2d8147f7',
    stockTransfer: 'f0d16f2e-47ee-4d0a-b785-b1cb60ae54eb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: '3a6b76b1-453c-4881-9300-091f9ffe3d4b',
    stockTransfer: '0293197d-8b84-4f53-bb3e-23b472e4b674',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: 'bd61ffe2-ee65-402d-b5b8-fae748fabead',
    stockTransfer: '08f4d1df-371e-46f7-9adc-b5fd8827b646',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: '0d16f2e4-7eed-40a7-885b-1cb60ae54ebc',
    stockTransfer: 'dbfb527d-392f-42f8-8475-e44476f3705e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
    stockTransfer: '1d671f5c-991e-4fbd-a159-12f0cf064ccd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.create" method="post" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesCreateRequest(
    company: '2dbfb527-d392-4f2f-b847-5e44476f3705',
    stockTransfer: '13a6b76b-1453-4c88-a130-0091f9ffe3d4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddStockTransferLineRequest(
        productId: '8430e05b-a6b0-4887-a143-e22cb5f403fd',
        quantity: 986.77,
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1StockTransfersLinesCreateRequest](../../Models/Operations/PublicApiV1StockTransfersLinesCreateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1StockTransfersLinesCreateResponse](../../Models/Operations/PublicApiV1StockTransfersLinesCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersLinesList

List the lines of a stock transfer, each one naming the article and its variant by their public id and carrying the three quantities: the one the line dispatches, the one received so far — accumulated over successive receptions — and the pending one, derived from the other two and never below zero. A transfer that has no lines yet answers with an empty list and not with an error. A transfer of another company answers as not found.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.list" method="get" path="/companies/{company}/stock-transfers/{stock_transfer}/lines" -->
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



$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesList(
    company: '538cee90-d81b-4532-822e-0349e76a3ddc',
    stockTransfer: '50914a2c-61e1-48ea-af20-1c04210cad37',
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

**[?Operations\PublicApiV1StockTransfersLinesListResponse](../../Models/Operations/PublicApiV1StockTransfersLinesListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StockTransfersLinesDelete

Remove one line from a stock transfer by its `id`. It only works while the transfer is a DRAFT — once dispatched the call is rejected as a business rule violation with 422. To change its quantity, location or note, update the line instead. Removing a line edits the transfer, it does not destroy it, so it is not published as irreversible. It returns no content.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.delete" method="delete" path="/companies/{company}/stock-transfers/{stock_transfer}/lines/{line}" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesDeleteRequest(
    company: 'c881978b-d5fe-4e80-932a-35d7ab3185e3',
    stockTransfer: '571f84ee-8f16-41aa-b42f-5d2f680233d3',
    line: '516ba2e5-1353-4143-ad99-923b44ad17ac',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesDelete(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1StockTransfersLinesDeleteRequest](../../Models/Operations/PublicApiV1StockTransfersLinesDeleteRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1StockTransfersLinesDeleteResponse](../../Models/Operations/PublicApiV1StockTransfersLinesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockTransfersLinesUpdate

Update one line of a stock transfer that is still a draft: its quantity, the origin location the goods leave from and its note. Send at least one; what you do not send keeps its value and `null` clears the location or the note.
- Changing the quantity clears the preparation mark of the line.
- Once dispatched the line cannot change (422).
- Returns the whole transfer, with its new weight.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.lines.update" method="patch" path="/companies/{company}/stock-transfers/{stock_transfer}/lines/{line}" -->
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

$request = new Operations\PublicApiV1StockTransfersLinesUpdateRequest(
    company: 'd3e9e0d8-7b9c-45c7-8064-41660bbaa797',
    stockTransfer: 'e664c3fa-c7e0-49b9-8fd9-a7fffae03e36',
    line: 'a4429a78-14d7-4d50-a1ca-67713ff2359d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateStockTransferLineRequest(
        quantity: 10,
        note: 'Solo caben 10 tableros en el palé.',
    ),
);

$response = $sdk->stockTransfers->lines->publicApiV1StockTransfersLinesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1StockTransfersLinesUpdateRequest](../../Models/Operations/PublicApiV1StockTransfersLinesUpdateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1StockTransfersLinesUpdateResponse](../../Models/Operations/PublicApiV1StockTransfersLinesUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
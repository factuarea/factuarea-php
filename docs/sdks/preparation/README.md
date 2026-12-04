# StockTransfers.Preparation

## Overview

### Available Operations

* [publicApiV1StockTransfersPreparationUpdate](#publicapiv1stocktransferspreparationupdate) - Save the preparation of a stock transfer

## publicApiV1StockTransfersPreparationUpdate

Save the quantity prepared for one or more lines of a stock transfer that is still a draft, before dispatching it; `0` clears the mark of a line.
- All or nothing: a quantity above the one of its line returns 422 `stock_transfer_prepared_exceeds_quantity`, and a line named twice in `lines`, 422 `stock_transfer_line_duplicated`; neither changes anything.
- Informative: dispatching does not require it, and lines you do not name keep their mark.
- Returns the whole transfer.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '1925c426-ec52-4166-9b70-822c2e096bd6',
    stockTransfer: 'bce793f6-e8dd-450c-855b-f56daac8e9a8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '0e76e4fa-e1b4-4586-9422-8a352cb7ba8d',
    stockTransfer: 'dd750ce8-5e02-4d45-b2b7-f4fbd99c2781',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: 'af97b27a-d562-46f4-9307-e0862d9727c1',
    stockTransfer: 'f0757a69-28c3-477b-8475-7695c3c9ed4a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '8df328e5-72e4-4cef-af9a-caaf8a68fe03',
    stockTransfer: 'e67a047e-6f80-40fd-a2b8-76fb8fb0755e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '8efe51fd-89c4-4373-95b0-ac5b20f7f793',
    stockTransfer: 'd7580f0a-e10a-4042-9e58-29c8b47d1213',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '57a6928c-377b-4475-8769-5c3c9ed4a299',
    stockTransfer: 'd25671ab-6e4b-4737-9784-a5be2954aca7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: 'd0db3cbd-c7c0-4f6c-876d-90dfbed661c1',
    stockTransfer: '42224773-315c-410d-9508-8efd2aba85fa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_transfers.preparation.update" method="put" path="/companies/{company}/stock-transfers/{stock_transfer}/preparation" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1StockTransfersPreparationUpdateRequest(
    company: '990d2567-1ab6-4e4b-b737-784a5be2954a',
    stockTransfer: 'a758df32-8e57-42e4-bcef-f9acaaf8a68f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SaveStockTransferPreparationRequest(
        lines: [
            new Components\SaveStockTransferPreparationRequestLine(
                lineId: '0db3cbdc-7c0f-46c7-96d9-0dfbed661c12',
                preparedQuantity: 1730.96,
            ),
        ],
    ),
);

$response = $sdk->stockTransfers->preparation->publicApiV1StockTransfersPreparationUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                    | Type                                                                                                                                         | Required                                                                                                                                     | Description                                                                                                                                  |
| -------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                   | [Operations\PublicApiV1StockTransfersPreparationUpdateRequest](../../Models/Operations/PublicApiV1StockTransfersPreparationUpdateRequest.md) | :heavy_check_mark:                                                                                                                           | The request object to use for the request.                                                                                                   |

### Response

**[?Operations\PublicApiV1StockTransfersPreparationUpdateResponse](../../Models/Operations/PublicApiV1StockTransfersPreparationUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
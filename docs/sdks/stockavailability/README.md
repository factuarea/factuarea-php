# StockAvailability

## Overview

### Available Operations

* [publicApiV1StockAvailabilityBatch](#publicapiv1stockavailabilitybatch) - Retrieve stock availability in batch
* [publicApiV1StockAvailabilityList](#publicapiv1stockavailabilitylist) - List stock availability
* [publicApiV1StockAvailabilityShow](#publicapiv1stockavailabilityshow) - Retrieve the stock availability of an article

## publicApiV1StockAvailabilityBatch

Ask for the availability of up to 100 articles in one request; a read sent as POST because the list goes in the body.
- Each reference is a public id or code; send each once (repeats are rejected).
- Returns ONE row per reference sent, in order; an unresolved one comes back marked not found with its reason without aborting the rest.
- Nothing is created or modified and no idempotency key is needed.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.batch" method="post" path="/companies/{company}/stock-availability/batch" example="api_key_expired" -->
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

$body = new Components\BatchStockAvailabilityRequest(
    references: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityBatch(
    company: '2a7771df-7c6e-4e29-b1b3-b35efd4d0111',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.batch" method="post" path="/companies/{company}/stock-availability/batch" example="api_key_revoked" -->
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

$body = new Components\BatchStockAvailabilityRequest(
    references: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityBatch(
    company: '7c686e89-f477-4388-9dc9-67dc5a40d086',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.batch" method="post" path="/companies/{company}/stock-availability/batch" example="invalid_api_key" -->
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

$body = new Components\BatchStockAvailabilityRequest(
    references: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityBatch(
    company: 'd0c39947-046c-4113-b36c-d7275c023faa',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.batch" method="post" path="/companies/{company}/stock-availability/batch" example="ip_not_allowed" -->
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

$body = new Components\BatchStockAvailabilityRequest(
    references: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityBatch(
    company: '2067e955-5780-4e46-8280-a33c551272de',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.batch" method="post" path="/companies/{company}/stock-availability/batch" example="missing_api_key" -->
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

$body = new Components\BatchStockAvailabilityRequest(
    references: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityBatch(
    company: '09a707b5-07dd-4c71-86d9-19da5db28beb',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\BatchStockAvailabilityRequest](../../Models/Components/BatchStockAvailabilityRequest.md)                                                                                                                                                                                                                                                                         | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StockAvailabilityBatchResponse](../../Models/Operations/PublicApiV1StockAvailabilityBatchResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockAvailabilityList

List article availability with cursor-based pagination: physical balance, quantity committed by live reservations, resulting available balance and the breakdown per warehouse.
- Filter by warehouse, variant and availability threshold; sort by available quantity or article code.
- An article that does not manage stock travels marked as such WITHOUT an availability figure; availability can be negative and is not clipped to zero.
- Expired reservations commit nothing.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.list" method="get" path="/companies/{company}/stock-availability" -->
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

$request = new Operations\PublicApiV1StockAvailabilityListRequest(
    company: 'e6ce0a6b-25d9-4161-8845-d84e283dfa1a',
    sort: Operations\PublicApiV1StockAvailabilityListSort::MinusAvailableTotal,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1StockAvailabilityListRequest](../../Models/Operations/PublicApiV1StockAvailabilityListRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1StockAvailabilityListResponse](../../Models/Operations/PublicApiV1StockAvailabilityListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1StockAvailabilityShow

Retrieve the availability of one article by its `id`: the physical balance, the quantity committed by live reservations, the available balance that results, the breakdown per warehouse and the moment the figure was calculated. It can be narrowed to one variant and to one warehouse. Quantities carry four decimal places and travel as strings, so nothing is lost to rounding. An article of another company answers exactly like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_availability.show" method="get" path="/companies/{company}/stock-availability/{product}" -->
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

$request = new Operations\PublicApiV1StockAvailabilityShowRequest(
    company: '1ebd189f-8590-4a64-8efa-0e131d1a8374',
    product: '3b5fde3e-4ed5-449a-b4f9-da78b9e91a84',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockAvailability->publicApiV1StockAvailabilityShow(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1StockAvailabilityShowRequest](../../Models/Operations/PublicApiV1StockAvailabilityShowRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1StockAvailabilityShowResponse](../../Models/Operations/PublicApiV1StockAvailabilityShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# SalesOrders.Lines

## Overview

### Available Operations

* [publicApiV1SalesOrdersLinesCreate](#publicapiv1salesorderslinescreate) - Add a line to a sales order
* [publicApiV1SalesOrdersLinesList](#publicapiv1salesorderslineslist) - List the lines of a sales order
* [publicApiV1SalesOrdersLinesDelete](#publicapiv1salesorderslinesdelete) - Delete a line of a sales order
* [publicApiV1SalesOrdersLinesUpdate](#publicapiv1salesorderslinesupdate) - Update a line of a sales order

## publicApiV1SalesOrdersLinesCreate

Add a single line to a sales order (subject, quantity, unit price, discount and taxes, with an optional product, warehouse and catalog selection) without resending the other lines.
- The catalog selection (variant, presentation, configuration and options) is accepted as the order publishes it.
- Only a draft admits it: otherwise it is 422 `sales_order_not_editable` with `param` `lines` and `subcode` `section_locked`.
- A web shop draft awaiting payment does not change its lines: 422 `sales_order_awaiting_payment`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: '5d131681-b6d2-44e8-80cc-1bcd80e03ca5',
    salesOrder: 'ffc8cb74-6d63-422c-9c81-8611e4bf1f4b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: '088082c7-13c7-4e43-86ba-ce0d8fe747c1',
    salesOrder: '925cd159-1de2-4d21-bbdb-b0deeb58376e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: 'ade78fab-9aac-4edb-82c8-c5a1c733564b',
    salesOrder: '1bc0e7d0-5bf5-47d1-8656-7ed0ef0f6099',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: '34fc5652-8228-4002-a9c7-62664fbd4358',
    salesOrder: 'bee74b89-b211-4be4-a58f-d6868663da0d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: '04883e38-b1c8-4d72-99e9-14216a70abcd',
    salesOrder: '55e3c780-0cb8-42ef-89ec-acf46af97048',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: 'fab9aace-db2c-48c5-ba1c-733564b31bc0',
    salesOrder: '7d05bf57-d165-467e-8d0e-f0f60991a217',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: '6d088626-935d-47ae-92a4-056c093a5107',
    salesOrder: '1401846e-0759-4b75-b3bf-c85245cd6561',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.create" method="post" path="/companies/{company}/sales-orders/{sales_order}/lines" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesCreateRequest(
    company: 'a217334f-c565-4282-b280-029c762664fb',
    salesOrder: '4358abee-74b8-49b2-811b-e458fd686866',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddSalesOrderLineRequest(
        quantity: 3889.9,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersLinesCreateRequest](../../Models/Operations/PublicApiV1SalesOrdersLinesCreateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersLinesCreateResponse](../../Models/Operations/PublicApiV1SalesOrdersLinesCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersLinesList

List the lines of a sales order with, for each one, the quantity ordered, served, invoiced and returned, the pending quantity derived from them, and the consumption trace: which document took each quantity, its public id, the concept and how much. It is the call that answers, in one round trip, what is left to serve and where the rest went.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.list" method="get" path="/companies/{company}/sales-orders/{sales_order}/lines" -->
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



$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesList(
    company: 'd7362269-c582-4d1e-a8c0-dde7e37a05b0',
    salesOrder: 'fd092c09-f5e5-4e2a-b88d-46e60c5f59da',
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
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersLinesListResponse](../../Models/Operations/PublicApiV1SalesOrdersLinesListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersLinesDelete

Delete one line of a sales order by its `id`; the order stays where it was.
- A line already served, invoiced or returned cannot be deleted (422 `sales_order_line_already_served`).
- Only a draft admits it: otherwise it is 422 `sales_order_not_editable` with `param` `lines` and `subcode` `section_locked`.
- A web shop draft awaiting payment does not change its lines: 422 `sales_order_awaiting_payment`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.delete" method="delete" path="/companies/{company}/sales-orders/{sales_order}/lines/{line}" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesDeleteRequest(
    company: 'd9e62eef-c652-4644-9d70-debe477a5554',
    salesOrder: '04087c75-9c17-411c-8be5-89900d4cb496',
    line: 'd9ffe340-cf9c-4f5d-b1d7-62c97f811f7e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersLinesDeleteRequest](../../Models/Operations/PublicApiV1SalesOrdersLinesDeleteRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersLinesDeleteResponse](../../Models/Operations/PublicApiV1SalesOrdersLinesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersLinesUpdate

Partially update one line of a sales order by its `id`; the other lines are untouched, and a line read and sent back unchanged keeps its catalog selection.
- The quantity never drops below what the line has served, invoiced or returned (422 `sales_order_line_already_served`).
- Only a draft admits it: otherwise it is 422 `sales_order_not_editable` with `param` `lines` and `subcode` `section_locked`.
- A web shop draft awaiting payment does not change its lines: 422 `sales_order_awaiting_payment`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.lines.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/lines/{line}" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinesUpdateRequest(
    company: '2b161a71-bd73-44be-be05-892208d7f5eb',
    salesOrder: '2bde69f9-4356-460b-9480-e6edecb478c9',
    line: 'c80fb7ef-58c5-470a-a4b7-5a68bc55969a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderLineRequest(
        quantity: 14,
        discount: 5,
    ),
);

$response = $sdk->salesOrders->lines->publicApiV1SalesOrdersLinesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersLinesUpdateRequest](../../Models/Operations/PublicApiV1SalesOrdersLinesUpdateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersLinesUpdateResponse](../../Models/Operations/PublicApiV1SalesOrdersLinesUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
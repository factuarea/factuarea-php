# SalesOrders.PublicLink

## Overview

### Available Operations

* [publicApiV1SalesOrdersPublicLinkGet](#publicapiv1salesorderspubliclinkget) - Retrieve a sales order public link
* [publicApiV1SalesOrdersPublicLinkUpdate](#publicapiv1salesorderspubliclinkupdate) - Update a sales order public link

## publicApiV1SalesOrdersPublicLinkGet

Return the state of the public link of a sales order: `state` (`never_activated`, `active` or `revoked`), `url` (absolute, ready to send to the buyer; `null` unless `state` is `active`), `enabled` (`true` only when `state` is `active`), `expires_at` (set by the server, bounded by the plan), `max_days` (the plan cap when extending it) and its visits, `views_count` and `last_viewed_at` (`null` if never opened). Revoking the link does not erase its visits. An order of another company answers 404 `sales_order_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.get" method="get" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="success" -->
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



$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkGet(
    company: '358717cc-dfe6-4447-878c-4ecd338a84e6',
    salesOrder: 'a8573101-25fd-45de-bfa0-ffe2ccb74c30',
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

**[?Operations\PublicApiV1SalesOrdersPublicLinkGetResponse](../../Models/Operations/PublicApiV1SalesOrdersPublicLinkGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersPublicLinkUpdate

Revoke, activate, extend or reset the public link of a sales order with `action` (`revoke`, `activate`, `extend` or `reset`) and, to extend, `extend_days`.
- Extending beyond the plan cap is 400 `parameter_invalid_range` with `subcode` `public_link_expires_at_exceeds_max_days` and `param` `extend_days`, naming the maximum.
- Returns the resulting state of the link with the same shape as the read, visits included.
- The expiry is set by the server and bounded by the plan; there is no link without expiry.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: '7fcefe72-20a8-450b-b515-a79ce083ec21',
    salesOrder: '15da1987-6f50-4c7c-be5a-7dbf8688e43b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: 'c8ccfd18-3e95-4cc0-95e3-4b781e58a6c0',
    salesOrder: 'dae071e4-b4f8-4016-a4d2-45183cfeadbb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: 'e23e3c66-9ffa-4d5c-9766-b4376222fa12',
    salesOrder: '7e343cef-cca2-4bfe-bbba-1d1b1b2e0e8c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: 'aa552fdf-9960-49a9-82e1-5d472033eed5',
    salesOrder: '9598158b-04a7-4074-9f2b-b5b987783b76',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: '95ccd2c3-2489-4222-b2de-abd9af6b17b0',
    salesOrder: '4264d77d-51bb-4c07-9492-9d72eb3f8d75',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: 'd7e27268-91a2-452c-b820-8a3d007928f5',
    salesOrder: '322dc37e-49fa-4dc8-9be7-e944946f70c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: '428f8e47-58fc-4984-b008-adfb5dc18eee',
    salesOrder: 'd793ae42-13cf-4828-9e12-4a8bdb1701f7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: '23e3c669-ffad-45c7-966b-4376222fa124',
    salesOrder: 'e343cefc-ca2b-4feb-aba1-d1b1b2e0e8cc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/public-link" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest(
    company: 'ad7e2726-891a-4252-9c82-08a3d007928f',
    salesOrder: 'f322dc37-e49f-4adc-88be-7e944946f70c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderPublicLinkRequest(
        action: Components\UpdateSalesOrderPublicLinkRequestAction::Activate,
    ),
);

$response = $sdk->salesOrders->publicLink->publicApiV1SalesOrdersPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1SalesOrdersPublicLinkUpdateRequest](../../Models/Operations/PublicApiV1SalesOrdersPublicLinkUpdateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1SalesOrdersPublicLinkUpdateResponse](../../Models/Operations/PublicApiV1SalesOrdersPublicLinkUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
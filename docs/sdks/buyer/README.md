# SalesOrders.Buyer

## Overview

### Available Operations

* [publicApiV1SalesOrdersBuyerUpdate](#publicapiv1salesordersbuyerupdate) - Update the buyer of a sales order

## publicApiV1SalesOrdersBuyerUpdate

Replace the buyer identity of a sales order (name, email, phone, optional tax id) or link it to a contact, without touching anything else.
- In a draft all of it changes. Once confirmed the identity is fixed: send it IDENTICAL with `business_contact_id` to link a real contact while something is pending to serve; another identity is 422 `sales_order_not_editable` (`param` `buyer`).
- A terminal order or one with nothing left to serve is 422 `sales_order_not_editable` (`param` `business_contact`).
- The generic buyer contact of a sales channel is never linked: 422 `contact_is_channel_holder`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: '7d74db1b-2cc6-4204-9b63-93f3add49595',
    salesOrder: 'c5daf9fc-a139-430f-a1d8-d84389d67c12',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: '87540902-382e-4d36-9dcc-f4d2b9f8bb17',
    salesOrder: '36b349f1-4f0c-4f26-9044-b36670ae5398',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: '804cf955-eb46-4dd0-bafe-9b58e622b761',
    salesOrder: 'c8d0efc7-b2a3-4b45-8850-91d41a0c236d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: '3c8eeedd-c2b9-40f8-8a1d-e2b98c39500b',
    salesOrder: '2cb501fc-94b5-4c44-ad5e-476ee3c5c6b2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: 'e217979f-380c-4eab-b659-9781da133c56',
    salesOrder: 'b035d9d1-8f21-4266-a9df-431ad297445c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: 'f955eb46-dd0a-4fe9-8b58-e622b761fc8d',
    salesOrder: 'efc7b2a3-b458-4509-a1d4-1a0c236d0a2a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: '3167b59a-5d8f-43ec-8bfa-44f0b4ac2878',
    salesOrder: 'e88fc32c-ea06-42a4-90ce-68bf9a2f79e7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.buyer.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}/buyer" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersBuyerUpdateRequest(
    company: 'a2a93c8e-eedd-4c2b-990f-8a1de2b98c39',
    salesOrder: '00b02cb5-01fc-494b-b5c4-4d5e476ee3c5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderBuyerRequest(
        buyerName: '<value>',
    ),
);

$response = $sdk->salesOrders->buyer->publicApiV1SalesOrdersBuyerUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersBuyerUpdateRequest](../../Models/Operations/PublicApiV1SalesOrdersBuyerUpdateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersBuyerUpdateResponse](../../Models/Operations/PublicApiV1SalesOrdersBuyerUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
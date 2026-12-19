# SalesOrders

## Overview

### Available Operations

* [publicApiV1SalesOrdersAssignPresentation](#publicapiv1salesordersassignpresentation) - Assign the sales-order visual template
* [publicApiV1SalesOrdersGetPresentation](#publicapiv1salesordersgetpresentation) - Get the sales-order presentation
* [publicApiV1SalesOrdersBulkCreate](#publicapiv1salesordersbulkcreate) - Bulk create sales orders
* [publicApiV1SalesOrdersBulkDelete](#publicapiv1salesordersbulkdelete) - Bulk delete sales orders
* [publicApiV1SalesOrdersBulkStatus](#publicapiv1salesordersbulkstatus) - Bulk change sales order status
* [publicApiV1SalesOrdersCancel](#publicapiv1salesorderscancel) - Cancel a sales order
* [publicApiV1SalesOrdersClose](#publicapiv1salesordersclose) - Close a sales order
* [publicApiV1SalesOrdersConfirm](#publicapiv1salesordersconfirm) - Confirm a sales order
* [publicApiV1SalesOrdersConvertToDeliveryNote](#publicapiv1salesordersconverttodeliverynote) - Convert a sales order to a delivery note
* [publicApiV1SalesOrdersConvertToDeliveryNotes](#publicapiv1salesordersconverttodeliverynotes) - Serve a sales order from several warehouses
* [publicApiV1SalesOrdersConvertToInvoice](#publicapiv1salesordersconverttoinvoice) - Convert a sales order to an invoice
* [publicApiV1SalesOrdersCreate](#publicapiv1salesorderscreate) - Create a sales order
* [publicApiV1SalesOrdersList](#publicapiv1salesorderslist) - List all sales orders
* [publicApiV1SalesOrdersDelete](#publicapiv1salesordersdelete) - Delete a sales order
* [publicApiV1SalesOrdersShow](#publicapiv1salesordersshow) - Retrieve a sales order
* [publicApiV1SalesOrdersUpdate](#publicapiv1salesordersupdate) - Update a sales order
* [publicApiV1SalesOrdersImportTemplate](#publicapiv1salesordersimporttemplate) - Download the sales order import template
* [publicApiV1SalesOrdersPdf](#publicapiv1salesorderspdf) - Download sales order PDF
* [publicApiV1SalesOrdersFindByExternalId](#publicapiv1salesordersfindbyexternalid) - Find a sales order by external id
* [publicApiV1SalesOrdersServingPlan](#publicapiv1salesordersservingplan) - Retrieve the serving plan of a sales order
* [publicApiV1SalesOrdersStats](#publicapiv1salesordersstats) - Retrieve sales order stats
* [publicApiV1SalesOrdersImport](#publicapiv1salesordersimport) - Import sales orders
* [publicApiV1SalesOrdersLinkContact](#publicapiv1salesorderslinkcontact) - Link a contact to a sales order
* [publicApiV1SalesOrdersListPresentations](#publicapiv1salesorderslistpresentations) - List retained sales-order presentations
* [publicApiV1SalesOrdersActivities](#publicapiv1salesordersactivities) - List sales order activity
* [publicApiV1SalesOrdersStatuses](#publicapiv1salesordersstatuses) - List sales order statuses
* [publicApiV1SalesOrdersPreviewImport](#publicapiv1salesorderspreviewimport) - Preview an import of sales orders
* [publicApiV1SalesOrdersPublicLinkRegenerate](#publicapiv1salesorderspubliclinkregenerate) - Regenerate sales order public link
* [publicApiV1SalesOrdersRevisePresentation](#publicapiv1salesordersrevisepresentation) - Create a sales-order presentation revision
* [publicApiV1SalesOrdersSend](#publicapiv1salesorderssend) - Send a sales order

## publicApiV1SalesOrdersAssignPresentation

Set an explicit tenant template or null inheritance without changing numbering, totals, references or the existing capture. The presentation is retained when the sales order is confirmed. Supply the visual selection version and/or the strong validator from this exact presentation URI. A successful replay preserves the original result; current actor authority is still required.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.assign_presentation" method="patch" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersAssignPresentationRequest(
    company: '3329b3be-57c9-42a2-801c-a1ecaf3f7a56',
    salesOrder: '717ef1a4-698d-42ed-b9b1-5278e39bb357',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignDocumentPresentationRequest(
        templateId: null,
        expectedVersion: 1,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersAssignPresentation(
    request: $request
);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: inherit

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.assign_presentation" method="patch" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="inherit" -->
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

$request = new Operations\PublicApiV1SalesOrdersAssignPresentationRequest(
    company: 'fb062712-548c-4833-8670-bd499bafa230',
    salesOrder: '990c1e21-efe8-4847-95c2-e7cac32f66fe',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignDocumentPresentationRequest(
        templateId: null,
        expectedVersion: 1,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersAssignPresentation(
    request: $request
);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.assign_presentation" method="patch" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersAssignPresentationRequest(
    company: '3329b3be-57c9-42a2-801c-a1ecaf3f7a56',
    salesOrder: '717ef1a4-698d-42ed-b9b1-5278e39bb357',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignDocumentPresentationRequest(
        templateId: null,
        expectedVersion: 1,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersAssignPresentation(
    request: $request
);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.assign_presentation" method="patch" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersAssignPresentationRequest(
    company: 'fb062712-548c-4833-8670-bd499bafa230',
    salesOrder: '990c1e21-efe8-4847-95c2-e7cac32f66fe',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignDocumentPresentationRequest(
        templateId: null,
        expectedVersion: 1,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersAssignPresentation(
    request: $request
);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.assign_presentation" method="patch" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersAssignPresentationRequest(
    company: '7800ebdc-8a9d-4e37-91fd-3cbd4ef722e3',
    salesOrder: '9fd2e5f6-1f19-49fb-a7c8-6a29dfdbb440',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignDocumentPresentationRequest(
        templateId: null,
        expectedVersion: 1,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersAssignPresentation(
    request: $request
);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1SalesOrdersAssignPresentationRequest](../../Models/Operations/PublicApiV1SalesOrdersAssignPresentationRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1SalesOrdersAssignPresentationResponse](../../Models/Operations/PublicApiV1SalesOrdersAssignPresentationResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 412, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500                                         | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1SalesOrdersGetPresentation

Inspect the current visual selection and retained capture independently. Returns a virtual state before the first visual action. Reads never initialize templates, capture, publish or render a PDF.

### Example Usage: retained_capture

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.get_presentation" method="get" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="retained_capture" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersGetPresentation(
    company: 'bbed11b6-ffbb-4a96-8228-b01681ad5bb4',
    salesOrder: '257e171a-c119-49c2-8178-b250847bfb86',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: series_candidate_requires_confirmation

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.get_presentation" method="get" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="series_candidate_requires_confirmation" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersGetPresentation(
    company: '0f4b9a1a-eab9-49bd-8147-9b70020388d7',
    salesOrder: '0b3258be-a076-4382-8816-b3015f9144bb',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->documentPresentationStateEnvelope !== null) {
    // handle response
}
```
### Example Usage: virtual_legacy_head

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.get_presentation" method="get" path="/companies/{company}/sales-orders/{sales_order}/presentation" example="virtual_legacy_head" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersGetPresentation(
    company: '652ddb5d-7652-41da-8b1e-17deeae8b723',
    salesOrder: '04dcad37-e2d8-43bb-b727-091965f7faee',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->documentPresentationStateEnvelope !== null) {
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

**[?Operations\PublicApiV1SalesOrdersGetPresentationResponse](../../Models/Operations/PublicApiV1SalesOrdersGetPresentationResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersBulkCreate

Create several sales orders in one request: a `sales_orders` array of up to 100 payloads, each identical to the single create body.
- Partial success: returns `total`, `successful`, `failed` and a `failures` list (`error_code` + Spanish `error_message`); the orders that go through are created.
- If the plan of the company caps the monthly number of sales orders, the cap applies to the batch: an exhausted cap rejects the whole call with 402, and a larger batch creates what fits.
- Supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="api_key_expired" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '716f6880-12b7-4e2c-8ef1-895eb9e9c01e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="api_key_revoked" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '877e2d21-4429-4660-991e-29f60caf3086',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="factuarea_version_invalid_format" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: 'c6a9cd9d-2d9b-438e-8961-8e783ca32daf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="invalid_api_key" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '85e2749e-cc7b-4627-b823-b9ac92dfc66e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="ip_not_allowed" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '187416c2-bdbe-408a-ad4d-aded77c76a66',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="missing_api_key" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '6a9cd9d2-d9b3-48e9-a618-e783ca32daf3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="retired_active_profile_header" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: 'a3d7e652-777e-48ad-9648-a7d5c77d1406',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_create" method="post" path="/companies/{company}/sales-orders/bulk-create" example="unsupported_api_version" -->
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

$body = new Components\BulkCreateSalesOrdersRequest(
    salesOrders: [
        new Components\BulkCreateSalesOrdersRequestSalesOrder(),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkCreate(
    company: '885e2749-ecc7-4b62-b782-3b9ac92dfc66',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\BulkCreateSalesOrdersRequest](../../Models/Components/BulkCreateSalesOrdersRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersBulkCreateResponse](../../Models/Operations/PublicApiV1SalesOrdersBulkCreateResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 402, 403, 404, 409, 422, 429 | application/json                       |
| Errors\Error                           | 500                                    | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |

## publicApiV1SalesOrdersBulkDelete

Delete several sales orders in a single request: an `ids` array of order ids, up to 100.
- Partial success: `total`, `successful`, `failed` and a `failures` list (`id` + `error_code` + Spanish `error_message`) for the ones that could not be deleted: they consumed a number, moved goods, or are web shop drafts awaiting payment (`sales_order_awaiting_payment`) or already paid.
- Irreversible: the deleted orders do not come back. Supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="api_key_expired" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: 'a3777584-5dee-47f6-9c31-fdf8a3115710',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="api_key_revoked" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: '02f7cbe8-1270-4657-a01c-ed06ec1a2c06',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="factuarea_version_invalid_format" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: 'fad11461-2684-48f5-97ea-38bf7001454a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="invalid_api_key" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: '8cd4d571-5e24-4afd-960b-253d4b2fe332',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="ip_not_allowed" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: '56563d3b-cb5b-4be1-a60e-27c68a2124a5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="missing_api_key" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: 'dc794eed-8b4d-467f-8fd9-ae6787c03b72',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="retired_active_profile_header" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: '8cfd80a3-ef5a-4a23-a6c6-06256836cf66',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_delete" method="post" path="/companies/{company}/sales-orders/bulk-delete" example="unsupported_api_version" -->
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

$body = new Components\BulkDeleteSalesOrdersRequest(
    ids: [
        'cfd80a3e-f5aa-4236-bc60-6256836cf668',
        'ad114612-6848-4f57-9ea3-8bf7001454a6',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkDelete(
    company: '4731bd0c-1ece-4fd5-80b3-787a4769c81b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\BulkDeleteSalesOrdersRequest](../../Models/Components/BulkDeleteSalesOrdersRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersBulkDeleteResponse](../../Models/Operations/PublicApiV1SalesOrdersBulkDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersBulkStatus

Move several sales orders to the same status: an `ids` array of order ids, up to 100, and `new_status` (`confirmed`, `cancelled` or `closed`).
- Partial success: `total`, `successful`, `failed` and a `failures` list (`id` + `error_code` + Spanish `error_message`), for instance `sales_order_awaiting_payment` (a web shop draft is confirmed by its payment) or `sales_order_has_invoices`.
- Irreversible: `confirmed` stamps a series number, and `cancelled` and `closed` are terminal. Supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="api_key_expired" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '6949c3d5-7397-4841-88d1-537bc1fc7da1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="api_key_revoked" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '4fd046e4-936c-41f9-bac1-0ec9602fc2d9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="factuarea_version_invalid_format" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '3a9e7144-6205-40c8-b66a-35a66d9e2238',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="invalid_api_key" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '1ab1be73-a077-40fd-ac46-552fa7223eb5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="ip_not_allowed" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: 'e703c44d-bf63-496b-825e-f5fde6cf6bcb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="missing_api_key" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '58ce36f9-80ce-42f3-91ba-381ca52d3acf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="retired_active_profile_header" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: 'c41ffa28-dd79-46fb-9335-9113330e8fb8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.bulk_status" method="post" path="/companies/{company}/sales-orders/bulk-status" example="unsupported_api_version" -->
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

$body = new Components\BulkStatusSalesOrdersRequest(
    ids: [
        '41ffa28d-d796-4fb3-8359-113330e8fb86',
        'a9e71446-2050-4c86-96a3-5a66d9e2238f',
        '361a303d-2424-43b6-85b6-4ee9c3caf3da',
    ],
    newStatus: Components\BulkStatusSalesOrdersRequestNewStatus::Closed,
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersBulkStatus(
    company: '7361a303-d242-443b-a65b-64ee9c3caf3d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\BulkStatusSalesOrdersRequest](../../Models/Components/BulkStatusSalesOrdersRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersBulkStatusResponse](../../Models/Operations/PublicApiV1SalesOrdersBulkStatusResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersCancel

Cancel a sales order. Optional body `reason` (up to 500 characters), published in `lifecycle.cancelled.reason` with who cancelled it and when.
- An order with a net invoiced amount (invoices minus their corrective invoices) is not cancelled: 422 `sales_order_has_invoices`; issue the corrective invoices first. `can_cancel` and `cancel_blocked_reason` say so beforehand.
- Irreversible: `cancelled` is terminal and no published operation brings it back.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.cancel" method="post" path="/companies/{company}/sales-orders/{sales_order}/cancel" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersCancelRequest(
    company: 'b2665aae-3796-4a6b-892f-240b0b1f8203',
    salesOrder: '04a74f95-d47e-495c-9d09-54cc85149c8c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCancel(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\PublicApiV1SalesOrdersCancelRequest](../../Models/Operations/PublicApiV1SalesOrdersCancelRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\PublicApiV1SalesOrdersCancelResponse](../../Models/Operations/PublicApiV1SalesOrdersCancelResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersClose

Close a sales order once nothing is left to serve for the first time nor to invoice against what was ordered; what was returned and not re-sent does not prevent it.
- With something still pending it is 422 with `subcode` `sales_order_not_closable` and nothing changes.
- Closing releases what was still reserved on the inventory. It takes no body.
- Irreversible: `closed` is terminal and no published operation reopens it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.close" method="post" path="/companies/{company}/sales-orders/{sales_order}/close" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersClose(
    company: '7d117698-d1e1-4fe8-9358-6bc4d087a5dd',
    salesOrder: '865c7c47-edf1-44ef-a38f-4645a5c99b3e',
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
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersCloseResponse](../../Models/Operations/PublicApiV1SalesOrdersCloseResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersConfirm

Confirm a draft sales order: it stamps the number of its series and the order becomes the reference against which goods are served, invoiced and returned.
- It takes no body: set the series with the partial update first; without one the default series for sales orders is used.
- A web shop draft is confirmed by its payment, never by hand: 422 `sales_order_awaiting_payment` (`can_confirm` says so beforehand).
- Irreversible: cancelling the order afterwards does not give the consumed number back.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.confirm" method="post" path="/companies/{company}/sales-orders/{sales_order}/confirm" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersConfirm(
    company: 'd56979d3-d044-463c-a177-4c7453bace8a',
    salesOrder: '20868c5c-f461-4b40-9e43-ecfac7419f71',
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
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersConfirmResponse](../../Models/Operations/PublicApiV1SalesOrdersConfirmResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersConvertToDeliveryNote

Generate a delivery note that SERVES a sales order: send `lines` to serve part of it, or omit them to serve all pending; more than pending is 422.
- It serves whatever was invoiced: an order invoiced when paid (web shop, connected store) is served without invoicing it again; the stock moves once.
- Nothing left to serve is 422 `sales_order_not_convertible`; a web shop or store buyer without contact goes to the channel generic buyer (`consignee_name`).
- Irreversible: quantities are consumed; the note is a draft. Needs delivery notes in the plan (else 403 `feature_not_available_in_plan`).

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '163f6828-c13d-4be8-854b-b1f16f7dc43d',
    salesOrder: 'f5215561-eb4f-490a-a782-4f51ed009ab3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '2be55b58-681c-43f4-b3bb-131a359a31c2',
    salesOrder: '07090b17-bb39-4545-9ad6-63948571e53d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: everything_pending

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="everything_pending" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '0520c613-bca1-47d1-9449-05ca542e0739',
    salesOrder: '21361215-df96-4804-9841-b9d4f6e0ebca',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        warehouseId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c10',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: 'b7140520-c613-4bca-817d-144905ca542e',
    salesOrder: '73942136-1215-4df9-b680-4841b9d4f6e0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '8c78d3d3-81b8-4370-8622-ab89a248fc0e',
    salesOrder: '1145d894-a3fa-4d12-9457-c1b4293bf2a8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '126eb337-ae3f-4de9-a55f-da3429459f96',
    salesOrder: 'e3e24e12-a0d1-4d12-80a8-7517801d5216',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: 'd0bcfec2-3805-4d3d-8b66-47346b4f1951',
    salesOrder: 'c1cadb35-2c7f-4183-a47f-63a273740255',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: partial_selection

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="partial_selection" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: 'a3b1a6a3-23aa-47eb-ba19-46f78ae0a782',
    salesOrder: 'eba124aa-983d-45a4-a514-7c4e7b1dfceb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e11' => 8,
            '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e12' => 2,
        ],
        targetSeriesId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8b40',
        warehouseId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c10',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: 'a3b1a6a3-23aa-47eb-ba19-46f78ae0a782',
    salesOrder: 'eba124aa-983d-45a4-a514-7c4e7b1dfceb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: '713c1adf-5f50-4d91-9187-284931b2b3f9',
    salesOrder: '1e5347af-dfe8-4912-807f-fcd6393e41b7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_note" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-note" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest(
    company: 'bca6f290-3eec-469e-b75c-487af15c2d5b',
    salesOrder: '2d599050-b58a-4413-af07-8bfc670bc99b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNoteRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteRequest](../../Models/Operations/PublicApiV1SalesOrdersConvertToDeliveryNoteRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1SalesOrdersConvertToDeliveryNoteResponse](../../Models/Operations/PublicApiV1SalesOrdersConvertToDeliveryNoteResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersConvertToDeliveryNotes

Serve a sales order from several warehouses at once: one delivery note per item of `groups` (`warehouse_id`, optional `series_id` and `lines` with order line id and quantity), all or none.
- Groups cannot repeat a warehouse and a line cannot exceed its pending quantity across groups: 422 with `param` `groups.N.lines.<id>` and `details`.
- Serving from another warehouse than the line one releases the reservation of the line.
- Irreversible: quantities are consumed and each note is born as a draft. Needs delivery notes in the plan (else 403 `feature_not_available_in_plan`).

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: '8f080e2c-cdec-428b-a86a-3f1a914e071e',
    salesOrder: '95eafe6b-616a-4c66-bf5d-29a23baf0613',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'cc863248-29c1-448a-beca-b4e5cdfa6156',
    salesOrder: '014608b0-ddb3-4778-81a7-cdaade2c2697',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: '4c07249f-49db-407f-9fbe-77d2e1756dc2',
    salesOrder: '09ebe35b-d9d4-4601-b372-ea6afac04163',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'b7b0aaac-daa8-47a6-aee3-34da6da4ea9c',
    salesOrder: 'e6b4377a-061c-4828-8c21-57b1ac8b3683',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: '45d02142-55ad-413c-a273-bef8b835639f',
    salesOrder: '39f32472-71fc-4e69-8633-bbf3458ff20f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: '6c006326-7418-44d6-b553-1486cb010118',
    salesOrder: 'e1e45519-80f8-4c7d-a49e-cad7564b7d63',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: one_group_with_series

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="one_group_with_series" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'c07249f4-9db0-47ff-8be7-7d2e1756dc27',
    salesOrder: '9ebe35bd-9d46-4013-a72e-a6afac04163d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [
            new Components\ConvertSalesOrderToDeliveryNotesRequestGroup(
                warehouseId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c10',
                seriesId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8b40',
                lines: [
                    '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e11' => '6',
                ],
            ),
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'a0e26b09-a3c5-487e-85eb-7c390bd15a9b',
    salesOrder: 'c2674ab8-eecd-4d86-baa9-7dfb26c65a1f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: '3b883ee1-d354-4634-86e2-04156792588a',
    salesOrder: 'c752eb49-1af8-4016-b554-830c4c1d17d4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: two_warehouses

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="two_warehouses" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'a0e26b09-a3c5-487e-85eb-7c390bd15a9b',
    salesOrder: 'c2674ab8-eecd-4d86-baa9-7dfb26c65a1f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [
            new Components\ConvertSalesOrderToDeliveryNotesRequestGroup(
                warehouseId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c10',
                lines: [
                    '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e11' => '4',
                    '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e12' => '2',
                ],
            ),
            new Components\ConvertSalesOrderToDeliveryNotesRequestGroup(
                warehouseId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8c11',
                lines: [
                    '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e11' => '2',
                ],
            ),
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_delivery_notes" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-delivery-notes" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest(
    company: 'a63b883e-e1d3-4546-a346-e20415679258',
    salesOrder: 'a1c752eb-491a-4f80-b165-54830c4c1d17',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToDeliveryNotesRequest(
        groups: [],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToDeliveryNotes(
    request: $request
);

if ($response->salesOrderDeliveryNoteBatch !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                        | Type                                                                                                                                             | Required                                                                                                                                         | Description                                                                                                                                      |
| ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                       | [Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesRequest](../../Models/Operations/PublicApiV1SalesOrdersConvertToDeliveryNotesRequest.md) | :heavy_check_mark:                                                                                                                               | The request object to use for the request.                                                                                                       |

### Response

**[?Operations\PublicApiV1SalesOrdersConvertToDeliveryNotesResponse](../../Models/Operations/PublicApiV1SalesOrdersConvertToDeliveryNotesResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersConvertToInvoice

Issue an invoice from a sales order: `lines` (order line id and quantity) bills part of it, omitted it bills everything pending; more than pending is 422 with `details`.
- `date` (today or earlier) dates the draft; issuing dates the invoice the day of issue and an earlier `date` becomes its `operation_on`.
- Delivery notes of different months are not mixed: 422 `invoice_spans_several_months`.
- A later issued invoice in the series: 422 `issue_date_before_series_last_issue_date`.
- Returns `{data: Invoice, meta: {requested_date}}`. Irreversible.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: 'd63dc7ff-bc58-4804-b04f-1bbde247bcc1',
    salesOrder: 'de953a96-474d-49b6-8816-554200b7ddfb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '73b65fe8-42f6-4d90-a34d-ffd849a42f80',
    salesOrder: '1b856a7f-bb7b-448a-928a-5a430debe155',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: everything_pending

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="everything_pending" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '2785a555-3678-4d7c-9906-5d9856452cfc',
    salesOrder: '1479c584-5848-48be-b83d-0442de413843',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        targetSeriesId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8b30',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '2785a555-3678-4d7c-9906-5d9856452cfc',
    salesOrder: '1479c584-5848-48be-b83d-0442de413843',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '7faa68a4-d833-4df2-adb2-07ae70291e80',
    salesOrder: '7523c40d-ca6d-41f4-a94c-51240ba76d3e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '5018b665-5561-4600-9d36-64e97f6a507f',
    salesOrder: 'bc28d3d2-7272-4019-ac7c-c5e4840ce460',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: issue_and_send

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="issue_and_send" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: 'f78bae0e-e4bf-4250-9a0a-b93990fb5a61',
    salesOrder: '2f3447eb-be39-416b-be64-c9d22c4a9a24',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        mode: Components\ConvertSalesOrderToInvoiceRequestMode::IssueAndSend,
        sendTo: 'billing@example.com',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '197f8383-f612-422f-8b24-79a520110b82',
    salesOrder: '465c36a5-36a3-4566-b15f-23521727f877',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: partial_selection

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="partial_selection" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '258c0f8c-72f9-49ea-9f5d-085cebb6a69a',
    salesOrder: '2e9afca4-4b38-43d6-b0cc-fa6398e41d3f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8e11' => 4,
        ],
        targetSeriesId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8b30',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '258c0f8c-72f9-49ea-9f5d-085cebb6a69a',
    salesOrder: '2e9afca4-4b38-43d6-b0cc-fa6398e41d3f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '2785a555-3678-4d7c-9906-5d9856452cfc',
    salesOrder: '1479c584-5848-48be-b83d-0442de413843',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: 'f78bae0e-e4bf-4250-9a0a-b93990fb5a61',
    salesOrder: '2f3447eb-be39-416b-be64-c9d22c4a9a24',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        lines: [
            '0199aa00-0000-7000-8000-000000000001' => '3.0000',
        ],
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: with_date_and_buyer_identity

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.convert_to_invoice" method="post" path="/companies/{company}/sales-orders/{sales_order}/convert-to-invoice" example="with_date_and_buyer_identity" -->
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

$request = new Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest(
    company: '258c0f8c-72f9-49ea-9f5d-085cebb6a69a',
    salesOrder: '2e9afca4-4b38-43d6-b0cc-fa6398e41d3f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConvertSalesOrderToInvoiceRequest(
        mode: Components\ConvertSalesOrderToInvoiceRequestMode::IssueAndSend,
        sendTo: 'facturas@talleresbermudez.example',
        date: LocalDate::parse('2026-03-31'),
        operationDate: LocalDate::parse('2026-03-28'),
        buyerTaxId: 'B41234568',
        billingAddress: new Components\ConvertSalesOrderToInvoiceRequestBillingAddress(
            line1: 'Carrer de Mallorca 401, 3r 2a',
            city: 'Barcelona',
            province: 'Barcelona',
            postalCode: '08013',
            country: 'ES',
        ),
        saveSendToContact: true,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersConvertToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1SalesOrdersConvertToInvoiceRequest](../../Models/Operations/PublicApiV1SalesOrdersConvertToInvoiceRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1SalesOrdersConvertToInvoiceResponse](../../Models/Operations/PublicApiV1SalesOrdersConvertToInvoiceResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersCreate

Create a sales order in `draft` status with its buyer, billing and shipping addresses and lines.
- `external_id` is your own reference, unique per company: a repeated one returns 409 naming the existing order.
- A draft has no number; it is stamped when you confirm. Lines report ordered, served, invoiced, returned and pending quantities.
- If the plan of the company caps the monthly number of sales orders, once the cap is reached this returns 402 and nothing is created.
- The generic buyer contact of a sales channel is never linked: 422 `contact_is_channel_holder`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="api_key_expired" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: '0f652476-f50b-44ff-bfdf-ff716d7316a1',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="api_key_revoked" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: '7c42cf5c-bb78-4216-8b81-f266de788f11',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: 'c6ba301c-e52b-446f-91e5-36b623f29516',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="invalid_api_key" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: '4cf527cb-7ec9-4668-b4a3-079cf60e41bc',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="ip_not_allowed" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: '8a05d611-70bc-4fe9-a5f0-d266a475b5ec',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="missing_api_key" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: '01ce52b4-6f1e-4536-bb62-3f295166a124',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="retired_active_profile_header" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: 'e4b98999-b889-41b6-9f71-ad237de446ae',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.create" method="post" path="/companies/{company}/sales-orders" example="unsupported_api_version" -->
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

$body = new Components\CreateSalesOrderRequest(
    channel: Components\CreateSalesOrderRequestChannel::Assistant,
    orderDate: LocalDate::parse('2024-11-16'),
    buyerName: '<value>',
    lines: [
        new Components\CreateSalesOrderRequestLine(
            quantity: 5743.7,
        ),
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersCreate(
    company: 'a124d4cf-527c-4b7e-bc96-684a3079cf60',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateSalesOrderRequest](../../Models/Components/CreateSalesOrderRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1SalesOrdersCreateResponse](../../Models/Operations/PublicApiV1SalesOrdersCreateResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 402, 403, 404, 409, 422, 429 | application/json                       |
| Errors\Error                           | 500                                    | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |

## publicApiV1SalesOrdersList

List your sales orders with cursor-based pagination, each with its lines and quantities, its `fulfilment` block, its `document_holder` and its `origin`.
- Filter by `status`, `channel`, `business_contact_id`, `series_id`, `warehouse_id`, `number`, `external_id`, `order_date` and `expected_delivery_date`.
- Narrow with `pending` (`deliver`, `invoice` or `invoiceable`) and `delivery` (`late` or `week`); search the number, the buyer name and the external reference.
- Sort by creation, number, expected delivery date or `buyer_name`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.list" method="get" path="/companies/{company}/sales-orders" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersListRequest(
    company: '63a75645-78fa-4836-b8e3-2d4b4edc9cc3',
    sort: Operations\PublicApiV1SalesOrdersListSort::MinusCreated,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\PublicApiV1SalesOrdersListRequest](../../Models/Operations/PublicApiV1SalesOrdersListRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersListResponse](../../Models/Operations/PublicApiV1SalesOrdersListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersDelete

Delete a sales order. Only an order that has not consumed a number and has nothing served, invoiced or returned can be deleted; anything else returns 422.
- A web shop draft awaiting payment is not deleted by hand: 422 `sales_order_awaiting_payment`.
- One whose payment is verified neither: 422 `sales_order_not_editable` (`subcode` `storefront_payment_verified`); retry its invoice or cancel it.
- Irreversible: the order does not come back.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.delete" method="delete" path="/companies/{company}/sales-orders/{sales_order}" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersDelete(
    company: '1b0852dc-a7c3-4855-b50e-8b88ff9d003d',
    salesOrder: '4f48ee7d-e0ab-4f52-bc08-f24eaf25a3d6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersDeleteResponse](../../Models/Operations/PublicApiV1SalesOrdersDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersShow

Retrieve a sales order by its `id`, with its buyer, its two addresses, its totals and its lines.
- `can_confirm`, `can_edit_lines`, `can_delete`, `can_cancel` and `cancel_blocked_reason` say which manual actions it admits now.
- `lifecycle` says who created, confirmed, cancelled (with its reason) and closed it, and when.
- An order of another company answers exactly like one that does not exist, so probing ids tells you nothing about them.

### Example Usage: marketing_consent_in_force

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.show" method="get" path="/companies/{company}/sales-orders/{sales_order}" example="marketing_consent_in_force" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersShow(
    company: '06c4851d-11f1-426a-ba53-b217dbb1e95d',
    salesOrder: '130502a9-60f1-489f-ac44-da7bfc731c7a',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.show" method="get" path="/companies/{company}/sales-orders/{sales_order}" example="success" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersShow(
    company: 'f9507bfc-8ef0-4b50-ac83-3aad65aa3fee',
    salesOrder: '72f034c8-52b3-4697-af36-a1afd1d1213d',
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

**[?Operations\PublicApiV1SalesOrdersShowResponse](../../Models/Operations/PublicApiV1SalesOrdersShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersUpdate

Partially update a sales order: only the fields present change; `lines` replaces the whole set (the line sub-resource touches one).
- A draft admits every change, `buyer_*`, `billing_*` and `shipping_*` included; a confirmed order, the contact, delivery date and warehouses while something is pending to serve, and notes until closed or cancelled.
- A locked section is 422 `sales_order_not_editable` (section in `param`); a web shop draft awaiting payment keeps its lines: 422 `sales_order_awaiting_payment`.
- A channel generic buyer contact is never linked: 422 `contact_is_channel_holder`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.update" method="patch" path="/companies/{company}/sales-orders/{sales_order}" -->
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

$request = new Operations\PublicApiV1SalesOrdersUpdateRequest(
    company: 'df163fab-62fa-4bb1-841e-23b79c770065',
    salesOrder: '8b07434f-aee6-4ae3-b137-f4c92055a9e9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateSalesOrderRequest(
        expectedDeliveryDate: LocalDate::parse('2026-03-24'),
        notes: 'El comprador pide entrega conjunta de las dos líneas.',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\PublicApiV1SalesOrdersUpdateRequest](../../Models/Operations/PublicApiV1SalesOrdersUpdateRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\PublicApiV1SalesOrdersUpdateResponse](../../Models/Operations/PublicApiV1SalesOrdersUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersImportTemplate

Download the template accepted by `POST /companies/{company}/sales-orders/import`, generated from the importer column descriptors. `?format=csv` (default) is a UTF-8 CSV with only the headers; `?format=xlsx` a workbook with the Data, Instructions, Examples and Allowed values sheets. It contains no company data. Requires `sales_orders:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import_template" method="get" path="/companies/{company}/sales-orders/import/template" example="template" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersImportTemplate(
    company: '704ff28d-8685-4750-a65c-8add50ae2d0e',
    format: Operations\PublicApiV1SalesOrdersImportTemplateFormat::Csv,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->res !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `format`                                                                                                                                                                                                                                                                                                                                                                     | [?Operations\PublicApiV1SalesOrdersImportTemplateFormat](../../Models/Operations/PublicApiV1SalesOrdersImportTemplateFormat.md)                                                                                                                                                                                                                                              | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Template format of the sales order import. `csv` (default) returns only the headers; `xlsx` returns a workbook with the Data, Instructions, Examples and Allowed values sheets.                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersImportTemplateResponse](../../Models/Operations/PublicApiV1SalesOrdersImportTemplateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersPdf

Download the PDF representation of a sales order. Returns the binary PDF stream (`application/pdf`). Pass `?download=1` for `Content-Disposition: attachment` (file download); otherwise it is served `inline`. The document is the order CONFIRMATION and not an invoice: the sales order is not a fiscal document, so the PDF carries no fiscal block and a draft is watermarked.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.pdf" method="get" path="/companies/{company}/sales-orders/{sales_order}/pdf" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersPdf(
    company: '86a90dff-3e23-4015-8f17-f685ab27e886',
    salesOrder: '88c02304-b717-482f-a3bb-71563a72711d',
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
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `download`                                                                                                                                                                                                                                                                                                                                                                   | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `1` to get the PDF as an attachment (`Content-Disposition: attachment`) instead of inline.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersPdfResponse](../../Models/Operations/PublicApiV1SalesOrdersPdfResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersFindByExternalId

Look up a sales order by the `external_id` you assigned when you created it, so your own system can reconcile without storing our ids. It is a read that travels as a POST because the identifier goes in the body: nothing is created and nothing is modified. An identifier that is not yours, or that belongs to another company, returns 404 `sales_order_not_found`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="api_key_expired" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '35ffdfae-ae93-436b-85e8-37818028e8b7',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="api_key_revoked" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: 'a3b49a9e-8d99-41d7-954b-36a174911972',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="factuarea_version_invalid_format" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '8bf56c8b-a663-4920-8062-77709edbd34b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="invalid_api_key" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '9d68d75b-0ef8-4cb5-982a-221358efc67b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="ip_not_allowed" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '9f7f94fd-91bb-4dfc-bc1d-b0ce5f4233e3',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="missing_api_key" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '6c8ba663-9200-4627-a770-9edbd34b3415',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="retired_active_profile_header" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '9af62e7a-2813-4dcd-8bf0-30f12846e4a7',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.find_by_external_id" method="post" path="/companies/{company}/sales-orders/find-by-external-id" example="unsupported_api_version" -->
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

$body = new Components\FindSalesOrderByExternalIdRequest(
    externalId: '<id>',
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersFindByExternalId(
    company: '41599d68-d75b-40ef-b8cb-582a221358ef',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\FindSalesOrderByExternalIdRequest](../../Models/Components/FindSalesOrderByExternalIdRequest.md)                                                                                                                                                                                                                                                                 | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersFindByExternalIdResponse](../../Models/Operations/PublicApiV1SalesOrdersFindByExternalIdResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersServingPlan

Return what serving and invoicing a sales order needs: per line, what is pending, the reservation, availability per warehouse, incoming purchases, suggested sources and a purchase suggestion; plus the holder of the delivery notes and `invoice_preview`.
- `invoice_lines`, `invoice_series_id`, `invoice_date` and `buyer_tax_id` simulate the invoice; nothing is reserved, numbered or written.
- `invoice_preview.type` is `F1`, `F2` or `blocked` with `blocked_reason` (`months` always present) and `pending_by_month`.
- A series not for invoices or of another company is 404 `series_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.serving_plan" method="get" path="/companies/{company}/sales-orders/{sales_order}/serving-plan" example="success" -->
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

$request = new Operations\PublicApiV1SalesOrdersServingPlanRequest(
    company: 'b162e99b-f4e9-4ec1-a108-57a1f75324a1',
    salesOrder: '2d2292f4-9788-446c-bb21-fe5ba41508bf',
    invoiceLines: [
        '0199aa00-0000-7000-8000-000000000001' => '3.0000',
    ],
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersServingPlan(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersServingPlanRequest](../../Models/Operations/PublicApiV1SalesOrdersServingPlanRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersServingPlanResponse](../../Models/Operations/PublicApiV1SalesOrdersServingPlanResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersStats

Aggregated KPIs for the authenticated company: total order count and amount, the count per status with the zeros included, the total quantity still pending to serve and how many orders still have something pending. Returned as `{ "data": SalesOrderStats }`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.stats" method="get" path="/companies/{company}/sales-orders/stats" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersStats(
    company: '81a0f57a-6d23-45ae-90b8-09db79701178',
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

**[?Operations\PublicApiV1SalesOrdersStatsResponse](../../Models/Operations/PublicApiV1SalesOrdersStatsResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersImport

Import sales orders from a file of up to 10 MB with a column `mapping`; invalid rows go to the error report, the batch goes on. Orders over the plan monthly limit fail per row (`sales_orders_monthly_limit_exceeded`), never 402.
- 201 when run in the request (up to 200 rows), 202 when queued; both return the `erp_import` and `Location`.
- Irreversible: requires `Idempotency-Key` (422 `idempotency_key_required`) and `sales_orders:write` (403 `insufficient_scope`).
- One import per company and entity at a time (409 `import_in_progress`); no row allowance left: 429 `import_row_quota_exceeded`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="api_key_expired" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '74d5bc20-1e71-47e0-a2b5-5cf32699e017',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="api_key_revoked" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '6247b8f7-9411-4916-b29c-01f3bab47dc1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="factuarea_version_invalid_format" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '362f07d1-4ec1-4356-af61-78592f36a26f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="invalid_api_key" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '0c26095a-3324-4bbc-908a-a3917f3ae7d3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="ip_not_allowed" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: 'a1860339-45c9-44b0-a47f-7261b88530f3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="missing_api_key" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '6b935a96-6dc9-4aea-b5b2-61251d815f42',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="retired_active_profile_header" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: 'eb49a443-69a3-4ee0-a308-50805c9242f9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.import" method="post" path="/companies/{company}/sales-orders/import" example="unsupported_api_version" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersImport(
    company: '1a177d63-e05c-440d-90e0-6b4d6b935a96',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportSalesOrdersV1Request](../../Models/Components/ImportSalesOrdersV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersImportResponse](../../Models/Operations/PublicApiV1SalesOrdersImportResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersLinkContact

Link a sales order to a contact record in one transaction, without changing the buyer identity on the order.
- `mode` `existing` links a customer contact of the company named in `business_contact_id`; `create` creates it from the order buyer (no tax id: an unregistered person) and forbids `business_contact_id`.
- `create` on an order with a contact is 422 `contact_already_linked`; a tax id already in the company is 409: link that contact with `existing`.
- A cancelled or fully served order is 422 `sales_order_not_editable`; a sales channel generic buyer is 422 `contact_is_channel_holder`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '6086992b-3dec-4113-ab27-927a4ec69565',
    salesOrder: '29759aef-736e-4b3a-8edc-766ac06c8125',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '2946fe3d-6b97-402a-961c-e970632d9a82',
    salesOrder: '150652c4-8096-45fb-acb5-3611687a19c8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: create_from_buyer

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="create_from_buyer" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '92168c1b-253a-4939-9561-40e3b58c8390',
    salesOrder: '9485a3ae-822d-4c35-8bb4-a8219c1aab7d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: existing_contact

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="existing_contact" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '6223862b-406a-4427-9fcf-d7745f28a77d',
    salesOrder: 'ba921bea-84e9-42cc-bc08-92cbbf1a0412',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Existing,
        businessContactId: '01931b3e-7c4a-7f2e-9a8b-3c5d6e7f8d21',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: 'b6999216-8c1b-4253-aa93-956140e3b58c',
    salesOrder: '39079485-a3ae-4822-adc3-5bb4a8219c1a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '4e0cc733-df54-4253-99cb-647406f92447',
    salesOrder: '2a7ab520-c6f5-4cd6-bca5-29b417b8ca1d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '07662fc3-0a7b-416f-b4f8-4453dc72997a',
    salesOrder: 'e8076c03-f364-4eb5-ae11-f34f6a96eb7c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: 'acd1c675-02c6-44d3-ae2f-00b447c8eede',
    salesOrder: 'f95232f3-0c43-4abc-bbc0-b4f7edd0d69b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: '6223862b-406a-4427-9fcf-d7745f28a77d',
    salesOrder: 'ba921bea-84e9-42cc-bc08-92cbbf1a0412',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.link_contact" method="post" path="/companies/{company}/sales-orders/{sales_order}/link-contact" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersLinkContactRequest(
    company: 'b7d29519-7c85-4fa9-9de7-cf4bb62d0dfe',
    salesOrder: 'f8a37d2d-5c1c-4909-9cd7-0e293ab51c27',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\LinkSalesOrderContactRequest(
        mode: Components\LinkSalesOrderContactRequestMode::Create,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersLinkContact(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1SalesOrdersLinkContactRequest](../../Models/Operations/PublicApiV1SalesOrdersLinkContactRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1SalesOrdersLinkContactResponse](../../Models/Operations/PublicApiV1SalesOrdersLinkContactResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SalesOrdersListPresentations

Return page-based capture history in descending number. Each summary retains its own purpose, format and availability; capture metadata does not prove prepared PDF bytes. Privacy-erased rows remain metadata tombstones.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.list_presentations" method="get" path="/companies/{company}/sales-orders/{sales_order}/presentation-history" example="retained_history" -->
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

$request = new Operations\PublicApiV1SalesOrdersListPresentationsRequest(
    company: 'b35ed888-f162-4f23-95a4-1e500d207284',
    salesOrder: '0b9bd3a4-6dc8-4050-a135-e2a2fdd22c3a',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersListPresentations(
    request: $request
);

if ($response->documentPresentationHistoryEnvelope !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\PublicApiV1SalesOrdersListPresentationsRequest](../../Models/Operations/PublicApiV1SalesOrdersListPresentationsRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\PublicApiV1SalesOrdersListPresentationsResponse](../../Models/Operations/PublicApiV1SalesOrdersListPresentationsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersActivities

Return the cursor-paginated activity of a sales order, newest first: its own events plus those of its delivery notes, invoices, returns and stock reservations.
- `metadata` of each type follows the `SalesOrderActivity` schema and never carries internal ids; deleted documents keep their number.
- `limit` 1 to 100 (default 25); `starting_after` takes the `next_cursor` of the previous page as is.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.activities" method="get" path="/companies/{company}/sales-orders/{sales_order}/activities" -->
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

$request = new Operations\PublicApiV1SalesOrdersActivitiesRequest(
    company: 'c22e478b-5d87-49fe-a00a-5c58d2a8579a',
    salesOrder: 'c1f32f39-1ad5-409b-bdf2-ca4e50ed398b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersActivities(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1SalesOrdersActivitiesRequest](../../Models/Operations/PublicApiV1SalesOrdersActivitiesRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1SalesOrdersActivitiesResponse](../../Models/Operations/PublicApiV1SalesOrdersActivitiesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersStatuses

Returns the closed catalog of sales order statuses with `value`, localized `label` and UI `color`, plus whether each status admits editing, deleting, invoicing (`can_convert`) or serving with a delivery note (`can_serve`).
- Use it to populate filters and pickers instead of hard-coding values.
- `invoiced` admits serving: an order invoiced when it was paid still has its goods in the warehouse.
- The statuses derived from served and invoiced quantities are reached by serving or invoicing, never requested directly.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.statuses" method="get" path="/companies/{company}/sales-orders/statuses" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersStatuses(
    company: '3a93d12b-46c2-4af4-b0d5-48b6eb5dc43a',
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

**[?Operations\PublicApiV1SalesOrdersStatusesResponse](../../Models/Operations/PublicApiV1SalesOrdersStatusesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SalesOrdersPreviewImport

Validate a file of sales orders (one or more rows per order) with a column `mapping` and report, without writing anything, exactly what the execution would do: rows to create, skipped rows and failed rows with `param`, `code` and Spanish `message`.
- Same rules as the application importer. Orders beyond the monthly sales-order limit of the plan fail per row with `sales_orders_monthly_limit_exceeded` and an empty `param`.
- CSV, TXT, XLSX, XLS or ODS up to 10 MB. Requires `sales_orders:write` (403 `insufficient_scope`).

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="api_key_expired" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '51549f23-8cf7-4900-ab5d-2a6436ab2cf0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="api_key_revoked" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '14d59d81-dff7-4128-92b0-a51ef924ad7c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '718291f1-1b05-4093-aef2-b940b3a44cc1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="invalid_api_key" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '2693b2c7-84f6-4a02-94b9-a9cf569e7c41',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="ip_not_allowed" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '1b3d4375-fd79-4d77-b917-dfe6cffe714d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="missing_api_key" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '9c83cbe0-a6ec-40c9-8622-19b678a9d525',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="retired_active_profile_header" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '8820ff9b-58e3-4285-9b6e-d7164e21488e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.preview_import" method="post" path="/companies/{company}/sales-orders/import/preview" example="unsupported_api_version" -->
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

$body = new Components\ImportSalesOrdersV1Request(
    file: new Components\ImportSalesOrdersV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Número' => 'document_number',
        'Fecha' => 'date',
        'Cliente' => 'buyer_name',
        'Concepto' => 'line_description',
        'Cantidad' => 'line_quantity',
        'Precio' => 'line_price',
    ],
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersPreviewImport(
    company: '144d0fd2-e0f2-4e99-953b-0519c83cbe0a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportSalesOrdersV1Request](../../Models/Components/ImportSalesOrdersV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersPreviewImportResponse](../../Models/Operations/PublicApiV1SalesOrdersPreviewImportResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersPublicLinkRegenerate

Replace the secret that identifies the sales order in its public link and return the new URL, with the secret in plaintext exactly once.
- The previous URL and the public `id` of the sales order stop opening it immediately; use it when the link leaked.
- Only an `active`, unexpired link can be regenerated; otherwise 422 `public_link_not_regenerable`. State and expiry do not change.
- Irreversible: requires an `Idempotency-Key`; repeating it returns `data.secret` and `data.url` redacted.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.public_link_regenerate" method="post" path="/companies/{company}/sales-orders/{sales_order}/public-link/regenerate" -->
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



$response = $sdk->salesOrders->publicApiV1SalesOrdersPublicLinkRegenerate(
    company: 'cac765ef-bdcb-4264-9699-728cdf6ba5f8',
    salesOrder: 'a775d1a1-0500-424f-8197-9adee81c4bbd',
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
| `salesOrder`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the sales order.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1SalesOrdersPublicLinkRegenerateResponse](../../Models/Operations/PublicApiV1SalesOrdersPublicLinkRegenerateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SalesOrdersRevisePresentation

Append a derived capture using the authentic presentation_revision preview of the exact parent, target, policy and current source. Send the source token and preview fingerprint; a delivery or illustrative preview cannot authorize this action. Existing document state, numbering, references and totals remain intact. This action does not render, publish or send a PDF. Personal-data erasure is terminal.

### Example Usage: captured_visual_revision

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.revise_presentation" method="post" path="/companies/{company}/sales-orders/{sales_order}/presentation-revisions" example="captured_visual_revision" -->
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

$request = new Operations\PublicApiV1SalesOrdersRevisePresentationRequest(
    company: 'c74479a3-bced-4548-a1ce-dfe70213f059',
    salesOrder: '9204c86c-3c85-4d4b-ab71-a5856df76d35',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReviseDocumentPresentationRequest(
        parentId: '019e0000-0000-7000-8000-000000000201',
        templateId: null,
        expectedVersion: 1,
        reason: 'Actualizar la presentación conservando el contenido.',
        expectedSourceToken: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
        expectedPreviewContextFingerprint: 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb',
        expectedTemplateRevisionId: null,
        expectedCommercialIdentityRevisionId: null,
        purpose: Components\ReviseDocumentPresentationRequestPurpose::Complete,
        format: Components\ReviseDocumentPresentationRequestFormat::A4,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersRevisePresentation(
    request: $request
);

if ($response->documentPresentationRevisionEnvelope !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.revise_presentation" method="post" path="/companies/{company}/sales-orders/{sales_order}/presentation-revisions" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SalesOrdersRevisePresentationRequest(
    company: '4a9fefeb-57f1-41de-98a2-d61bcfde28f3',
    salesOrder: '66048005-5e93-4e31-8311-70ee548a12b4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReviseDocumentPresentationRequest(
        parentId: '019e0000-0000-7000-8000-000000000201',
        templateId: null,
        expectedVersion: 1,
        reason: 'Actualizar la presentación conservando el contenido.',
        expectedSourceToken: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
        expectedPreviewContextFingerprint: 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb',
        expectedTemplateRevisionId: null,
        expectedCommercialIdentityRevisionId: null,
        purpose: Components\ReviseDocumentPresentationRequestPurpose::Complete,
        format: Components\ReviseDocumentPresentationRequestFormat::A4,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersRevisePresentation(
    request: $request
);

if ($response->documentPresentationRevisionEnvelope !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.revise_presentation" method="post" path="/companies/{company}/sales-orders/{sales_order}/presentation-revisions" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1SalesOrdersRevisePresentationRequest(
    company: '4a9fefeb-57f1-41de-98a2-d61bcfde28f3',
    salesOrder: '66048005-5e93-4e31-8311-70ee548a12b4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReviseDocumentPresentationRequest(
        parentId: '019e0000-0000-7000-8000-000000000201',
        templateId: null,
        expectedVersion: 1,
        reason: 'Actualizar la presentación conservando el contenido.',
        expectedSourceToken: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
        expectedPreviewContextFingerprint: 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb',
        expectedTemplateRevisionId: null,
        expectedCommercialIdentityRevisionId: null,
        purpose: Components\ReviseDocumentPresentationRequestPurpose::Complete,
        format: Components\ReviseDocumentPresentationRequestFormat::A4,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersRevisePresentation(
    request: $request
);

if ($response->documentPresentationRevisionEnvelope !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.revise_presentation" method="post" path="/companies/{company}/sales-orders/{sales_order}/presentation-revisions" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SalesOrdersRevisePresentationRequest(
    company: 'c74479a3-bced-4548-a1ce-dfe70213f059',
    salesOrder: '9204c86c-3c85-4d4b-ab71-a5856df76d35',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReviseDocumentPresentationRequest(
        parentId: '019e0000-0000-7000-8000-000000000201',
        templateId: null,
        expectedVersion: 1,
        reason: 'Actualizar la presentación conservando el contenido.',
        expectedSourceToken: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
        expectedPreviewContextFingerprint: 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb',
        expectedTemplateRevisionId: null,
        expectedCommercialIdentityRevisionId: null,
        purpose: Components\ReviseDocumentPresentationRequestPurpose::Complete,
        format: Components\ReviseDocumentPresentationRequestFormat::A4,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersRevisePresentation(
    request: $request
);

if ($response->documentPresentationRevisionEnvelope !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.revise_presentation" method="post" path="/companies/{company}/sales-orders/{sales_order}/presentation-revisions" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SalesOrdersRevisePresentationRequest(
    company: 'd8a8cf52-3ccf-41df-a222-39176ef86062',
    salesOrder: '03f9dcf8-3bdc-4a92-b126-2a95de0d62de',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReviseDocumentPresentationRequest(
        parentId: '019e0000-0000-7000-8000-000000000201',
        templateId: null,
        expectedVersion: 1,
        reason: 'Actualizar la presentación conservando el contenido.',
        expectedSourceToken: 'aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa',
        expectedPreviewContextFingerprint: 'bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb',
        expectedTemplateRevisionId: null,
        expectedCommercialIdentityRevisionId: null,
        purpose: Components\ReviseDocumentPresentationRequestPurpose::Complete,
        format: Components\ReviseDocumentPresentationRequestFormat::A4,
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersRevisePresentation(
    request: $request
);

if ($response->documentPresentationRevisionEnvelope !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1SalesOrdersRevisePresentationRequest](../../Models/Operations/PublicApiV1SalesOrdersRevisePresentationRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1SalesOrdersRevisePresentationResponse](../../Models/Operations/PublicApiV1SalesOrdersRevisePresentationResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 410, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500, 503                                    | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1SalesOrdersSend

Send the confirmation of a sales order to its buyer by email with the printable document attached.
- Body: `to`, optional `cc`/`bcc`, and `subject`/`body` overriding the template; the language comes from the issuing company.
- `include_public_link` (default `true`): `false` sends the PDF without the public link and its button.
- Returns `202`: the email is queued, not delivered; observe delivery on the email deliveries surface.
- Irreversible: requires an `Idempotency-Key` when your credential's policy demands it; a non-sendable status is 422 `sales_order_not_sendable`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.sales_orders.send" method="post" path="/companies/{company}/sales-orders/{sales_order}/send" -->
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

$request = new Operations\PublicApiV1SalesOrdersSendRequest(
    company: '5c8bbca9-8e77-4bb3-a1a4-434ffa99c8db',
    salesOrder: 'dad288e7-e4c5-493b-af99-4f6c591a8c09',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendSalesOrderV1Request(
        to: [
            'compras@clientedelnorte.example',
        ],
        cc: [
            'administracion@clientedelnorte.example',
        ],
        bcc: [
            'archivo@aurora.example',
        ],
        subject: 'Confirmación de tu pedido PED-2026-0007',
        body: 'Adjuntamos la confirmación del pedido. Gracias por tu confianza.',
    ),
);

$response = $sdk->salesOrders->publicApiV1SalesOrdersSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\PublicApiV1SalesOrdersSendRequest](../../Models/Operations/PublicApiV1SalesOrdersSendRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\PublicApiV1SalesOrdersSendResponse](../../Models/Operations/PublicApiV1SalesOrdersSendResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
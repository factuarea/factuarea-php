# PurchaseOrders.Lines

## Overview

### Available Operations

* [publicApiV1PurchaseOrdersLinesCreate](#publicapiv1purchaseorderslinescreate) - Add a line to a purchase order
* [publicApiV1PurchaseOrdersLinesList](#publicapiv1purchaseorderslineslist) - List the lines of a purchase order
* [publicApiV1PurchaseOrdersLinesDelete](#publicapiv1purchaseorderslinesdelete) - Delete a line of a purchase order
* [publicApiV1PurchaseOrdersLinesUpdate](#publicapiv1purchaseorderslinesupdate) - Update a line of a purchase order

## publicApiV1PurchaseOrdersLinesCreate

Add one line to a purchase order without resending the others: article, variant, offer and quantity in the purchase unit.
- The offer is one of the ORDER'S supplier (omit `offer_id` for its preferred one); cost, factor and unit come from it. Otherwise 422 `supplier_offer_not_found` or `supplier_offer_ambiguous`, with `details.lines[]`.
- VAT comes from the product or the company's default purchase VAT (else 422 `purchase_line_tax_required`); `additional_description` is optional.
- An order no longer editable is 422; the received quantity is never writable.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: 'c7f4c7f6-ad49-424b-a1f9-2a83c8c3c20f',
    purchaseOrder: 'a761de7a-67ce-44a9-8191-5516286328e6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: 'c8f3be6e-7441-4317-9698-35fc9f6f6edb',
    purchaseOrder: '394aa837-075e-4fbf-863a-aa1632d5e531',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: '8e2a61da-8fac-4aee-a885-7347680a1ff4',
    purchaseOrder: '41d3969c-a6f7-499e-8ddc-4efcffc44190',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: '4d2c19f4-35b5-4247-8bfc-eb016efa50a3',
    purchaseOrder: '58fff411-fb80-4d1c-a09f-ed4752fe9c23',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: '3e0c0cf4-2852-47a6-86ff-7762611af7cd',
    purchaseOrder: '30fc3aea-a365-4108-b80f-6b70d03e0c85',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: '969ca6f7-99ed-4dc4-9efc-ffc44190076c',
    purchaseOrder: 'a4c524ce-cea7-4b5d-a739-205fa53d3564',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: 'ec011309-0926-44fc-8057-e2bec5bc8170',
    purchaseOrder: '45f3a57c-8984-455f-88fe-563bb37f6db1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.create" method="post" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesCreateRequest(
    company: '76c6a4c5-24ce-4cea-87b5-d739205fa53d',
    purchaseOrder: '564b4d2c-19f4-435b-9524-7bfceb016efa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddPurchaseOrderLineRequest(
        productId: 'ec011309-0926-44fc-8057-e2bec5bc8170',
        quantity: 2820.09,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1PurchaseOrdersLinesCreateRequest](../../Models/Operations/PublicApiV1PurchaseOrdersLinesCreateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1PurchaseOrdersLinesCreateResponse](../../Models/Operations/PublicApiV1PurchaseOrdersLinesCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseOrdersLinesList

List the lines of a purchase order with article and variant, purchase-unit quantity and code, conversion factor, base quantity, agreed unit cost, taxes and line total.
- Each line also shows how much has arrived in posted goods receipts, how much is pending and the receipts that consumed it (id, number, date).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.list" method="get" path="/companies/{company}/purchase-orders/{purchase_order}/lines" example="success" -->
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



$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesList(
    company: '3f13bdcd-a6b9-4518-8a33-c8dc6ef3b361',
    purchaseOrder: '872ecd50-cc49-4184-b177-4da7329b5d34',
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
| `purchaseOrder`                                                                                                                                                                                                                                                                                                                                                              | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the purchase order.                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseOrdersLinesListResponse](../../Models/Operations/PublicApiV1PurchaseOrdersLinesListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PurchaseOrdersLinesDelete

Delete one line of a purchase order by its `id`. Removing a line is an edit of the order, not the destruction of a document: the order stays exactly where it was. An order that has left the state that admits editing rejects the call as a business rule violation.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.delete" method="delete" path="/companies/{company}/purchase-orders/{purchase_order}/lines/{line}" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesDeleteRequest(
    company: '4bd678cd-f55f-4659-a762-b2f4d3eed8e9',
    purchaseOrder: '009b89a1-416a-4c20-bb52-1faf106898c3',
    line: 'e39ced6c-de04-4379-9ee6-01fc9ec34ad7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1PurchaseOrdersLinesDeleteRequest](../../Models/Operations/PublicApiV1PurchaseOrdersLinesDeleteRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1PurchaseOrdersLinesDeleteResponse](../../Models/Operations/PublicApiV1PurchaseOrdersLinesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseOrdersLinesUpdate

Partially update one line of a purchase order in `draft` by its `id`: `quantity`, `unit_price`, `tax_rate`, `retention_rate`, `surcharge_rate`, `description`, `additional_description` and `warehouse_id`, at least one (an empty body is 422).
- Only `additional_description` (to remove it) and `warehouse_id` (to inherit the warehouse of the order again) accept `null`; `tax_rate` 0 makes the line exempt.
- Article, variant and offer are the identity of the line and cannot be swapped; the quantity never drops below what was received.
- An order no longer in draft rejects the call with 422.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_orders.lines.update" method="patch" path="/companies/{company}/purchase-orders/{purchase_order}/lines/{line}" -->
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

$request = new Operations\PublicApiV1PurchaseOrdersLinesUpdateRequest(
    company: '2da928eb-3cd1-46d8-a6d0-a30a53105964',
    purchaseOrder: '5d146feb-35c5-4c0f-a4e9-057c1ba6648c',
    line: '78cd15f4-565e-41bc-96fb-d2df78d70b94',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdatePurchaseOrderLineRequest(
        additionalDescription: 'Entregar en dos tandas: 6 rollos esta semana y 4 la siguiente.',
        quantity: 10,
    ),
);

$response = $sdk->purchaseOrders->lines->publicApiV1PurchaseOrdersLinesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1PurchaseOrdersLinesUpdateRequest](../../Models/Operations/PublicApiV1PurchaseOrdersLinesUpdateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1PurchaseOrdersLinesUpdateResponse](../../Models/Operations/PublicApiV1PurchaseOrdersLinesUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# Returns

## Overview

### Available Operations

* [publicApiV1ReturnsApprove](#publicapiv1returnsapprove) - Approve a return
* [publicApiV1ReturnsCreate](#publicapiv1returnscreate) - Request a return
* [publicApiV1ReturnsList](#publicapiv1returnslist) - List all returns
* [publicApiV1ReturnsDelete](#publicapiv1returnsdelete) - Delete a return
* [publicApiV1ReturnsShow](#publicapiv1returnsshow) - Retrieve a return
* [publicApiV1ReturnsUpdate](#publicapiv1returnsupdate) - Update a return
* [publicApiV1ReturnsPdf](#publicapiv1returnspdf) - Download return sheet PDF
* [publicApiV1ReturnsStatuses](#publicapiv1returnsstatuses) - List return statuses
* [publicApiV1ReturnsReturnableLines](#publicapiv1returnsreturnablelines) - List the returnable lines of a document
* [publicApiV1ReturnsOrigins](#publicapiv1returnsorigins) - List the returnable origins
* [publicApiV1ReturnsRefundPreview](#publicapiv1returnsrefundpreview) - Preview the refund of a return
* [publicApiV1ReturnsReceive](#publicapiv1returnsreceive) - Receive a return
* [publicApiV1ReturnsRefund](#publicapiv1returnsrefund) - Refund a return
* [publicApiV1ReturnsReject](#publicapiv1returnsreject) - Reject a return
* [publicApiV1ReturnsSend](#publicapiv1returnssend) - Send a return sheet

## publicApiV1ReturnsApprove

Approve a requested return; optional body `send_sheet` (default `true`): the customer is emailed with the return sheet attached, and `false` sends no notice.
- Irreversible: it STAMPS the definitive number of the return series, so an approved return can no longer be deleted.
- The window and quantities are checked again (`return_window_expired`, `return_exceeds_delivered_quantity`, `return_line_not_returnable`); a return not requested is 422.
- Requires an `Idempotency-Key` when your credential policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.approve" method="post" path="/companies/{company}/returns/{return}/approve" -->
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

$request = new Operations\PublicApiV1ReturnsApproveRequest(
    company: '4b4c7f2b-0d42-4ec7-90a7-8286673f0363',
    return: 'a7231e2c-8d94-4737-8224-a792f42cc5c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ApproveReturnRequest(
        sendSheet: false,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsApprove(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\PublicApiV1ReturnsApproveRequest](../../Models/Operations/PublicApiV1ReturnsApproveRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\PublicApiV1ReturnsApproveResponse](../../Models/Operations/PublicApiV1ReturnsApproveResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1ReturnsCreate

Request a return against an issued document: origin kind and public id plus at least one line (origin line reference, quantity with four decimals, catalog reason).
- Unit price and tax rate are INHERITED from the origin line; `counted_quantity` only for variable-weight lines sold by count (else 422 `return_line_pieces_not_allowed`).
- 422 if the origin is not delivered (`return_origin_not_delivered`), the window is closed, a line is a service (`return_line_not_returnable`) or exceeds what is left of the line or of its shipment.
- Created as REQUESTED; returns it with a `Location` header.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="api_key_expired" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '978d1328-5cc6-4ff6-bacc-980b6a4d46a5',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="api_key_revoked" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '5d992be4-fec7-4137-b718-700fc9e7fd92',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '4f9a01bf-2dd0-4c5c-840f-6e83fbd44ce9',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="invalid_api_key" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: 'aead9f07-5607-45b7-800a-6a0a263a28c4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="ip_not_allowed" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '57e2ad98-71fe-402a-9a7c-3e03684b2a4d',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="missing_api_key" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '55dac34d-0c6c-40ff-bac3-436b90a0d8b8',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="retired_active_profile_header" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '498da322-c6ab-42d7-b505-9ea21b535eed',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.create" method="post" path="/companies/{company}/returns" example="unsupported_api_version" -->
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

$body = new Components\CreateReturnRequest(
    originType: Components\CreateReturnRequestOriginType::DeliveryNote,
    originId: '98da322c-6ab2-4d75-9059-ea21b535eede',
    lines: [
        new Components\CreateReturnRequestLine(
            originLineId: 617641,
            quantity: 6397.61,
            reason: Components\LineReason::MerchandiseReturned,
        ),
    ],
);

$response = $sdk->returns->publicApiV1ReturnsCreate(
    company: '60af9488-5129-47ac-9dd0-77cdeec0ecc1',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateReturnRequest](../../Models/Components/CreateReturnRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1ReturnsCreateResponse](../../Models/Operations/PublicApiV1ReturnsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1ReturnsList

List the returns of your company with cursor-based pagination, filters, free-text search and sorting by creation, number, request date or refundable amount.
- Filters include status, origin document (`origin_id` requires `origin_type`, otherwise 422), sales order (`sales_order_id`), reason (any line), warehouse, business contact, number and cycle dates; ids of another company return an empty page.
- `search` matches the return number, the origin number, the business contact name and the line descriptions.
- A return still requested has NO number: it is stamped on approval.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.list" method="get" path="/companies/{company}/returns" -->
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

$request = new Operations\PublicApiV1ReturnsListRequest(
    company: 'e7be8f86-93e5-4355-8bfa-01b32cf5e8b4',
    sort: Operations\PublicApiV1ReturnsListSort::MinusCreated,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->returns->publicApiV1ReturnsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\PublicApiV1ReturnsListRequest](../../Models/Operations/PublicApiV1ReturnsListRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\PublicApiV1ReturnsListResponse](../../Models/Operations/PublicApiV1ReturnsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsDelete

Delete a return; it returns no content.
- Only a return still REQUESTED or REJECTED can be deleted; an approved, received or refunded one is rejected with 422.
- Irreversible: no operation brings a deleted return back, so it requires an `Idempotency-Key` when the policy of your credential demands it.
- A return of another company answers like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.delete" method="delete" path="/companies/{company}/returns/{return}" -->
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



$response = $sdk->returns->publicApiV1ReturnsDelete(
    company: 'dc11b914-7ed9-4dab-91f1-ca3317b58aa5',
    return: '7bfa11f1-955e-465e-b1ac-8d73624e9f10',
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
| `return`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the goods return.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1ReturnsDeleteResponse](../../Models/Operations/PublicApiV1ReturnsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsShow

Retrieve a return by its `id` with status, number once approved, origin and its date, buyer, sales order, related documents, return window, warehouse (and where it comes from), totals, refund blocker, step timestamps and lines.
- Lines carry the origin line reference, SKU, unit, variant and presentation, quantity, reason, inherited price and tax rate, line amount, and delivered, returned elsewhere and still returnable quantities.
- Rejected returns add the rejection reason and note; refunded ones add the corrective invoice (id and number).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.show" method="get" path="/companies/{company}/returns/{return}" -->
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



$response = $sdk->returns->publicApiV1ReturnsShow(
    company: '71a779ef-c36a-4ebb-9bff-ce6eb5579f5e',
    return: '4e0cdcd3-38be-40bf-8881-91fe7fc5eaa9',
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
| `return`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the goods return.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1ReturnsShowResponse](../../Models/Operations/PublicApiV1ReturnsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1ReturnsUpdate

Partially update a return: header reason, destination warehouse, invoice to correct and notes; only present fields change and null unsets one.
- The body does NOT accept lines: they are fixed at request time (delete and request again while still REQUESTED).
- Only a REQUESTED return can be edited; otherwise 422 naming the status, never 403.
- Warehouse and invoice are resolved inside your company; a foreign reference is rejected without revealing it exists.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.update" method="patch" path="/companies/{company}/returns/{return}" -->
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

$request = new Operations\PublicApiV1ReturnsUpdateRequest(
    company: '22d610ab-92fb-4360-b5a1-e6fffe96630f',
    return: 'db712f0e-b8be-4e2c-a279-26d7cf66a16f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateReturnRequest(
        notes: 'El cliente confirma que trae también el cargador.',
    ),
);

$response = $sdk->returns->publicApiV1ReturnsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\PublicApiV1ReturnsUpdateRequest](../../Models/Operations/PublicApiV1ReturnsUpdateRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\PublicApiV1ReturnsUpdateResponse](../../Models/Operations/PublicApiV1ReturnsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsPdf

Download the return sheet (RMA) of a return as a binary PDF stream (`application/pdf`). Pass `?download=1` for `Content-Disposition: attachment` with `Devolucion_{number}.pdf`; otherwise it is served `inline`. The sheet is an operational document without amounts: what goes back, why and where to deliver it. A return of another company answers 404 `return_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.pdf" method="get" path="/companies/{company}/returns/{return}/pdf" -->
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



$response = $sdk->returns->publicApiV1ReturnsPdf(
    company: 'c39fcd9c-9f0e-4cc1-9169-5f791654b403',
    return: 'c51985ce-a213-42eb-a320-b4bf969d5197',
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
| `return`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the goods return.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `download`                                                                                                                                                                                                                                                                                                                                                                   | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `1` to get the PDF as an attachment (`Content-Disposition: attachment`) instead of inline.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1ReturnsPdfResponse](../../Models/Operations/PublicApiV1ReturnsPdfResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1ReturnsStatuses

Returns the closed catalog of return statuses with their public `value` and their localized `label`: requested, approved, received, refunded and rejected. Use it to populate filters and status pickers instead of hard-coding values. The cycle runs requested, approved, received and refunded; a return can be rejected from requested and from approved; and refunded and rejected are both TERMINAL. Only a return that is still requested can be edited. The catalog enumerates STATUSES and not transition targets: a return is born requested and nothing transitions back to it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.statuses" method="get" path="/companies/{company}/returns/statuses" -->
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



$response = $sdk->returns->publicApiV1ReturnsStatuses(
    company: '9c7775f8-3bbb-4a45-b3d6-f186be6bdf92',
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

**[?Operations\PublicApiV1ReturnsStatusesResponse](../../Models/Operations/PublicApiV1ReturnsStatusesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1ReturnsReturnableLines

Ask what is still returnable of a document BEFORE requesting a return; the origin kind and public id travel as query parameters.
- Each line gives the origin line reference, article, SKU, unit, delivered, returned on this document and on others of the same shipment, and STILL returnable quantities, plus inherited price and tax rate.
- Service lines are listed with `non_returnable_reason` `service`; pass `exclude_return_id` to leave the return being edited out.
- Rejected returns do not count; an origin not delivered answers 422 `return_origin_not_delivered`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.returnable_lines" method="get" path="/companies/{company}/returns/returnable-lines" -->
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

$request = new Operations\PublicApiV1ReturnsReturnableLinesRequest(
    company: 'd24694c4-ac8e-4e39-9d35-390368316ab5',
    originType: Operations\PublicApiV1ReturnsReturnableLinesOriginType::DeliveryNote,
    originId: '45bd24b7-0aa1-4c7b-acb0-2e690524a8f2',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->returns->publicApiV1ReturnsReturnableLines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1ReturnsReturnableLinesRequest](../../Models/Operations/PublicApiV1ReturnsReturnableLinesRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1ReturnsReturnableLinesResponse](../../Models/Operations/PublicApiV1ReturnsReturnableLinesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsOrigins

List the delivery notes, invoices and sales orders a return can be requested against, newest first, with cursor-based pagination (`limit`, `starting_after`, `ending_before`).
- Each origin gives number, customer, date, return deadline and days left, lines, units already in live returns, warehouse and, for an invoice, the delivery note it covers.
- `state` is `ok`, `expired`, `all_returned` or `not_delivered`; filter by `origin_type` and search by number or customer.
- Documents of another company never appear; a cursor of another company is rejected with 422.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.origins" method="get" path="/companies/{company}/returns/origins" -->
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

$request = new Operations\PublicApiV1ReturnsOriginsRequest(
    company: 'bf75a9ce-88d9-44e5-bee7-400a75314691',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->returns->publicApiV1ReturnsOrigins(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\PublicApiV1ReturnsOriginsRequest](../../Models/Operations/PublicApiV1ReturnsOriginsRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\PublicApiV1ReturnsOriginsResponse](../../Models/Operations/PublicApiV1ReturnsOriginsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsRefundPreview

Preview, without issuing it, the corrective invoice a refund of a received return would issue: invoice, scope, totals and received lines.
- Optional `target_invoice_id`; without it the refund rule applies (the saved invoice while still a candidate, else the only one).
- Reserves no series number and changes nothing; refunding against that invoice issues exactly this.
- Rejected with the 422 of the refund; a return of another company answers as not found.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.refund_preview" method="get" path="/companies/{company}/returns/{return}/refund-preview" -->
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



$response = $sdk->returns->publicApiV1ReturnsRefundPreview(
    company: '7e9dc996-22ec-4162-9609-9063cc3a7770',
    return: '6f4abba4-4671-435b-bd67-1f3b0a4cdfd5',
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
| `return`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the goods return.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `targetInvoiceId`                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Public ID of the invoice to correct. Optional: without it, the refund rule applies (the invoice saved on the return if still a candidate, else the only candidate)                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1ReturnsRefundPreviewResponse](../../Models/Operations/PublicApiV1ReturnsRefundPreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsReceive

Record the physical reception of an approved return: optional destination warehouse, moment of reception and `lines` (received quantity and `condition` of each line; without it everything arrives sellable).
- Only sellable goods move stock; the response adds `covered_targets`, the goods an open delivery note already covered (`register_covered_adjustment` books them).
- 422 `return_reception_empty` if nothing arrives and `return_received_exceeds_authorized` above what was authorised.
- Irreversible: requires an `Idempotency-Key` when your credential's policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.receive" method="post" path="/companies/{company}/returns/{return}/receive" -->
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

$request = new Operations\PublicApiV1ReturnsReceiveRequest(
    company: 'c4043e8e-7328-4a81-b3a3-c5ac53b38498',
    return: '0a49966e-42b1-4fc0-810c-17b3f0a5ceb3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReceiveReturnRequest(
        warehouseId: '01934c8d-2e5f-7a1b-8c9d-4e5f6a7b8e10',
        receivedAt: LocalDate::parse('2026-01-22'),
        lines: [
            new Components\ReceiveReturnRequestLine(
                id: '01934c8d-2e5f-7a1b-8c9d-4e5f6a7b8e31',
                receivedQuantity: 2,
                condition: Components\ReceiveReturnRequestCondition::Sellable,
            ),
            new Components\ReceiveReturnRequestLine(
                id: '01934c8d-2e5f-7a1b-8c9d-4e5f6a7b8e32',
                receivedQuantity: 0.5,
                condition: Components\ReceiveReturnRequestCondition::Defective,
            ),
        ],
        registerCoveredAdjustment: false,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReceive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\PublicApiV1ReturnsReceiveRequest](../../Models/Operations/PublicApiV1ReturnsReceiveRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\PublicApiV1ReturnsReceiveResponse](../../Models/Operations/PublicApiV1ReturnsReceiveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsRefund

Refund a received return by issuing the corrective invoice of what ARRIVED; the optional body carries only the invoice to correct (public id).
- Omit it when the origin resolves to exactly ONE invoice; rejected if it resolves to none, to several and you name none, or the chosen one does not hold the goods while another does (`corrective_target_invoice_not_covering`).
- Idempotent by the return itself and by `Idempotency-Key`, required when your credential policy demands it.
- Irreversible: the corrective invoice is a fiscal document.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.refund" method="post" path="/companies/{company}/returns/{return}/refund" -->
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

$request = new Operations\PublicApiV1ReturnsRefundRequest(
    company: '56af6701-ec05-4d6e-b72e-1be9feaa0b82',
    return: 'b2371e54-18cb-4776-affd-132895637301',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RefundReturnRequest(
        targetInvoiceId: '01934c8d-2e5f-7a1b-8c9d-4e5f6a7b8e20',
    ),
);

$response = $sdk->returns->publicApiV1ReturnsRefund(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\PublicApiV1ReturnsRefundRequest](../../Models/Operations/PublicApiV1ReturnsRefundRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\PublicApiV1ReturnsRefundResponse](../../Models/Operations/PublicApiV1ReturnsRefundResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1ReturnsReject

Reject a requested or approved return with a REASON from the closed catalog; `rejection_reasons` on the return says which apply.
- A reason that does not apply is 422 `return_rejection_reason_not_applicable`; only the manual decision accepts a note, which never reaches the customer.
- `notify_buyer` (default `false`) emails the customer the reason.
- Rejected is TERMINAL: the goods become returnable again. Irreversible: requires an `Idempotency-Key` when your credential policy demands it.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: 'bc7a4b23-9f1a-4833-8679-53dc90bddd34',
    return: '534fc94d-1459-4e3b-8f5c-4defc66b31b3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: '70dcf96c-b9fc-4481-bc62-cd865c6c4630',
    return: '5fbb464f-0e22-4262-ac81-3e0de081fb6e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: 'fbac0f12-7780-424e-869f-db888c567afd',
    return: 'a740d116-cef7-4b07-84ad-4b2ccc5a0949',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: 'e1fa71f4-9ea3-4bcb-a858-d86261f3d691',
    return: 'bd029b27-5da5-4ccd-97f5-dc30966fb705',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: '732f4d31-0293-41e0-a02f-69dd98a39e96',
    return: '7f783bcb-1f45-4e36-89bf-7beae782824b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: '8014dd84-7457-414c-84f0-3f2c7d5b1a08',
    return: '3b942b16-54a2-4094-98d2-a719e42b82ae',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: '3f8bbf60-8327-4efd-b608-6300a0d157b2',
    return: '47d73d32-f913-4e6c-9fbc-9c0be0b43f2f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.reject" method="post" path="/companies/{company}/returns/{return}/reject" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1ReturnsRejectRequest(
    company: '59f4aba5-5441-4588-92b8-014dd8474571',
    return: 'c4f03f2c-7d5b-41a0-a833-b942b1654a20',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RejectReturnRequest(
        rejectionReason: Components\RejectReturnRequestRejectionReason::WindowExpired,
    ),
);

$response = $sdk->returns->publicApiV1ReturnsReject(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\PublicApiV1ReturnsRejectRequest](../../Models/Operations/PublicApiV1ReturnsRejectRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\PublicApiV1ReturnsRejectResponse](../../Models/Operations/PublicApiV1ReturnsRejectResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ReturnsSend

Email the return sheet (PDF attached) of an approved, received or refunded return.
- Body: optional `to`, `cc`, `bcc`, `subject` and `message`; without `to` it goes to the customer of the return, and with no address at all it is 422 `missing_required_param`.
- A requested or rejected return is 422 `return_not_sendable`.
- Returns `202`: the email is queued, not delivered. Irreversible: requires an `Idempotency-Key` when your credential policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.returns.send" method="post" path="/companies/{company}/returns/{return}/send" -->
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

$request = new Operations\PublicApiV1ReturnsSendRequest(
    company: '07d1d7de-c949-490e-bd4b-eab286b15698',
    return: '643f8291-43ed-4cd8-9abc-591605be735a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SendReturnRequest(
        to: [
            'compras@distribucioneshernandez.es',
        ],
        cc: [
            'administracion@distribucioneshernandez.es',
        ],
        subject: 'Hoja de tu devolución DEV-2026-00007',
        message: 'Adjuntamos la hoja de la devolución para que la lleves con el paquete.',
    ),
);

$response = $sdk->returns->publicApiV1ReturnsSend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\PublicApiV1ReturnsSendRequest](../../Models/Operations/PublicApiV1ReturnsSendRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\PublicApiV1ReturnsSendResponse](../../Models/Operations/PublicApiV1ReturnsSendResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# Warehouses

## Overview

### Available Operations

* [publicApiV1WarehousesDelete](#publicapiv1warehousesdelete) - Archive a warehouse
* [publicApiV1WarehousesShow](#publicapiv1warehousesshow) - Retrieve a warehouse
* [publicApiV1WarehousesUpdate](#publicapiv1warehousesupdate) - Update a warehouse
* [publicApiV1WarehousesCreate](#publicapiv1warehousescreate) - Create a warehouse
* [publicApiV1WarehousesList](#publicapiv1warehouseslist) - List all warehouses
* [publicApiV1WarehousesImportTemplate](#publicapiv1warehousesimporttemplate) - Download the warehouse import template
* [publicApiV1WarehousesFindByCode](#publicapiv1warehousesfindbycode) - Find a warehouse by code
* [publicApiV1WarehousesDefault](#publicapiv1warehousesdefault) - Retrieve the default warehouse
* [publicApiV1WarehousesImport](#publicapiv1warehousesimport) - Import warehouses
* [publicApiV1WarehousesStatuses](#publicapiv1warehousesstatuses) - List warehouse statuses
* [publicApiV1WarehousesMarkAsDefault](#publicapiv1warehousesmarkasdefault) - Mark a warehouse as default
* [publicApiV1WarehousesPreviewImport](#publicapiv1warehousespreviewimport) - Preview an import of warehouses

## publicApiV1WarehousesDelete

Archive a warehouse; its row and history are preserved and it is no longer returned among the active ones, freeing its code. Returns no content.
- A warehouse with active locations, or in a non-terminal transfer, returns 422; archiving the default one leaves the company without a default.
- Irreversible: no published operation restores it; requires an `Idempotency-Key` when your credential's policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.delete" method="delete" path="/companies/{company}/warehouses/{warehouse}" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesDelete(
    company: '1cf94878-383c-4af1-a352-549de69fd2ae',
    warehouse: 'e4ddda96-38cb-4509-becc-7d4f74ff0f95',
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
| `warehouse`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the warehouse.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1WarehousesDeleteResponse](../../Models/Operations/PublicApiV1WarehousesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesShow

Retrieve a warehouse by its `id`, with its code, its name, its type, its status, whether it is the default one of the company, its address broken down and the number of its active locations. An archived warehouse is still readable: it has been retired from the operation, not deleted. A warehouse of another company answers exactly like one that does not exist, so probing ids tells you nothing about them.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.show" method="get" path="/companies/{company}/warehouses/{warehouse}" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesShow(
    company: '9aa48ae1-ef18-46a8-8868-a97059bbb79b',
    warehouse: '1c4abe8c-f1a5-4059-8ec1-5944c7ec43df',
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
| `warehouse`                                                                                                                                                                                                                                                                                                                                                                  | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the warehouse.                                                                                                                                                                                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1WarehousesShowResponse](../../Models/Operations/PublicApiV1WarehousesShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1WarehousesUpdate

Partially update a warehouse: only the fields present in the body change and the ones you omit keep their value, the address included. The code can be changed and it keeps being unique per company among the active warehouses, so moving it onto one that is already in use returns 422 naming `code`. The default mark is not part of this body: it has its own operation, because marking one warehouse unmarks another and that is a transition, not an edit. An archived warehouse does not accept changes and rejects the call as a business rule violation, with 422 and never 403.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.update" method="patch" path="/companies/{company}/warehouses/{warehouse}" -->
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

$request = new Operations\PublicApiV1WarehousesUpdateRequest(
    company: '20c90cf0-e20a-4078-8e69-4a6037de1de6',
    warehouse: '7398c157-35e7-4593-8bb8-3d437102f679',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateWarehouseRequest(
        name: 'Almacén central de Madrid',
        address: new Components\UpdateWarehouseRequestAddress(
            line1: 'Calle de Alcalá 123',
            line2: 'Nave 4 (muelle norte)',
            city: 'Madrid',
            province: 'Madrid',
            postalCode: '28009',
            country: 'ES',
        ),
    ),
);

$response = $sdk->warehouses->publicApiV1WarehousesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\PublicApiV1WarehousesUpdateRequest](../../Models/Operations/PublicApiV1WarehousesUpdateRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\PublicApiV1WarehousesUpdateResponse](../../Models/Operations/PublicApiV1WarehousesUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesCreate

Create a warehouse with code, name, type (own, external, store or transit), full address and an optional default mark.
- `code` is required, up to 20 characters, unique per company among active warehouses: a repeated one returns 422 naming `code`, never 409; archiving frees it.
- Marking it as default unmarks the previous default in the same transaction.
- Returns the warehouse with its public id, address by field and zero active locations.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.create" method="post" path="/companies/{company}/warehouses" example="api_key_expired" -->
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

$body = new Components\CreateWarehouseRequest(
    code: '<value>',
    name: '<value>',
    type: Components\CreateWarehouseRequestType::Own,
    address: new Components\CreateWarehouseRequestAddress(),
);

$response = $sdk->warehouses->publicApiV1WarehousesCreate(
    company: 'c3d370fd-1e2a-4952-adb6-3c1c77a106b1',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.create" method="post" path="/companies/{company}/warehouses" example="api_key_revoked" -->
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

$body = new Components\CreateWarehouseRequest(
    code: '<value>',
    name: '<value>',
    type: Components\CreateWarehouseRequestType::Own,
    address: new Components\CreateWarehouseRequestAddress(),
);

$response = $sdk->warehouses->publicApiV1WarehousesCreate(
    company: 'a9d2d18c-7fd9-4762-97e0-abdf40c92baa',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.create" method="post" path="/companies/{company}/warehouses" example="invalid_api_key" -->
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

$body = new Components\CreateWarehouseRequest(
    code: '<value>',
    name: '<value>',
    type: Components\CreateWarehouseRequestType::Own,
    address: new Components\CreateWarehouseRequestAddress(),
);

$response = $sdk->warehouses->publicApiV1WarehousesCreate(
    company: 'c19b0374-35d8-4bd6-aec5-03542f71ae46',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.create" method="post" path="/companies/{company}/warehouses" example="ip_not_allowed" -->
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

$body = new Components\CreateWarehouseRequest(
    code: '<value>',
    name: '<value>',
    type: Components\CreateWarehouseRequestType::Own,
    address: new Components\CreateWarehouseRequestAddress(),
);

$response = $sdk->warehouses->publicApiV1WarehousesCreate(
    company: 'b7222e50-c52b-4908-a031-8dc6a4d4e90b',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.create" method="post" path="/companies/{company}/warehouses" example="missing_api_key" -->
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

$body = new Components\CreateWarehouseRequest(
    code: '<value>',
    name: '<value>',
    type: Components\CreateWarehouseRequestType::Own,
    address: new Components\CreateWarehouseRequestAddress(),
);

$response = $sdk->warehouses->publicApiV1WarehousesCreate(
    company: 'abfbb042-f094-404b-80c5-fab93c7666ef',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateWarehouseRequest](../../Models/Components/CreateWarehouseRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1WarehousesCreateResponse](../../Models/Operations/PublicApiV1WarehousesCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1WarehousesList

List your warehouses with cursor-based pagination. Filter by status, type, code, name and whether it is the default one, search free text over code and name, and sort by creation, code or name. Archived warehouses are returned as well: filter by status when you only want the ones in use. Each warehouse comes back with its address broken down and the number of locations it currently has active, counted in the same read, so a listing already answers how each warehouse is laid out inside.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.list" method="get" path="/companies/{company}/warehouses" -->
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

$request = new Operations\PublicApiV1WarehousesListRequest(
    company: '24b3f7a8-3fdf-4d3b-a6e0-9c9bcfa057d1',
    sort: Operations\PublicApiV1WarehousesListSort::MinusCreated,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->warehouses->publicApiV1WarehousesList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\PublicApiV1WarehousesListRequest](../../Models/Operations/PublicApiV1WarehousesListRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\PublicApiV1WarehousesListResponse](../../Models/Operations/PublicApiV1WarehousesListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesImportTemplate

Download the template accepted by `POST /companies/{company}/warehouses/import`, generated from the importer column descriptors. `?format=csv` (default) is a UTF-8 CSV with only the headers; `?format=xlsx` a workbook with the Data, Instructions, Examples and Allowed values sheets. It contains no company data. Requires `warehouses:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import_template" method="get" path="/companies/{company}/warehouses/import/template" example="template" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesImportTemplate(
    company: '462bffbe-53cd-4b02-9944-e9ea2f172613',
    format: Operations\PublicApiV1WarehousesImportTemplateFormat::Csv,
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
| `format`                                                                                                                                                                                                                                                                                                                                                                     | [?Operations\PublicApiV1WarehousesImportTemplateFormat](../../Models/Operations/PublicApiV1WarehousesImportTemplateFormat.md)                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Template format of the warehouse import. `csv` (default) returns only the headers; `xlsx` returns a workbook with the Data, Instructions, Examples and Allowed values sheets.                                                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1WarehousesImportTemplateResponse](../../Models/Operations/PublicApiV1WarehousesImportTemplateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesFindByCode

Look up a warehouse by the code it was created with, so your own system can reconcile without storing our ids. It is a read that travels as a POST because the code goes in the body: nothing is created, nothing is modified and no idempotency key is needed. It only looks at warehouses that are still active, so a code whose only holder has been archived answers as not found — exactly what a code of another company answers, which tells you nothing about them.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.find_by_code" method="post" path="/companies/{company}/warehouses/find-by-code" example="api_key_expired" -->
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

$body = new Components\FindWarehouseByCodeRequest(
    code: '<value>',
);

$response = $sdk->warehouses->publicApiV1WarehousesFindByCode(
    company: '4b1fef2f-df58-403e-bab4-6804dc441eba',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.find_by_code" method="post" path="/companies/{company}/warehouses/find-by-code" example="api_key_revoked" -->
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

$body = new Components\FindWarehouseByCodeRequest(
    code: '<value>',
);

$response = $sdk->warehouses->publicApiV1WarehousesFindByCode(
    company: '4555e045-14cd-4f2e-a5bf-236a0cbbef08',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.find_by_code" method="post" path="/companies/{company}/warehouses/find-by-code" example="invalid_api_key" -->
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

$body = new Components\FindWarehouseByCodeRequest(
    code: '<value>',
);

$response = $sdk->warehouses->publicApiV1WarehousesFindByCode(
    company: 'c0a425e8-0d30-4e40-ad39-5f5762e1733c',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.find_by_code" method="post" path="/companies/{company}/warehouses/find-by-code" example="ip_not_allowed" -->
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

$body = new Components\FindWarehouseByCodeRequest(
    code: '<value>',
);

$response = $sdk->warehouses->publicApiV1WarehousesFindByCode(
    company: '23ac98fe-435d-4022-b9e3-74c700f748ed',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.find_by_code" method="post" path="/companies/{company}/warehouses/find-by-code" example="missing_api_key" -->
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

$body = new Components\FindWarehouseByCodeRequest(
    code: '<value>',
);

$response = $sdk->warehouses->publicApiV1WarehousesFindByCode(
    company: '7ae05d68-cee5-4368-998d-5789743c7fde',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\FindWarehouseByCodeRequest](../../Models/Components/FindWarehouseByCodeRequest.md)                                                                                                                                                                                                                                                                               | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1WarehousesFindByCodeResponse](../../Models/Operations/PublicApiV1WarehousesFindByCodeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesDefault

Retrieve the warehouse the company uses by default: the one the operations that do not name a warehouse fall back on. A company that has no default warehouse does not get a 200 with an empty body — that would read as "no warehouse needed", which is the opposite of what the rule says — and does not get a 404 either, because nothing you named is missing: it returns 422 with the code that says the warehouse cannot be resolved, naming the warehouse field, so you can set one and retry.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.default" method="get" path="/companies/{company}/warehouses/default" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesDefault(
    company: '60ba45cb-b191-466d-994b-da5944aa2181',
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

**[?Operations\PublicApiV1WarehousesDefaultResponse](../../Models/Operations/PublicApiV1WarehousesDefaultResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesImport

Import warehouses from a file of up to 10 MB with a column `mapping`; invalid rows go to the error report, the batch goes on. Creates exactly the warehouses the preview announced.
- 201 when run in the request (up to 200 rows), 202 when queued; both return the `erp_import` and `Location`.
- Irreversible: requires `Idempotency-Key` (422 `idempotency_key_required`) and `warehouses:write` (403 `insufficient_scope`).
- One import per company and entity at a time (409 `import_in_progress`); no row allowance left: 429 `import_row_quota_exceeded`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="api_key_expired" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: 'db9da9e2-5570-4a0d-b435-d4f7ce97ab93',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="api_key_revoked" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '4ad06ec7-cff1-4e88-b835-5dab052441c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: company_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="company_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '260469b4-e80c-484a-a297-e2c5015fe064',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: company_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="company_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '900f84d0-c3e6-4049-938c-f13af364a15e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="invalid_api_key" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '304443ad-87a3-4ff7-961a-95a3bcd6494b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="ip_not_allowed" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: 'b4d02e9d-7736-4c53-b173-68ceb0b9b81d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="missing_api_key" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '0469b4e8-0c84-4a29-b7e2-c5015fe06498',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '8d304443-ad87-4a3f-9f76-1a95a3bcd649',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: portfolio_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="portfolio_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '6ddb9da9-e255-470a-a0d4-35d4f7ce97ab',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: portfolio_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="portfolio_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: 'b54ad06e-c7cf-4f1e-b888-355dab052441',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: 'bac2b81b-6145-415c-8f23-f7f62a7c898b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: too_many_auth_failures

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="too_many_auth_failures" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: 'cb60afc8-a85d-495e-893a-05aacced2a58',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: upload_in_flight_budget_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.import" method="post" path="/companies/{company}/warehouses/import" example="upload_in_flight_budget_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesImport(
    company: '40f0170e-bb91-44fe-a9a3-12dd1d46dd0e',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportWarehousesV1Request](../../Models/Components/ImportWarehousesV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1WarehousesImportResponse](../../Models/Operations/PublicApiV1WarehousesImportResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1WarehousesStatuses

Returns the closed catalog of warehouse statuses with their public `value`, their localized `label` and what a warehouse in each status still admits — whether it can be edited, archived or deleted. Use it to populate filters and status pickers instead of hard-coding values. It contains the two statuses a warehouse can reach, active and archived, and deletion is false in both of them, which is the catalog saying out loud what the delete operation does: this API archives a warehouse and never deletes it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.statuses" method="get" path="/companies/{company}/warehouses/statuses" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesStatuses(
    company: '083411a0-7aa8-48af-89d7-11c4792ecc32',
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

**[?Operations\PublicApiV1WarehousesStatusesResponse](../../Models/Operations/PublicApiV1WarehousesStatusesResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1WarehousesMarkAsDefault

Make a warehouse the default one of the company. It takes no body. The warehouse that was the default is unmarked in the same transaction, so the company never has two, and marking the one that is already marked changes nothing and is safe to repeat. It is not published as irreversible, because marking another warehouse moves the mark back. Returns the warehouse with its default mark set.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.mark_as_default" method="post" path="/companies/{company}/warehouses/{warehouse}/mark-as-default" -->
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



$response = $sdk->warehouses->publicApiV1WarehousesMarkAsDefault(
    company: 'a8abd8b2-b7bd-4919-b99b-ae7feaa8a212',
    warehouse: '6d7d37ad-06e1-4e81-83f8-f29ed8f417da',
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
| `warehouse`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the warehouse.                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1WarehousesMarkAsDefaultResponse](../../Models/Operations/PublicApiV1WarehousesMarkAsDefaultResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesPreviewImport

Validate a file of warehouses (code, name, type and address) with a column `mapping` and report, without writing anything, exactly what the execution would do: rows to create, skipped rows and failed rows with `param`, `code` and Spanish `message`.
- Same rules as the application importer. A missing province is deduced from the postal code; a code already in use is skipped.
- CSV, TXT, XLSX, XLS or ODS up to 10 MB. Requires `warehouses:write` (403 `insufficient_scope`).

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="api_key_expired" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'fa7af2bd-3b66-43c4-9aae-59edc3e69287',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="api_key_revoked" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '15b64216-a261-4d89-a65b-a581ff2b31a1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: company_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="company_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'f2b31a18-fa7a-4f2b-bd3b-663c4aae59ed',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: company_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="company_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '88b4c9c1-15b6-4421-b6a2-61d8965ba581',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="invalid_api_key" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '539c84a1-e416-46a6-8761-b134b88b4c9c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="ip_not_allowed" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '2f3908f2-6c9a-49ca-b8a3-a8d5e0411ea5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="missing_api_key" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'e2e2a36f-3414-4098-bb26-b5c99ad78aeb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '3e692876-2f39-408f-b26c-9a9ca8a3a8d5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: portfolio_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="portfolio_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'bc545bf4-f428-4be7-9da6-f66ea574cecd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: portfolio_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="portfolio_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '0411ea5e-82fa-4a3f-8d75-a4c7496c0f1e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="rate_limit_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'cc72ee21-a8bf-4893-81a8-34314c9e8fdc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: too_many_auth_failures

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="too_many_auth_failures" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: '2fcc3832-e2e2-4a36-af34-14098b26b5c9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: upload_in_flight_budget_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.preview_import" method="post" path="/companies/{company}/warehouses/import/preview" example="upload_in_flight_budget_exceeded" -->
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

$body = new Components\ImportWarehousesV1Request(
    file: new Components\ImportWarehousesV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Código' => 'code',
        'Nombre' => 'name',
        'Dirección' => 'address_line1',
        'Ciudad' => 'city',
        'Código postal' => 'postal_code',
    ],
);

$response = $sdk->warehouses->publicApiV1WarehousesPreviewImport(
    company: 'ad78aebd-539c-484a-a1e4-166a6761b134',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportWarehousesV1Request](../../Models/Components/ImportWarehousesV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1WarehousesPreviewImportResponse](../../Models/Operations/PublicApiV1WarehousesPreviewImportResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
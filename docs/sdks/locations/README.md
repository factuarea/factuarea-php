# Warehouses.Locations

## Overview

### Available Operations

* [publicApiV1WarehousesLocationsDelete](#publicapiv1warehouseslocationsdelete) - Archive a location of a warehouse
* [publicApiV1WarehousesLocationsShow](#publicapiv1warehouseslocationsshow) - Retrieve a location of a warehouse
* [publicApiV1WarehousesLocationsUpdate](#publicapiv1warehouseslocationsupdate) - Update a location of a warehouse
* [publicApiV1WarehousesLocationsCreate](#publicapiv1warehouseslocationscreate) - Create a location in a warehouse
* [publicApiV1WarehousesLocationsList](#publicapiv1warehouseslocationslist) - List the locations of a warehouse

## publicApiV1WarehousesLocationsDelete

Archive a location of a warehouse; it returns no content and does NOT delete the row: history is preserved, the location stops being listed as active and its code is freed.
- A location with an active child returns 422 as a business rule violation; archive the children first.
- Irreversible: no operation brings an archived location back, so it requires an `Idempotency-Key` when the policy of your credential demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.delete" method="delete" path="/companies/{company}/warehouses/{warehouse}/locations/{location}" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsDeleteRequest(
    company: '95718749-d0ec-4df4-b19f-0fa3cb2b4361',
    warehouse: 'cb93514d-afd3-4810-83c8-7453004ec459',
    location: 'b9ab1d10-7108-49e7-a2d2-8ab956de1247',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsDelete(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1WarehousesLocationsDeleteRequest](../../Models/Operations/PublicApiV1WarehousesLocationsDeleteRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1WarehousesLocationsDeleteResponse](../../Models/Operations/PublicApiV1WarehousesLocationsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesLocationsShow

Retrieve one location of a warehouse by its `id`, with its code, its name, its status and the location it hangs from when it is not a root one. It is resolved by the DOUBLE key company and warehouse: a location of another company, and one that exists but belongs to a different warehouse of yours, both answer exactly like one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.show" method="get" path="/companies/{company}/warehouses/{warehouse}/locations/{location}" -->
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



$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsShow(
    company: 'dffdbc0f-8d11-4f99-b8f2-9d9057e7a5df',
    warehouse: '15951311-56e4-4ad9-a063-99d9c24f3791',
    location: 'c851a3de-84d9-4b71-9d8f-bb99062bf8f3',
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
| `location`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the warehouse location.                                                                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1WarehousesLocationsShowResponse](../../Models/Operations/PublicApiV1WarehousesLocationsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1WarehousesLocationsUpdate

Rename a location of a warehouse: its code and its name. Neither the warehouse it belongs to nor the location it hangs from are part of the body — moving a location inside the hierarchy is not published in this version. The code keeps being unique per warehouse among the active locations. An archived location, and one whose warehouse has been archived, reject the call as a business rule violation with 422. Returns the location as it is left.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.update" method="patch" path="/companies/{company}/warehouses/{warehouse}/locations/{location}" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsUpdateRequest(
    company: 'e6946ca5-6e57-405f-8829-42d0486ef5b7',
    warehouse: '3e351299-0013-4a98-a877-0354486d65c6',
    location: '1a9ad50b-d07f-4257-aba0-3e5cb1b62e98',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateWarehouseLocationRequest(
        name: 'Pasillo A (picking)',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1WarehousesLocationsUpdateRequest](../../Models/Operations/PublicApiV1WarehousesLocationsUpdateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1WarehousesLocationsUpdateResponse](../../Models/Operations/PublicApiV1WarehousesLocationsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesLocationsCreate

Add a location to a warehouse: code, name and optionally its parent location; returns the location with its public id.
- The hierarchy is ONE level deep: a third level is 422 as a business rule violation.
- The code is up to 20 characters and unique per WAREHOUSE among active locations; a repeat is 422 naming `code`.
- The parent must belong to the same warehouse.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '04800854-7e59-4373-b306-66346de60414',
    warehouse: 'd76d9c37-1d1f-4ab0-aed6-d6cc38132f48',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: 'b6dbe281-a1fe-445f-9c1e-ea3c293b099c',
    warehouse: '2ec3693d-50cb-42f2-99e8-59125ad81e54',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: child

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="child" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '5b4d8500-8330-41e7-9cb8-58677cda1f92',
    warehouse: 'd43136cb-b989-431a-a8b3-aa3cc5a1ea56',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: 'EST-A1',
        name: 'Estantería A1',
        parentId: '01935a7e-2d5e-7c32-8f94-0a1b2c3d4e02',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '5b4d8500-8330-41e7-9cb8-58677cda1f92',
    warehouse: 'd43136cb-b989-431a-a8b3-aa3cc5a1ea56',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '1d7dfd1d-e8cf-4125-abc5-2559e30958dd',
    warehouse: '4f2fe28a-e9d5-4b3e-82c7-a516ab67f757',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '573d5e33-78b2-425f-b85c-3eb0e44f6267',
    warehouse: 'c55269b7-cf85-43cc-9450-d13c7c647067',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '59d820b2-0cc5-4253-bbc1-cd7394c1c52d',
    warehouse: '78e6614a-053b-4520-bfe9-11c07238183e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '6a43b38d-14b7-4a77-8edc-8310ce9d1711',
    warehouse: 'de2c60df-1d01-4dcf-985a-c7323246c12d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: root

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="root" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: '6a43b38d-14b7-4a77-8edc-8310ce9d1711',
    warehouse: 'de2c60df-1d01-4dcf-985a-c7323246c12d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: 'PAS-A',
        name: 'Pasillo A',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.create" method="post" path="/companies/{company}/warehouses/{warehouse}/locations" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsCreateRequest(
    company: 'f612ec36-0352-4904-aad8-074473cde5a7',
    warehouse: '9dc3df28-4c3a-4371-adf6-5f5744fdc988',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateWarehouseLocationRequest(
        code: '<value>',
        name: '<value>',
    ),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1WarehousesLocationsCreateRequest](../../Models/Operations/PublicApiV1WarehousesLocationsCreateRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1WarehousesLocationsCreateResponse](../../Models/Operations/PublicApiV1WarehousesLocationsCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehousesLocationsList

List the locations of one warehouse — its aisles, shelves or bays — with cursor-based pagination, taking the warehouse from the path. Filter by status and by parent location to walk the hierarchy one level at a time, and sort by creation, code or name. Archived locations are returned as well: filter by status when you only want the ones in use. An archived warehouse still serves its locations, and a warehouse of another company answers as not found.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouses.locations.list" method="get" path="/companies/{company}/warehouses/{warehouse}/locations" -->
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

$request = new Operations\PublicApiV1WarehousesLocationsListRequest(
    company: 'a87bca3b-e1da-4ede-87b8-f06b31de6320',
    warehouse: '232c9993-b057-4b82-82b9-1da83004cc06',
    sort: Operations\PublicApiV1WarehousesLocationsListSort::MinusCreated,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->warehouses->locations->publicApiV1WarehousesLocationsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                    | Type                                                                                                                         | Required                                                                                                                     | Description                                                                                                                  |
| ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                   | [Operations\PublicApiV1WarehousesLocationsListRequest](../../Models/Operations/PublicApiV1WarehousesLocationsListRequest.md) | :heavy_check_mark:                                                                                                           | The request object to use for the request.                                                                                   |

### Response

**[?Operations\PublicApiV1WarehousesLocationsListResponse](../../Models/Operations/PublicApiV1WarehousesLocationsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
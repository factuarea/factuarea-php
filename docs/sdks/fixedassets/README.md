# FixedAssets

## Overview

### Available Operations

* [publicApiV1FixedAssetsCreate](#publicapiv1fixedassetscreate) - Create a fixed asset
* [publicApiV1FixedAssetsList](#publicapiv1fixedassetslist) - List fixed assets
* [publicApiV1FixedAssetsDelete](#publicapiv1fixedassetsdelete) - Delete a fixed asset
* [publicApiV1FixedAssetsShow](#publicapiv1fixedassetsshow) - Retrieve a fixed asset
* [publicApiV1FixedAssetsUpdate](#publicapiv1fixedassetsupdate) - Update a fixed asset
* [publicApiV1FixedAssetsDispose](#publicapiv1fixedassetsdispose) - Dispose of a fixed asset

## publicApiV1FixedAssetsCreate

Register a fixed asset and compute its straight-line amortization plan.
- Required: `name`, `asset_type`, `in_service_from`, `depreciation_rate`, `business_use_percent`, and `amortizable_value` unless `origin` is sent.
- With `origin` (`purchase_invoice_id` and `line_index`) the value is DERIVED from that expense line and any `amortizable_value` sent is ignored; a line has only one asset (422 `fixed_asset_origin_line_taken`).
- `already_amortized_amount` and `already_amortized_until` are sent together.
- Responds 201 with the asset and a `Location` header.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="api_key_expired" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '436f9bda-c320-4023-8c58-7ab647249c11',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="api_key_revoked" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '16e47ba4-1a2b-4c7e-8523-beffa3f40c08',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '0484fa16-16ea-4797-9d88-b592541f61b5',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="invalid_api_key" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '0cf3afc2-735e-48a8-9ed5-14e537cff53b',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="ip_not_allowed" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '318b2b66-638b-4c03-be0b-b3c043523432',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="missing_api_key" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '1723567d-f9e3-4e9b-92f4-6e5f75762605',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="retired_active_profile_header" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: 'e3046a40-06f2-4f05-8657-0dd75662ec67',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="success" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: '97d88b59-2541-4f61-8b54-f54c757a849e',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.create" method="post" path="/companies/{company}/fixed-assets" example="unsupported_api_version" -->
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

$body = new Components\CreateFixedAssetRequest(
    name: '<value>',
    assetType: Components\CreateFixedAssetRequestAssetType::OliveGrove,
    inServiceFrom: LocalDate::parse('2024-07-27'),
    depreciationRate: 2677.81,
    businessUsePercent: 6859.05,
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsCreate(
    company: 'f54c757a-849e-4317-9235-67df9e3e9b2f',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateFixedAssetRequest](../../Models/Components/CreateFixedAssetRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1FixedAssetsCreateResponse](../../Models/Operations/PublicApiV1FixedAssetsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1FixedAssetsList

List the fixed assets (bienes de inversión) of the company with cursor-based pagination, newest first.
- Filters: `status` (`draft`, `amortizing`, `amortized`, `disposed`; `status[in]` takes a comma-separated list), `asset_type`, `purchase_invoice_id` (the assets whose origin is that expense) and `search` (name, origin expense number or supplier name).
- Pagination is forward only: `limit` and `starting_after`.
- Each row carries the figures of the asset but not its `plan` or `history`: retrieve one asset for those.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.list" method="get" path="/companies/{company}/fixed-assets" example="success" -->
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

$request = new Operations\PublicApiV1FixedAssetsListRequest(
    company: '904241fb-920a-45d6-9bb8-ba8c6be1302d',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\PublicApiV1FixedAssetsListRequest](../../Models/Operations/PublicApiV1FixedAssetsListRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\PublicApiV1FixedAssetsListResponse](../../Models/Operations/PublicApiV1FixedAssetsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1FixedAssetsDelete

Delete a fixed asset together with its plan, quotas and history. IRREVERSIBLE, so an `Idempotency-Key` is required; responds 204 without a body.
- An asset with quotas already included in a filed modelo 130 cannot be deleted (422 `fixed_asset_has_declared_quotas`): dispose of it instead.
- Deleting an expense that is still a draft also deletes the assets that originated from its lines.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.delete" method="delete" path="/companies/{company}/fixed-assets/{fixed_asset}" -->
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



$response = $sdk->fixedAssets->publicApiV1FixedAssetsDelete(
    company: '6115bace-fd5b-40f8-b25e-9b62968b27eb',
    fixedAsset: '142a22e7-5d30-4c15-8b71-4c10d29c8300',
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
| `fixedAsset`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the fixed asset.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1FixedAssetsDeleteResponse](../../Models/Operations/PublicApiV1FixedAssetsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1FixedAssetsShow

Retrieve a fixed asset by its `id`, with its amortization plan by year and quarter (`plan`) and its history (`history`, in chronological order).
- `status` is the effective status today: an `amortizing` asset whose plan has ended reads as `amortized`.
- A quarter marked `declared` is already included in a filed modelo 130 and is frozen.
- An asset of another company answers 404 `fixed_asset_not_found`, the same as one that does not exist.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.show" method="get" path="/companies/{company}/fixed-assets/{fixed_asset}" example="success" -->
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



$response = $sdk->fixedAssets->publicApiV1FixedAssetsShow(
    company: '20df78fc-dab9-4c39-bb1d-018f550d5b11',
    fixedAsset: 'b3c32fd7-1ec7-41da-87f9-481ef7379962',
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
| `fixedAsset`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the fixed asset.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1FixedAssetsShowResponse](../../Models/Operations/PublicApiV1FixedAssetsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1FixedAssetsUpdate

Partially update a fixed asset; only the fields sent change, and only the quotas not yet declared in a filed modelo 130 are recalculated.
- Only `already_amortized_amount` and `already_amortized_until` accept `null`.
- With declared quotas, `in_service_from` (422 `fixed_asset_in_service_date_locked`) and the previously amortized amount cannot change.
- A disposed asset cannot be edited (422 `fixed_asset_disposed`); the origin cannot be changed.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.update" method="patch" path="/companies/{company}/fixed-assets/{fixed_asset}" example="success" -->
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

$request = new Operations\PublicApiV1FixedAssetsUpdateRequest(
    company: '1abc2581-37ca-477f-b5f1-d9b87d26468c',
    fixedAsset: 'cd75aff3-224f-4472-852a-2b59b83672ce',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\PublicApiV1FixedAssetsUpdateRequest](../../Models/Operations/PublicApiV1FixedAssetsUpdateRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\PublicApiV1FixedAssetsUpdateResponse](../../Models/Operations/PublicApiV1FixedAssetsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1FixedAssetsDispose

Dispose of a fixed asset: its plan is cut at `disposed_on` and its status becomes `disposed`. IRREVERSIBLE: there is no operation that reopens a disposed asset, so an `Idempotency-Key` is required.
- `disposed_on` (`Y-m-d`) and `reason` (`disposal` or `sale`) are required; `sale_amount` is required when `reason` is `sale` and must be omitted otherwise (422 `fixed_asset_disposal_invalid`).
- The date cannot precede the start of use of the asset or the last declared quarter.
- A second disposal is rejected with 422 `fixed_asset_disposed`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '005a414f-bc3d-42a7-a988-aedeab6e1fd6',
    fixedAsset: '51dfd840-f7dc-48a5-94c3-a2be0b0df7ce',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '991c066b-e29c-4e14-93ef-e0bb006db81c',
    fixedAsset: '07bc6616-47f5-443d-b870-d4c1b9c4069b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '94d9f21f-eb2b-4139-851d-d0bec0b142bc',
    fixedAsset: 'c008a2c2-b551-4c98-b55e-9ab818ab7e1f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: 'd08ae6ac-5811-4902-b421-55d09a047738',
    fixedAsset: 'f0b1d403-694c-41a6-8ebf-a5ab61f8ebec',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '6bd696f5-13f7-4316-b909-8a36a3421b45',
    fixedAsset: '627543ef-62e7-4e29-a018-7c694b183266',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: 'a3d4515c-ae16-4b52-900f-794e3ad944e2',
    fixedAsset: 'f2e8fd71-8bc1-4b42-bb4d-bdd9d96de1b1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '5ad923a8-b47e-4663-89b1-16e475ae3af1',
    fixedAsset: '23a4c924-49e5-4101-9a13-7bf11e0d9826',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="success" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: 'b2b13951-dd0b-4ec0-ab14-2bc0c008a2c2',
    fixedAsset: '551c9855-e9ab-4818-aab7-e1ff65983b90',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.fixed_assets.dispose" method="post" path="/companies/{company}/fixed-assets/{fixed_asset}/dispose" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1FixedAssetsDisposeRequest(
    company: '65983b90-ba3d-4451-b5ca-e16b5200f794',
    fixedAsset: '3ad944e2-7f2e-48fd-a718-bc1b42b4dbdd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\DisposeFixedAssetRequest(
        disposedOn: LocalDate::parse('2025-01-03'),
        reason: Components\DisposeFixedAssetRequestReason::Sale,
    ),
);

$response = $sdk->fixedAssets->publicApiV1FixedAssetsDispose(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1FixedAssetsDisposeRequest](../../Models/Operations/PublicApiV1FixedAssetsDisposeRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1FixedAssetsDisposeResponse](../../Models/Operations/PublicApiV1FixedAssetsDisposeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
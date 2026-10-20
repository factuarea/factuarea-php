# Storefront.CatalogSelections

## Overview

### Available Operations

* [publicApiV1StorefrontCatalogSelectionsResolve](#publicapiv1storefrontcatalogselectionsresolve) - Resolve a storefront catalog selection

## publicApiV1StorefrontCatalogSelectionsResolve

Resolve a shopper selection (article, variant, presentation, configuration, option values) into the target and whether it CAN BE OFFERED; authenticated with the publishable storefront key. A read sent as POST, needing no idempotency key.
- A combination that cannot be offered is not an error: 200 with the offerable flag false and a reason code.
- Also returns pending option groups, whether the selection is complete and how the company resolves its catalog (exact list or open cross).
- A reference of another company answers as not found.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.catalog_selections.resolve" method="post" path="/companies/{company}/storefront/catalog-selections/resolve" example="api_key_expired" -->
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

$body = new Components\ResolveStorefrontCatalogSelectionRequest(
    productId: '7214ad55-aed9-42f3-bd9f-4338845672c9',
);

$response = $sdk->storefront->catalogSelections->publicApiV1StorefrontCatalogSelectionsResolve(
    company: '8f155708-c913-4fba-a585-01dd3a578faf',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.catalog_selections.resolve" method="post" path="/companies/{company}/storefront/catalog-selections/resolve" example="api_key_revoked" -->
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

$body = new Components\ResolveStorefrontCatalogSelectionRequest(
    productId: '7214ad55-aed9-42f3-bd9f-4338845672c9',
);

$response = $sdk->storefront->catalogSelections->publicApiV1StorefrontCatalogSelectionsResolve(
    company: '978f1fe0-b938-47ef-93d8-883039206192',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.catalog_selections.resolve" method="post" path="/companies/{company}/storefront/catalog-selections/resolve" example="invalid_api_key" -->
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

$body = new Components\ResolveStorefrontCatalogSelectionRequest(
    productId: '7214ad55-aed9-42f3-bd9f-4338845672c9',
);

$response = $sdk->storefront->catalogSelections->publicApiV1StorefrontCatalogSelectionsResolve(
    company: '840ca573-b7ff-41a7-979d-43df46e8a408',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.catalog_selections.resolve" method="post" path="/companies/{company}/storefront/catalog-selections/resolve" example="ip_not_allowed" -->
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

$body = new Components\ResolveStorefrontCatalogSelectionRequest(
    productId: '7214ad55-aed9-42f3-bd9f-4338845672c9',
);

$response = $sdk->storefront->catalogSelections->publicApiV1StorefrontCatalogSelectionsResolve(
    company: 'c0286171-14ef-475e-a67c-6d0989728639',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.catalog_selections.resolve" method="post" path="/companies/{company}/storefront/catalog-selections/resolve" example="missing_api_key" -->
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

$body = new Components\ResolveStorefrontCatalogSelectionRequest(
    productId: '7214ad55-aed9-42f3-bd9f-4338845672c9',
);

$response = $sdk->storefront->catalogSelections->publicApiV1StorefrontCatalogSelectionsResolve(
    company: '5e6c4554-9ee1-4211-96b7-94008dbfe1da',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\ResolveStorefrontCatalogSelectionRequest](../../Models/Components/ResolveStorefrontCatalogSelectionRequest.md)                                                                                                                                                                                                                                                   | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StorefrontCatalogSelectionsResolveResponse](../../Models/Operations/PublicApiV1StorefrontCatalogSelectionsResolveResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
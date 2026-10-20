# Storefront.Prices

## Overview

### Available Operations

* [publicApiV1StorefrontPricesBulkResolve](#publicapiv1storefrontpricesbulkresolve) - Resolve storefront prices in bulk
* [publicApiV1StorefrontPricesResolve](#publicapiv1storefrontpricesresolve) - Resolve a storefront price

## publicApiV1StorefrontPricesBulkResolve

Resolve the price of a whole cart in ONE request, up to 50 selections, with the same shape as the single resolution; authenticated with the publishable storefront key.
- Failures are reported BY INDEX: each entry returns its price or an error code and message, in the order sent.
- More than 50 selections is a validation error and resolves nothing; the result is a preview, the order line is priced again at creation.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.bulk_resolve" method="post" path="/companies/{company}/storefront/prices/bulk-resolve" example="api_key_expired" -->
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

$body = new Components\BulkResolveStorefrontPricesRequest(
    selections: [
        new Components\BulkResolveStorefrontPricesRequestSelection(
            productId: 'f9436625-4bfe-433e-813c-21101a7c6f16',
            quantity: 6367.43,
        ),
    ],
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesBulkResolve(
    company: '714d7854-c189-4c39-a738-266b9876af75',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.bulk_resolve" method="post" path="/companies/{company}/storefront/prices/bulk-resolve" example="api_key_revoked" -->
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

$body = new Components\BulkResolveStorefrontPricesRequest(
    selections: [
        new Components\BulkResolveStorefrontPricesRequestSelection(
            productId: 'f9436625-4bfe-433e-813c-21101a7c6f16',
            quantity: 6367.43,
        ),
    ],
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesBulkResolve(
    company: '308101bd-f8d3-46f9-b1a8-4132111fdbec',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.bulk_resolve" method="post" path="/companies/{company}/storefront/prices/bulk-resolve" example="invalid_api_key" -->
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

$body = new Components\BulkResolveStorefrontPricesRequest(
    selections: [
        new Components\BulkResolveStorefrontPricesRequestSelection(
            productId: 'f9436625-4bfe-433e-813c-21101a7c6f16',
            quantity: 6367.43,
        ),
    ],
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesBulkResolve(
    company: '83584713-1645-45e6-9a38-a22356200147',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.bulk_resolve" method="post" path="/companies/{company}/storefront/prices/bulk-resolve" example="ip_not_allowed" -->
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

$body = new Components\BulkResolveStorefrontPricesRequest(
    selections: [
        new Components\BulkResolveStorefrontPricesRequestSelection(
            productId: 'f9436625-4bfe-433e-813c-21101a7c6f16',
            quantity: 6367.43,
        ),
    ],
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesBulkResolve(
    company: '6332058e-b180-49de-8d97-a433e8e1a2e5',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.bulk_resolve" method="post" path="/companies/{company}/storefront/prices/bulk-resolve" example="missing_api_key" -->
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

$body = new Components\BulkResolveStorefrontPricesRequest(
    selections: [
        new Components\BulkResolveStorefrontPricesRequestSelection(
            productId: 'f9436625-4bfe-433e-813c-21101a7c6f16',
            quantity: 6367.43,
        ),
    ],
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesBulkResolve(
    company: '540f90f9-2754-4073-b024-4f767c7e5ecc',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\BulkResolveStorefrontPricesRequest](../../Models/Components/BulkResolveStorefrontPricesRequest.md)                                                                                                                                                                                                                                                               | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StorefrontPricesBulkResolveResponse](../../Models/Operations/PublicApiV1StorefrontPricesBulkResolveResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StorefrontPricesResolve

Resolve the price of ONE shopper selection with the merchant's pricing engine; authenticated with the publishable storefront key. A read sent as POST that creates nothing and needs no idempotency key.
- Returns unit price, currency, unit code and semantics, quantity, applicable tax and line total as decimal strings; it hides the price list, source amount and adjustments.
- A PREVIEW: the price is the server's and is resolved again at order creation, so it can legitimately change.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.resolve" method="post" path="/companies/{company}/storefront/prices/resolve" example="api_key_expired" -->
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

$body = new Components\ResolveStorefrontPriceRequest(
    productId: 'ec8378d3-0201-48b6-98f3-2a0677714381',
    quantity: 5767.76,
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesResolve(
    company: '3492e58b-a63f-4c8a-ab4e-619095f5e153',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.resolve" method="post" path="/companies/{company}/storefront/prices/resolve" example="api_key_revoked" -->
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

$body = new Components\ResolveStorefrontPriceRequest(
    productId: 'ec8378d3-0201-48b6-98f3-2a0677714381',
    quantity: 5767.76,
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesResolve(
    company: 'd529e48e-a9e7-4e30-a5d1-a7298c785020',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.resolve" method="post" path="/companies/{company}/storefront/prices/resolve" example="invalid_api_key" -->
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

$body = new Components\ResolveStorefrontPriceRequest(
    productId: 'ec8378d3-0201-48b6-98f3-2a0677714381',
    quantity: 5767.76,
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesResolve(
    company: '6b0e8a92-5a98-4d93-a97d-a86bcd415307',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.resolve" method="post" path="/companies/{company}/storefront/prices/resolve" example="ip_not_allowed" -->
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

$body = new Components\ResolveStorefrontPriceRequest(
    productId: 'ec8378d3-0201-48b6-98f3-2a0677714381',
    quantity: 5767.76,
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesResolve(
    company: 'a6b38b5b-a2ba-49eb-b895-880184dd7e97',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.prices.resolve" method="post" path="/companies/{company}/storefront/prices/resolve" example="missing_api_key" -->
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

$body = new Components\ResolveStorefrontPriceRequest(
    productId: 'ec8378d3-0201-48b6-98f3-2a0677714381',
    quantity: 5767.76,
);

$response = $sdk->storefront->prices->publicApiV1StorefrontPricesResolve(
    company: 'd4677a60-1ed8-4856-9ec6-d92ab3c5b7b0',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\ResolveStorefrontPriceRequest](../../Models/Components/ResolveStorefrontPriceRequest.md)                                                                                                                                                                                                                                                                         | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StorefrontPricesResolveResponse](../../Models/Operations/PublicApiV1StorefrontPricesResolveResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
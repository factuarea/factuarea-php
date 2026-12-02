# Products.Variants

## Overview

### Available Operations

* [publicApiV1ProductsVariantsCreate](#publicapiv1productsvariantscreate) - Create a product variant
* [publicApiV1ProductsVariantsList](#publicapiv1productsvariantslist) - List product variants
* [publicApiV1ProductsVariantsDelete](#publicapiv1productsvariantsdelete) - Delete a product variant
* [publicApiV1ProductsVariantsUpdate](#publicapiv1productsvariantsupdate) - Update a product variant

## publicApiV1ProductsVariantsCreate

Create a variant under a product with its own SKU, barcode, optional price override and stock settings.

### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.create" method="post" path="/companies/{company}/products/{product}/variants" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1ProductsVariantsCreateRequest(
    company: 'Rolfson and Sons',
    product: 'Refined Soft Sausages',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateProductVariantRequest(
        name: '<value>',
        manageStock: false,
        stock: 3658.66,
    ),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.create" method="post" path="/companies/{company}/products/{product}/variants" example="success" -->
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

$request = new Operations\PublicApiV1ProductsVariantsCreateRequest(
    company: 'Hilll, Nienow and Nitzsche',
    product: 'Oriental Plastic Hat',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateProductVariantRequest(
        name: '<value>',
        manageStock: false,
        stock: 3658.66,
    ),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1ProductsVariantsCreateRequest](../../Models/Operations/PublicApiV1ProductsVariantsCreateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1ProductsVariantsCreateResponse](../../Models/Operations/PublicApiV1ProductsVariantsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1ProductsVariantsList

List the variants configured for a product, including optional price and stock overrides.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.list" method="get" path="/companies/{company}/products/{product}/variants" example="success" -->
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

$request = new Operations\PublicApiV1ProductsVariantsListRequest(
    company: 'Littel - Berge',
    product: 'Ergonomic Metal Ball',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1ProductsVariantsListRequest](../../Models/Operations/PublicApiV1ProductsVariantsListRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1ProductsVariantsListResponse](../../Models/Operations/PublicApiV1ProductsVariantsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ProductsVariantsDelete

Retire a product variant while preserving the immutable snapshots stored on historical documents. A variant cannot be retired while it is on a stock transfer line (422 `business_rule_violation`, subcode `catalog_selection_referenced_by_stock_transfer`) or while a pack uses it or its combination (subcode `variant_in_packs`).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.delete" method="delete" path="/companies/{company}/products/{product}/variants/{variant}" -->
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

$request = new Operations\PublicApiV1ProductsVariantsDeleteRequest(
    company: 'Hahn LLC',
    product: 'Handmade Fresh Sausages',
    variant: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsDelete(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1ProductsVariantsDeleteRequest](../../Models/Operations/PublicApiV1ProductsVariantsDeleteRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1ProductsVariantsDeleteResponse](../../Models/Operations/PublicApiV1ProductsVariantsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1ProductsVariantsUpdate

Update the selected product variant and its optional price or stock overrides.
- `manage_stock` sets where the variant takes its stock from: its own (`true`) or the stock of the product (`false`).
- Changing it is rejected with 422 `variant_stock_mode_change_blocked` while stock, reservations, delivery notes or transfers in transit still depend on the current mode; the `subcode` names the cause.

### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.update" method="patch" path="/companies/{company}/products/{product}/variants/{variant}" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1ProductsVariantsUpdateRequest(
    company: 'Bernier, Kilback and Stracke',
    product: 'Bespoke Granite Soap',
    variant: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateProductVariantRequest(
        name: '<value>',
        manageStock: false,
        stock: 7261.71,
    ),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.products.variants.update" method="patch" path="/companies/{company}/products/{product}/variants/{variant}" example="success" -->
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

$request = new Operations\PublicApiV1ProductsVariantsUpdateRequest(
    company: 'Reinger, Hodkiewicz and Konopelski',
    product: 'Handmade Granite Tuna',
    variant: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateProductVariantRequest(
        name: '<value>',
        manageStock: false,
        stock: 7261.71,
    ),
);

$response = $sdk->products->variants->publicApiV1ProductsVariantsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1ProductsVariantsUpdateRequest](../../Models/Operations/PublicApiV1ProductsVariantsUpdateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1ProductsVariantsUpdateResponse](../../Models/Operations/PublicApiV1ProductsVariantsUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
# PurchaseReorderSuggestions

## Overview

### Available Operations

* [publicApiV1PurchaseReorderSuggestionsAccept](#publicapiv1purchasereordersuggestionsaccept) - Accept a reorder suggestion
* [publicApiV1PurchaseReorderSuggestionsList](#publicapiv1purchasereordersuggestionslist) - List reorder suggestions
* [publicApiV1PurchaseReorderSuggestionsPreview](#publicapiv1purchasereordersuggestionspreview) - Preview the drafts of a reorder acceptance

## publicApiV1PurchaseReorderSuggestionsAccept

Turn a reorder suggestion into DRAFT purchase orders, one per supplier and destination warehouse, with origin `reorder`; drafts are born complete (destination warehouse, expected date, VAT per line).
- An article of another company rejects the request; one that cannot be ordered is left out in `failures` with its `code`, without aborting the rest.
- Accepting again creates no second set while those drafts are open: each article is left out with `code` `already_on_order`.
- A simultaneous acceptance of the same company answers 409; `Idempotency-Key` is optional and honoured.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="api_key_expired" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '55c8665a-8e90-4870-b9f4-9548696758dc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="api_key_revoked" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '53783685-a204-4daf-934b-3fb22faca665',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="factuarea_version_invalid_format" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '7a013b7d-fc86-46c7-bdef-a490d908c2b9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="invalid_api_key" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: 'dbd2cdcc-c8ff-44e1-89aa-3e43e02a498d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="ip_not_allowed" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '85116c10-3ca6-4eb5-b2e0-c0afdaaaace4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="missing_api_key" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '31817a0b-244d-4441-9809-c219709d480b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="retired_active_profile_header" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '9a4f1b30-bb6e-4c5c-9924-03bede3cf001',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.accept" method="post" path="/companies/{company}/purchase-reorder-suggestions/accept" example="unsupported_api_version" -->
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

$body = new Components\AcceptPurchaseReorderSuggestionRequest(
    items: [
        new Components\AcceptPurchaseReorderSuggestionRequestItem(
            productId: 'a4f1b30b-b6ec-45c9-9240-3bede3cf0015',
            quantity: 6706.55,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsAccept(
    company: '0e131817-a0b2-444d-a441-809c219709d4',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\AcceptPurchaseReorderSuggestionRequest](../../Models/Components/AcceptPurchaseReorderSuggestionRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1PurchaseReorderSuggestionsAcceptResponse](../../Models/Operations/PublicApiV1PurchaseReorderSuggestionsAcceptResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PurchaseReorderSuggestionsList

Read which articles are below their reorder point or minimum and what to buy, ordered by urgency: stock state, trigger, suggested quantity in the PURCHASE unit of the chosen offer (whole for count units), supplier, cost, VAT and expected date.
- `status` is `to_order`, `already_on_order` or `to_resolve`, with `not_actionable_code`; the envelope counts each group and flags `truncated` past 500 lines.
- `include` adds `stock`, `incoming`, `demand` (needs `sales_orders:read`), `offers` and `coverage`; an unknown block returns 422 `invalid_param_value`.
- Not paginated; `supplier_id` narrows it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.list" method="get" path="/companies/{company}/purchase-reorder-suggestions" -->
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



$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsList(
    company: '8a6908a8-43bf-48e6-9027-5f6b2baad43a',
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
| `supplierId`                                                                                                                                                                                                                                                                                                                                                                 | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Public ID of the supplier whose preferred offers narrow the report. The report is not paginated: it is returned complete.                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `include`                                                                                                                                                                                                                                                                                                                                                                    | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Optional blocks per line, comma-separated: `stock`, `incoming`, `demand` (needs `sales_orders:read`), `offers`, `coverage`. A block not asked for is `null`; an unknown one returns 422.                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReorderSuggestionsListResponse](../../Models/Operations/PublicApiV1PurchaseReorderSuggestionsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PurchaseReorderSuggestionsPreview

Compute the DRAFT purchase orders that accepting the same body would create, without writing anything: no order, no number, no event. A read, even though it is a POST.
- Each draft has its supplier, destination warehouse, expected date and lead time, lines with `conversion_factor`, `tax_rate` and `tax_source`, and amounts; `omitted` lists what would be left out with its `code`.
- What is previewed is what accepting the same body creates.
- At most 100 items, each article once; no `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="api_key_expired" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: '1edcfa78-9355-4974-b2c9-ddb12fae6b8f',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="api_key_revoked" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: '1f818a63-e493-4ede-bf7c-b656e8ad3304',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: '8dfe92fe-adc0-4394-9193-acb232a207ec',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="invalid_api_key" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: 'e1846e96-466c-4e56-9721-92590e8b62ab',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="ip_not_allowed" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: '34bedd32-3f5b-4d9f-be59-235221fd7b76',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="missing_api_key" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: 'dd429623-ddba-497e-b3c8-bbc89f88a478',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="retired_active_profile_header" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: '8227d133-eb70-4803-87ea-757efaab9849',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.purchase_reorder_suggestions.preview" method="post" path="/companies/{company}/purchase-reorder-suggestions/preview" example="unsupported_api_version" -->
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

$body = new Components\PreviewPurchaseReorderSuggestionRequest(
    items: [
        new Components\PreviewPurchaseReorderSuggestionRequestItem(
            productId: '227d133e-b708-4037-aea7-57efaab98493',
            quantity: 8424.09,
        ),
    ],
);

$response = $sdk->purchaseReorderSuggestions->publicApiV1PurchaseReorderSuggestionsPreview(
    company: 'da5b04b1-21a8-47fa-b8f6-69ea02c76b42',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\PreviewPurchaseReorderSuggestionRequest](../../Models/Components/PreviewPurchaseReorderSuggestionRequest.md)                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PurchaseReorderSuggestionsPreviewResponse](../../Models/Operations/PublicApiV1PurchaseReorderSuggestionsPreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
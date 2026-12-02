# StockMovements

## Overview

### Available Operations

* [publicApiV1StockMovementsList](#publicapiv1stockmovementslist) - List the stock movements of the company

## publicApiV1StockMovementsList

Read the append-only stock ledger of the WHOLE company, newest first, to audit inventory without walking the catalog product by product.
- Each row is a product ledger row plus `product_id`, `product_name` and `product_sku`.
- Filters: `product_id` and `warehouse_id` (an id of another company gives an empty page), `variant_id` (one variant of `product_id`, so it needs it), `reason` and `source_type` (`eq`/`in`), `source_id` (one document, with a single `source_type`), `direction` (`in`/`out`) and `occurred_at[gte|lte]`.
- Cursor-paginated (`limit` + `starting_after`).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.stock_movements.list" method="get" path="/companies/{company}/stock-movements" example="success" -->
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

$request = new Operations\PublicApiV1StockMovementsListRequest(
    company: 'fb3c357f-be02-4b35-a76c-c103af1e4d88',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->stockMovements->publicApiV1StockMovementsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1StockMovementsListRequest](../../Models/Operations/PublicApiV1StockMovementsListRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1StockMovementsListResponse](../../Models/Operations/PublicApiV1StockMovementsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# Lroe.Epigraphs

## Overview

### Available Operations

* [publicApiV1LroeEpigraphsList](#publicapiv1lroeepigraphslist) - Search the IAE epigraphs

## publicApiV1LroeEpigraphsList

Search the official IAE epigraph list of the LROE by code or description (`q`), optionally by `model` and `taxpayer_kind`.
- Returns at most `limit` epigraphs (default 50, up to 100) and has no cursor: narrow the search with `q`.
- A global catalog, the same for every company: it never answers `lroe_authority_not_bizkaia`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.lroe.epigraphs.list" method="get" path="/companies/{company}/lroe/epigraphs" example="success" -->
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

$request = new Operations\PublicApiV1LroeEpigraphsListRequest(
    company: 'b6b7d6a8-8fe6-405f-a291-0509e62b7e96',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->lroe->epigraphs->publicApiV1LroeEpigraphsList(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\PublicApiV1LroeEpigraphsListRequest](../../Models/Operations/PublicApiV1LroeEpigraphsListRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\PublicApiV1LroeEpigraphsListResponse](../../Models/Operations/PublicApiV1LroeEpigraphsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
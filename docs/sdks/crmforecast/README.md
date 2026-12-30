# CrmForecast

## Overview

### Available Operations

* [exportCrmInsights](#exportcrminsights) - Export a sales report
* [getCrmForecast](#getcrmforecast) - Retrieve the sales forecast
* [getCrmSalesInsights](#getcrmsalesinsights) - Retrieve sales results
* [listStalledOpportunities](#liststalledopportunities) - List stalled opportunities

## exportCrmInsights

Request a CSV or Excel file with a sales report. It takes two requests.
- First send `prepare: true` and an `intentKey`: you get an `effectUuid`.
- Then send the export with that `effectUuid`, the same filters and the `intentKey` as `Idempotency-Key`.
- `202` means the file is being prepared. Read the export until it is ready.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="ExportCrmInsights" method="post" path="/companies/{company}/crm/crminsights/exports" example="factuarea_version_invalid_format" -->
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



$response = $sdk->crmForecast->exportCrmInsights(
    company: 'd103563c-ff78-496a-8986-98e148791818',
    idempotencyKey: '<value>',
    body: new Components\ExportCrmInsightsRequest2(
        effectUuid: '50b55386-3c65-4936-a61c-570f2d101de2',
        filtersJson: '<value>',
        report: Components\ExportCrmInsightsRequestReport2::Sales,
        format: Components\ExportCrmInsightsRequestFormat2::Xlsx,
    ),
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="ExportCrmInsights" method="post" path="/companies/{company}/crm/crminsights/exports" example="retired_active_profile_header" -->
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



$response = $sdk->crmForecast->exportCrmInsights(
    company: 'ebc410fd-81f0-4c92-be70-433aff63d64d',
    idempotencyKey: '<value>',
    body: new Components\ExportCrmInsightsRequest2(
        effectUuid: '50b55386-3c65-4936-a61c-570f2d101de2',
        filtersJson: '<value>',
        report: Components\ExportCrmInsightsRequestReport2::Sales,
        format: Components\ExportCrmInsightsRequestFormat2::Xlsx,
    ),
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="ExportCrmInsights" method="post" path="/companies/{company}/crm/crminsights/exports" example="success" -->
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



$response = $sdk->crmForecast->exportCrmInsights(
    company: 'ca4931f9-03b9-4459-b240-0bbc18dc7292',
    idempotencyKey: '<value>',
    body: new Components\ExportCrmInsightsRequest1(
        intentKey: '<value>',
    ),
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="ExportCrmInsights" method="post" path="/companies/{company}/crm/crminsights/exports" example="unsupported_api_version" -->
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



$response = $sdk->crmForecast->exportCrmInsights(
    company: '76234de2-78af-413b-9091-08006210fc46',
    idempotencyKey: '<value>',
    body: new Components\ExportCrmInsightsRequest2(
        effectUuid: '50b55386-3c65-4936-a61c-570f2d101de2',
        filtersJson: '<value>',
        report: Components\ExportCrmInsightsRequestReport2::Sales,
        format: Components\ExportCrmInsightsRequestFormat2::Xlsx,
    ),
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                             | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Unique key of this write, up to 255 printable ASCII characters. Sending the same key and body again returns the first result without repeating the change.                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\ExportCrmInsightsRequest1\|Components\ExportCrmInsightsRequest2](../../Models/Components/ExportCrmInsightsRequestUnion.md)                                                                                                                                                                                                                                       | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Send either the preparation fields or the execution fields. To retry, send the same values and the same key. The preparation uses its own key.                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\ExportCrmInsightsResponse](../../Models/Operations/ExportCrmInsightsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## getCrmForecast

Return the forecast of a period: open amount, weighted amount and closed sales.
- `period` goes from the first day to the day after the last one, in the time zone of `timezone`.
- Currencies are never added together. An amount you cannot read is `null`, never zero.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetCrmForecast" method="get" path="/companies/{company}/crm/crminsights/forecast" example="success" -->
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

$request = new Operations\GetCrmForecastRequest(
    company: 'febc90f1-3586-4f94-b2ad-f29ad82be1db',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    filtersJson: '<value>',
    period: '<value>',
    timezone: 'Asia/Kathmandu',
);

$response = $sdk->crmForecast->getCrmForecast(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\GetCrmForecastRequest](../../Models/Operations/GetCrmForecastRequest.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\GetCrmForecastResponse](../../Models/Operations/GetCrmForecastResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## getCrmSalesInsights

Return the results of the opportunities closed in a period: win rate, sales cycle, and origin of the sales.
- An opportunity that was reopened no longer counts as closed.
- Currencies are never added together. An amount you cannot read is `null`, never zero.

### Example Usage

<!-- UsageSnippet language="php" operationID="GetCrmSalesInsights" method="get" path="/companies/{company}/crm/crminsights/funnel" example="success" -->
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

$request = new Operations\GetCrmSalesInsightsRequest(
    company: '7b76ea46-5795-4a86-a10d-857ac98e8dbc',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    filtersJson: '<value>',
    cohort: Operations\Cohort::Closed,
    period: '<value>',
    timezone: 'America/Blanc-Sablon',
);

$response = $sdk->crmForecast->getCrmSalesInsights(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\GetCrmSalesInsightsRequest](../../Models/Operations/GetCrmSalesInsightsRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\GetCrmSalesInsightsResponse](../../Models/Operations/GetCrmSalesInsightsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## listStalledOpportunities

Return the open opportunities that have been in the same stage for more than `thresholdDays` days.
- Sort them with `orderBy` and `orderDirection`. A page has between 1 and 100, 25 by default.

### Example Usage

<!-- UsageSnippet language="php" operationID="ListStalledOpportunities" method="get" path="/companies/{company}/crm/crminsights/stalled" example="success" -->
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

$request = new Operations\ListStalledOpportunitiesRequest(
    company: '7bbc8799-b216-4e2b-b9e8-3db507ef69cf',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    filtersJson: '<value>',
    thresholdDays: 912280,
);

$response = $sdk->crmForecast->listStalledOpportunities(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\ListStalledOpportunitiesRequest](../../Models/Operations/ListStalledOpportunitiesRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\ListStalledOpportunitiesResponse](../../Models/Operations/ListStalledOpportunitiesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
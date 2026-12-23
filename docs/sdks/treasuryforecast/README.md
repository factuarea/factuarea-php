# TreasuryForecast

## Overview

### Available Operations

* [publicApiV1TreasuryForecastShow](#publicapiv1treasuryforecastshow) - Retrieve the treasury forecast

## publicApiV1TreasuryForecastShow

Cash forecast for the next 30, 60 or 90 days, week by week, with an `opening_balance` and the lowest projected week. Amounts are decimal strings with two decimals.
- `exact.weeks` holds the weekly columns (`collections`, `recurring`, `payments`, `taxes`, `refunds`, `scheduled`, `detected`, `other`, `net`, `cumulative`); `all_items=true` adds the items behind them.
- `horizon`, `scenario`, `balance` (never stored) and the axis filters narrow it.
- The real balance counts only with `bank_balances:read`; without it and without `balance`, `projected_minimum` is `null`. Requires `treasury:read`.

### Example Usage: all_items

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_forecast.show" method="get" path="/companies/{company}/treasury/forecast" example="all_items" -->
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

$request = new Operations\PublicApiV1TreasuryForecastShowRequest(
    company: '2b578466-0e02-4778-9c5e-f8e701e11a80',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->treasuryForecast->publicApiV1TreasuryForecastShow(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_forecast.show" method="get" path="/companies/{company}/treasury/forecast" example="success" -->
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

$request = new Operations\PublicApiV1TreasuryForecastShowRequest(
    company: '6b585b6c-10ed-41c6-8ded-cff9fff5b190',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->treasuryForecast->publicApiV1TreasuryForecastShow(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1TreasuryForecastShowRequest](../../Models/Operations/PublicApiV1TreasuryForecastShowRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1TreasuryForecastShowResponse](../../Models/Operations/PublicApiV1TreasuryForecastShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
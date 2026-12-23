# TreasuryReports

## Overview

### Available Operations

* [publicApiV1TreasuryReportsBudgetVsActual](#publicapiv1treasuryreportsbudgetvsactual) - Compare the budgets with the real spend
* [publicApiV1TreasuryReportsPosition](#publicapiv1treasuryreportsposition) - Retrieve the treasury position
* [publicApiV1TreasuryReportsRealVsForecast](#publicapiv1treasuryreportsrealvsforecast) - Compare the real cash flow with the forecast
* [publicApiV1TreasuryReportsUnreconciledAging](#publicapiv1treasuryreportsunreconciledaging) - Retrieve the aging of the unreconciled movements

## publicApiV1TreasuryReportsBudgetVsActual

For one period, one line per expense category with a budget in force: `budget`, `actual` (the spend recorded in the bank ledger) and `deviation` (budget minus actual, negative when exceeded), the totals, the largest charge of each category and, with `history_periods` (0 to 12), the previous periods. Amounts are decimal strings.
- `period_type` (`month`, `quarter` or `year`) and `period_start` are required; a start that opens no period answers 422 `business_rule_violation`.
- Requires `treasury:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_reports.budget_vs_actual" method="get" path="/companies/{company}/treasury/reports/budget-vs-actual" example="success" -->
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

$request = new Operations\PublicApiV1TreasuryReportsBudgetVsActualRequest(
    company: '0b975c10-b096-40a9-8f4e-e22467bb74c4',
    periodType: Operations\PublicApiV1TreasuryReportsBudgetVsActualPeriodType::Year,
    periodStart: LocalDate::parse('2026-01-22'),
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->treasuryReports->publicApiV1TreasuryReportsBudgetVsActual(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1TreasuryReportsBudgetVsActualRequest](../../Models/Operations/PublicApiV1TreasuryReportsBudgetVsActualRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1TreasuryReportsBudgetVsActualResponse](../../Models/Operations/PublicApiV1TreasuryReportsBudgetVsActualResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1TreasuryReportsPosition

Balance of every active treasury account grouped by currency, the euro first, with the exact total of each currency (nothing is converted) and the date of each balance. `stale` marks the balances older than the freshness threshold, and the report `as_of` is the date of the oldest one.
- `bank_account_id` limits the report to one account; one of another company answers 404 `bank_account_not_found`.
- It is the only treasury endpoint that publishes the balance of each account, so it requires the `bank_balances:read` scope and answers 403 `insufficient_scope` without it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_reports.position" method="get" path="/companies/{company}/treasury/reports/position" example="success" -->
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



$response = $sdk->treasuryReports->publicApiV1TreasuryReportsPosition(
    company: 'cd020965-e687-4454-921e-8d289dccf993',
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
| `bankAccountId`                                                                                                                                                                                                                                                                                                                                                              | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Id of the treasury account (a UUID v7) to get the position of; omitted, every active account. An account of another company answers 404.                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1TreasuryReportsPositionResponse](../../Models/Operations/PublicApiV1TreasuryReportsPositionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1TreasuryReportsRealVsForecast

Compare, item by item, what was forecast with what the bank ledger really recorded in a range of dates, with the deviation (`|real| - |planned|`) by item, by account and by period. Amounts are decimal strings with two decimals.
- `from` and `to` are required: at most 366 days apart, and `to` is clipped to today. `granularity` is `week` (default) or `month`. `bank_account_id` limits it to one account; one of another company answers 404 `bank_account_not_found`.
- It publishes no account balance.
- Requires the `treasury:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_reports.real_vs_forecast" method="get" path="/companies/{company}/treasury/reports/real-vs-forecast" example="success" -->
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

$request = new Operations\PublicApiV1TreasuryReportsRealVsForecastRequest(
    company: '485722cb-917c-4247-abdb-da7e09c46bc1',
    from: LocalDate::parse('2024-08-02'),
    to: LocalDate::parse('2026-01-19'),
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->treasuryReports->publicApiV1TreasuryReportsRealVsForecast(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1TreasuryReportsRealVsForecastRequest](../../Models/Operations/PublicApiV1TreasuryReportsRealVsForecastRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1TreasuryReportsRealVsForecastResponse](../../Models/Operations/PublicApiV1TreasuryReportsRealVsForecastResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1TreasuryReportsUnreconciledAging

Count and sum of the bank movements still pending reconciliation, in three buckets by the days since the operation date: `0_30`, `31_60` and `over_60` (each with its `date_from` and `date_to`), followed by the totals, the oldest movements and up to three `highlights`.
- `bank_account_id` limits it to one account; one of another company answers 404 `bank_account_not_found`.
- Requires `treasury:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.treasury_reports.unreconciled_aging" method="get" path="/companies/{company}/treasury/reports/unreconciled-aging" example="success" -->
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



$response = $sdk->treasuryReports->publicApiV1TreasuryReportsUnreconciledAging(
    company: 'c7f409a9-a9f6-4fb9-9aed-8313ec2d4cd6',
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
| `bankAccountId`                                                                                                                                                                                                                                                                                                                                                              | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Id of the treasury account (a UUID v7) whose pending movements are wanted; omitted, every account of the company. An account of another company answers 404.                                                                                                                                                                                                                 |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1TreasuryReportsUnreconciledAgingResponse](../../Models/Operations/PublicApiV1TreasuryReportsUnreconciledAgingResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
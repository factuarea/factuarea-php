# CrmSalesGoals

## Overview

### Available Operations

* [crmArchiveSalesGoal](#crmarchivesalesgoal) - Archive a sales goal
* [crmCreateSalesGoal](#crmcreatesalesgoal) - Create a sales goal
* [crmListSalesGoals](#crmlistsalesgoals) - List sales goals
* [crmGetOpportunityHealth](#crmgetopportunityhealth) - Retrieve the health of an opportunity
* [publicApiV1CrmSalesGoalsBreakdown](#publicapiv1crmsalesgoalsbreakdown) - Retrieve the breakdown of a goal
* [crmGetSalesGoalDrillThrough](#crmgetsalesgoaldrillthrough) - List the sales of a goal
* [crmGetSalesGoalProgress](#crmgetsalesgoalprogress) - Retrieve the progress of a goal
* [publicApiV1CrmSalesGoalsSeries](#publicapiv1crmsalesgoalsseries) - Retrieve the evolution of a goal
* [crmUpdateSalesGoal](#crmupdatesalesgoal) - Update a sales goal

## crmArchiveSalesGoal

Archive a sales goal. Its results are kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmArchiveSalesGoal" method="post" path="/companies/{company}/crm/sales-goals/{goal}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmArchiveSalesGoalRequest(
    company: '23914e10-83e9-4c00-b403-d55105b7edb0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '9d82d09f-aa47-4d93-915e-3f0b9ca28918',
    body: new Components\CrmArchiveSalesGoalRequest(
        expectedVersion: 159460,
    ),
);

$response = $sdk->crmSalesGoals->crmArchiveSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmArchiveSalesGoal" method="post" path="/companies/{company}/crm/sales-goals/{goal}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\CrmArchiveSalesGoalRequest(
    company: 'e3533df6-d82c-43eb-8259-911c6b91578a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: 'b161e101-fffa-4c49-b287-2f107dbb812c',
    body: new Components\CrmArchiveSalesGoalRequest(
        expectedVersion: 159460,
    ),
);

$response = $sdk->crmSalesGoals->crmArchiveSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmArchiveSalesGoal" method="post" path="/companies/{company}/crm/sales-goals/{goal}/archive" example="success" -->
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

$request = new Operations\CrmArchiveSalesGoalRequest(
    company: '443d3265-cb60-44aa-926c-33b6c47edc93',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '0aeb7089-44b2-40c8-bc28-b0700967d4e8',
    body: new Components\CrmArchiveSalesGoalRequest(
        expectedVersion: 159460,
    ),
);

$response = $sdk->crmSalesGoals->crmArchiveSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmArchiveSalesGoal" method="post" path="/companies/{company}/crm/sales-goals/{goal}/archive" example="unsupported_api_version" -->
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

$request = new Operations\CrmArchiveSalesGoalRequest(
    company: 'c9a69fcc-651f-4ce0-bc9b-c082a9e71851',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '80ca205f-d27c-4349-977e-9b0cf5274fb7',
    body: new Components\CrmArchiveSalesGoalRequest(
        expectedVersion: 159460,
    ),
);

$response = $sdk->crmSalesGoals->crmArchiveSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmArchiveSalesGoalRequest](../../Models/Operations/CrmArchiveSalesGoalRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmArchiveSalesGoalResponse](../../Models/Operations/CrmArchiveSalesGoalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCreateSalesGoal

Create a goal of revenue, of closed deals or of both, for the company, a team or a person.
- `milestones` are the partial targets of the period.
- `type_weights` sets how much each type of sale counts.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateSalesGoal" method="post" path="/companies/{company}/crm/sales-goals" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmCreateSalesGoalRequest(
    name: '<value>',
    periodStart: '<value>',
    periodEnd: '<value>',
    timezone: 'Asia/Kolkata',
    metric: Components\CrmCreateSalesGoalRequestMetric::Revenue,
    currency: 'Iceland Krona',
    revenueTarget: '<value>',
    closuresTarget: '<value>',
    responsibilityKind: Components\CrmCreateSalesGoalRequestResponsibilityKind::Company,
    responsibilityId: 'de8f79a6-c6bf-4bb8-a3ed-f514e2d26ff3',
    typeWeights: [
        'key' => '<value>',
        'key1' => '<value>',
    ],
    milestones: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->crmSalesGoals->crmCreateSalesGoal(
    company: '1270cecf-4257-4c7b-a81a-d01fc9ede356',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateSalesGoal" method="post" path="/companies/{company}/crm/sales-goals" example="retired_active_profile_header" -->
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

$body = new Components\CrmCreateSalesGoalRequest(
    name: '<value>',
    periodStart: '<value>',
    periodEnd: '<value>',
    timezone: 'Asia/Kolkata',
    metric: Components\CrmCreateSalesGoalRequestMetric::Revenue,
    currency: 'Iceland Krona',
    revenueTarget: '<value>',
    closuresTarget: '<value>',
    responsibilityKind: Components\CrmCreateSalesGoalRequestResponsibilityKind::Company,
    responsibilityId: 'de8f79a6-c6bf-4bb8-a3ed-f514e2d26ff3',
    typeWeights: [
        'key' => '<value>',
        'key1' => '<value>',
    ],
    milestones: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->crmSalesGoals->crmCreateSalesGoal(
    company: '6565c904-1758-4e98-af07-a6f239c5f300',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateSalesGoal" method="post" path="/companies/{company}/crm/sales-goals" example="success" -->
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

$body = new Components\CrmCreateSalesGoalRequest(
    name: '<value>',
    periodStart: '<value>',
    periodEnd: '<value>',
    timezone: 'Asia/Kolkata',
    metric: Components\CrmCreateSalesGoalRequestMetric::Revenue,
    currency: 'Iceland Krona',
    revenueTarget: '<value>',
    closuresTarget: '<value>',
    responsibilityKind: Components\CrmCreateSalesGoalRequestResponsibilityKind::Company,
    responsibilityId: 'de8f79a6-c6bf-4bb8-a3ed-f514e2d26ff3',
    typeWeights: [
        'key' => '<value>',
        'key1' => '<value>',
    ],
    milestones: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->crmSalesGoals->crmCreateSalesGoal(
    company: 'ff5d250c-d786-4fe8-86a6-3a98f90224be',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateSalesGoal" method="post" path="/companies/{company}/crm/sales-goals" example="unsupported_api_version" -->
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

$body = new Components\CrmCreateSalesGoalRequest(
    name: '<value>',
    periodStart: '<value>',
    periodEnd: '<value>',
    timezone: 'Asia/Kolkata',
    metric: Components\CrmCreateSalesGoalRequestMetric::Revenue,
    currency: 'Iceland Krona',
    revenueTarget: '<value>',
    closuresTarget: '<value>',
    responsibilityKind: Components\CrmCreateSalesGoalRequestResponsibilityKind::Company,
    responsibilityId: 'de8f79a6-c6bf-4bb8-a3ed-f514e2d26ff3',
    typeWeights: [
        'key' => '<value>',
        'key1' => '<value>',
    ],
    milestones: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
);

$response = $sdk->crmSalesGoals->crmCreateSalesGoal(
    company: '0279f07e-1c79-466b-9715-859b6df94e0b',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmCreateSalesGoalRequest](../../Models/Components/CrmCreateSalesGoalRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. The server generates the identifier of the new goal.                                                                                                                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmCreateSalesGoalResponse](../../Models/Operations/CrmCreateSalesGoalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListSalesGoals

Return the sales goals you can see, with filters and cursor pagination.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListSalesGoals" method="get" path="/companies/{company}/crm/sales-goals" example="success" -->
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

$request = new Operations\CrmListSalesGoalsRequest(
    company: '8fe48673-a58a-4720-b476-8bda7bcad51e',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmSalesGoals->crmListSalesGoals(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\CrmListSalesGoalsRequest](../../Models/Operations/CrmListSalesGoalsRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\CrmListSalesGoalsResponse](../../Models/Operations/CrmListSalesGoalsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunityHealth

Return whether an opportunity is on track or at risk, and why, with the limits of its stage.
- If the stage has no limits, the result is `unavailable`.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityHealth" method="get" path="/companies/{company}/crm/opportunities/{opportunity}/health" example="success" -->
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



$response = $sdk->crmSalesGoals->crmGetOpportunityHealth(
    company: 'c32a80f9-4409-49dc-8c93-2376acb8a672',
    opportunity: '834ef877-1d8b-4917-ac42-008b261bb42f',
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
| `opportunity`                                                                                                                                                                                                                                                                                                                                                                | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the opportunity.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetOpportunityHealthResponse](../../Models/Operations/CrmGetOpportunityHealthResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmSalesGoalsBreakdown

Return who or what contributes to a goal, for example each person of the team.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-sales-goals.breakdown" method="get" path="/companies/{company}/crm/sales-goals/{goal}/breakdown" example="success" -->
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



$response = $sdk->crmSalesGoals->publicApiV1CrmSalesGoalsBreakdown(
    company: '2296c9cf-fe45-4d77-92d5-90d1a34578bd',
    goal: '98f5c266-0eae-41d7-a1e7-b8776ee7465a',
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
| `goal`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the sales goal.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `by`                                                                                                                                                                                                                                                                                                                                                                         | [?Operations\By](../../Models/Operations/By.md)                                                                                                                                                                                                                                                                                                                              | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1CrmSalesGoalsBreakdownResponse](../../Models/Operations/PublicApiV1CrmSalesGoalsBreakdownResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetSalesGoalDrillThrough

Return the opportunities that count towards a goal, page by page.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetSalesGoalDrillThrough" method="get" path="/companies/{company}/crm/sales-goals/{goal}/drill-through" example="success" -->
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

$request = new Operations\CrmGetSalesGoalDrillThroughRequest(
    company: '1a111831-d531-4f7f-bc3c-7a008a1e93ac',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: 'fdbff169-4d1d-47f6-ac74-11a33b69a2b8',
);

$response = $sdk->crmSalesGoals->crmGetSalesGoalDrillThrough(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\CrmGetSalesGoalDrillThroughRequest](../../Models/Operations/CrmGetSalesGoalDrillThroughRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\CrmGetSalesGoalDrillThroughResponse](../../Models/Operations/CrmGetSalesGoalDrillThroughResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetSalesGoalProgress

Return how much of a goal has been reached and how much is left.
- Currencies are never converted. A figure that cannot be calculated is `unavailable`, never zero.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetSalesGoalProgress" method="get" path="/companies/{company}/crm/sales-goals/{goal}/progress" example="success" -->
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



$response = $sdk->crmSalesGoals->crmGetSalesGoalProgress(
    company: '6254d595-53e0-4902-94f3-f1e8f6a6c7d4',
    goal: 'a66dd356-88b2-49d4-a988-230625476780',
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
| `goal`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the sales goal.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetSalesGoalProgressResponse](../../Models/Operations/CrmGetSalesGoalProgressResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmSalesGoalsSeries

Return the progress of a goal over its period, by day, week or month.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-sales-goals.series" method="get" path="/companies/{company}/crm/sales-goals/{goal}/series" example="success" -->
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

$request = new Operations\PublicApiV1CrmSalesGoalsSeriesRequest(
    company: '2f05eb2e-c72f-4de5-b29e-bd47732e15d3',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: 'c99dafea-95e8-471b-9ff4-d722a76354c1',
);

$response = $sdk->crmSalesGoals->publicApiV1CrmSalesGoalsSeries(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\PublicApiV1CrmSalesGoalsSeriesRequest](../../Models/Operations/PublicApiV1CrmSalesGoalsSeriesRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\PublicApiV1CrmSalesGoalsSeriesResponse](../../Models/Operations/PublicApiV1CrmSalesGoalsSeriesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateSalesGoal

Change a sales goal. Send all its fields, including those that do not change.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateSalesGoal" method="patch" path="/companies/{company}/crm/sales-goals/{goal}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateSalesGoalRequest(
    company: 'ce61be81-0c90-43df-9895-f7a0d82f9502',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: 'e757bfd7-1892-49c4-a49b-425701c32249',
    body: new Components\CrmUpdateSalesGoalRequest(
        expectedVersion: 456206,
        name: '<value>',
        periodStart: '<value>',
        periodEnd: '<value>',
        timezone: 'America/Monterrey',
        metric: Components\CrmUpdateSalesGoalRequestMetric::DealsClosed,
        currency: 'Costa Rican Colon',
        revenueTarget: '<value>',
        closuresTarget: '<value>',
        responsibilityKind: Components\CrmUpdateSalesGoalRequestResponsibilityKind::Company,
        responsibilityId: null,
        typeWeights: [
            'key' => '<value>',
        ],
        milestones: [
            '<value 1>',
            '<value 2>',
        ],
    ),
);

$response = $sdk->crmSalesGoals->crmUpdateSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateSalesGoal" method="patch" path="/companies/{company}/crm/sales-goals/{goal}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateSalesGoalRequest(
    company: 'c8024045-e9da-4a6c-be74-24b949ec7c4c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '7c961a91-cb6a-43d3-92e2-8c5acc30f58f',
    body: new Components\CrmUpdateSalesGoalRequest(
        expectedVersion: 456206,
        name: '<value>',
        periodStart: '<value>',
        periodEnd: '<value>',
        timezone: 'America/Monterrey',
        metric: Components\CrmUpdateSalesGoalRequestMetric::DealsClosed,
        currency: 'Costa Rican Colon',
        revenueTarget: '<value>',
        closuresTarget: '<value>',
        responsibilityKind: Components\CrmUpdateSalesGoalRequestResponsibilityKind::Company,
        responsibilityId: null,
        typeWeights: [
            'key' => '<value>',
        ],
        milestones: [
            '<value 1>',
            '<value 2>',
        ],
    ),
);

$response = $sdk->crmSalesGoals->crmUpdateSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateSalesGoal" method="patch" path="/companies/{company}/crm/sales-goals/{goal}" example="success" -->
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

$request = new Operations\CrmUpdateSalesGoalRequest(
    company: 'fba0b6ff-361a-4c0e-a52f-0d91621d43db',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '030fa0c9-3c51-42f5-9e49-77330314cf17',
    body: new Components\CrmUpdateSalesGoalRequest(
        expectedVersion: 456206,
        name: '<value>',
        periodStart: '<value>',
        periodEnd: '<value>',
        timezone: 'America/Monterrey',
        metric: Components\CrmUpdateSalesGoalRequestMetric::DealsClosed,
        currency: 'Costa Rican Colon',
        revenueTarget: '<value>',
        closuresTarget: '<value>',
        responsibilityKind: Components\CrmUpdateSalesGoalRequestResponsibilityKind::Company,
        responsibilityId: null,
        typeWeights: [
            'key' => '<value>',
        ],
        milestones: [
            '<value 1>',
            '<value 2>',
        ],
    ),
);

$response = $sdk->crmSalesGoals->crmUpdateSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateSalesGoal" method="patch" path="/companies/{company}/crm/sales-goals/{goal}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateSalesGoalRequest(
    company: '14b58405-7d1e-49b0-8cf5-6d3281babdb0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    goal: '3169c84a-83f1-44c5-b4e0-22282928c788',
    body: new Components\CrmUpdateSalesGoalRequest(
        expectedVersion: 456206,
        name: '<value>',
        periodStart: '<value>',
        periodEnd: '<value>',
        timezone: 'America/Monterrey',
        metric: Components\CrmUpdateSalesGoalRequestMetric::DealsClosed,
        currency: 'Costa Rican Colon',
        revenueTarget: '<value>',
        closuresTarget: '<value>',
        responsibilityKind: Components\CrmUpdateSalesGoalRequestResponsibilityKind::Company,
        responsibilityId: null,
        typeWeights: [
            'key' => '<value>',
        ],
        milestones: [
            '<value 1>',
            '<value 2>',
        ],
    ),
);

$response = $sdk->crmSalesGoals->crmUpdateSalesGoal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\CrmUpdateSalesGoalRequest](../../Models/Operations/CrmUpdateSalesGoalRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\CrmUpdateSalesGoalResponse](../../Models/Operations/CrmUpdateSalesGoalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
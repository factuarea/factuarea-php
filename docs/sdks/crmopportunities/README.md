# CrmOpportunities

## Overview

### Available Operations

* [crmBulkUpdateOpportunities](#crmbulkupdateopportunities) - Update opportunities in bulk
* [crmCloseOpportunity](#crmcloseopportunity) - Close an opportunity
* [crmCreateOpportunity](#crmcreateopportunity) - Create an opportunity
* [crmListOpportunities](#crmlistopportunities) - List opportunities
* [crmExportOpportunities](#crmexportopportunities) - Export opportunities
* [crmGetOpportunityCreateOriginal](#crmgetopportunitycreateoriginal) - Check the result of creating an opportunity
* [crmGetOpportunityStageOriginal](#crmgetopportunitystageoriginal) - Check the result of a stage change
* [publicApiV1CrmOpportunitiesTimeline](#publicapiv1crmopportunitiestimeline) - List the timeline of an opportunity
* [publicApiV1CrmOpportunitiesTrend](#publicapiv1crmopportunitiestrend) - Retrieve the trend of opportunities
* [crmGetOpportunity](#crmgetopportunity) - Retrieve an opportunity
* [crmUpdateOpportunity](#crmupdateopportunity) - Update an opportunity
* [crmMoveOpportunityStage](#crmmoveopportunitystage) - Move an opportunity to another stage
* [crmReopenOpportunity](#crmreopenopportunity) - Reopen an opportunity
* [crmSetOpportunityParticipants](#crmsetopportunityparticipants) - Set the participants of an opportunity

## crmBulkUpdateOpportunities

Apply changes to several opportunities in one request.
- Each item carries the version of its opportunity, so one that changed in the meantime is reported and not overwritten.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmBulkUpdateOpportunities" method="post" path="/companies/{company}/crm/opportunity/bulk" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmBulkUpdateOpportunitiesRequest(
    items: [
        new Components\CrmBulkUpdateOpportunitiesRequestItem(
            opportunityId: '6652c09d-b0e1-44fd-8b66-1ab58bd2ba7f',
            expectedVersion: 255354,
            changes: new Components\CrmBulkUpdateOpportunitiesRequestChanges(),
        ),
    ],
);

$response = $sdk->crmOpportunities->crmBulkUpdateOpportunities(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    company: '07211b48-5b93-4431-be1f-744afbccaac0',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmBulkUpdateOpportunities" method="post" path="/companies/{company}/crm/opportunity/bulk" example="retired_active_profile_header" -->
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

$body = new Components\CrmBulkUpdateOpportunitiesRequest(
    items: [
        new Components\CrmBulkUpdateOpportunitiesRequestItem(
            opportunityId: '6652c09d-b0e1-44fd-8b66-1ab58bd2ba7f',
            expectedVersion: 255354,
            changes: new Components\CrmBulkUpdateOpportunitiesRequestChanges(),
        ),
    ],
);

$response = $sdk->crmOpportunities->crmBulkUpdateOpportunities(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    company: '6fb85369-9dbd-43d4-b042-a624705f1326',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmBulkUpdateOpportunities" method="post" path="/companies/{company}/crm/opportunity/bulk" example="success" -->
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

$body = new Components\CrmBulkUpdateOpportunitiesRequest(
    items: [
        new Components\CrmBulkUpdateOpportunitiesRequestItem(
            opportunityId: '6652c09d-b0e1-44fd-8b66-1ab58bd2ba7f',
            expectedVersion: 255354,
            changes: new Components\CrmBulkUpdateOpportunitiesRequestChanges(),
        ),
    ],
);

$response = $sdk->crmOpportunities->crmBulkUpdateOpportunities(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    company: '7c70a6bd-fe86-404e-b7bd-a48b44000c9b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmBulkUpdateOpportunities" method="post" path="/companies/{company}/crm/opportunity/bulk" example="unsupported_api_version" -->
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

$body = new Components\CrmBulkUpdateOpportunitiesRequest(
    items: [
        new Components\CrmBulkUpdateOpportunitiesRequestItem(
            opportunityId: '6652c09d-b0e1-44fd-8b66-1ab58bd2ba7f',
            expectedVersion: 255354,
            changes: new Components\CrmBulkUpdateOpportunitiesRequestChanges(),
        ),
    ],
);

$response = $sdk->crmOpportunities->crmBulkUpdateOpportunities(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    company: '70bfc6da-c76a-426b-957f-ade21fc6c978',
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\CrmBulkUpdateOpportunitiesRequest](../../Models/Components/CrmBulkUpdateOpportunitiesRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | JSON object with only the documented fields. An omitted field keeps its value and `null` clears an optional one.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmBulkUpdateOpportunitiesResponse](../../Models/Operations/CrmBulkUpdateOpportunitiesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCloseOpportunity

Close an opportunity as won or lost.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- To close it as lost, send `loss_reason_id`.
- Winning an opportunity creates no invoice and does not turn the contact into a customer.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCloseOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/close" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmCloseOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '1070df97-f3f2-4171-9a41-65da00811a43',
    opportunity: '586cefee-6acf-4420-a2c1-3a88f9470a40',
    body: new Components\CrmCloseOpportunityRequest(
        expectedVersion: 687307,
        outcome: Components\CrmCloseOpportunityRequestOutcome::Won,
    ),
);

$response = $sdk->crmOpportunities->crmCloseOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: lost

<!-- UsageSnippet language="php" operationID="crmCloseOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/close" example="lost" -->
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

$request = new Operations\CrmCloseOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '1420d2e4-8200-4889-b3fd-6ede3e093c17',
    opportunity: '9b28f6a5-1408-488d-a4d7-35d3301e8aec',
    body: new Components\CrmCloseOpportunityRequest(
        expectedVersion: 687307,
        outcome: Components\CrmCloseOpportunityRequestOutcome::Won,
    ),
);

$response = $sdk->crmOpportunities->crmCloseOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCloseOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/close" example="retired_active_profile_header" -->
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

$request = new Operations\CrmCloseOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '397a99f6-c2e7-4bb1-b0cd-b8fe449a3f4d',
    opportunity: 'a58c2aa9-6b5c-4a1a-ad31-e1cebfd3e13f',
    body: new Components\CrmCloseOpportunityRequest(
        expectedVersion: 687307,
        outcome: Components\CrmCloseOpportunityRequestOutcome::Won,
    ),
);

$response = $sdk->crmOpportunities->crmCloseOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCloseOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/close" example="unsupported_api_version" -->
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

$request = new Operations\CrmCloseOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '3c28ec33-65ef-400f-a1d3-9acf8baa2195',
    opportunity: '77fa25fd-4c0b-4a65-893e-bc1027a2cbbb',
    body: new Components\CrmCloseOpportunityRequest(
        expectedVersion: 687307,
        outcome: Components\CrmCloseOpportunityRequestOutcome::Won,
    ),
);

$response = $sdk->crmOpportunities->crmCloseOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: won

<!-- UsageSnippet language="php" operationID="crmCloseOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/close" example="won" -->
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

$request = new Operations\CrmCloseOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'fb11676c-6af1-4b32-bd32-00ff66d1c8ac',
    opportunity: 'dc6a960a-d80f-4dc5-ab81-65b3dbad7246',
    body: new Components\CrmCloseOpportunityRequest(
        expectedVersion: 687307,
        outcome: Components\CrmCloseOpportunityRequestOutcome::Won,
    ),
);

$response = $sdk->crmOpportunities->crmCloseOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmCloseOpportunityRequest](../../Models/Operations/CrmCloseOpportunityRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmCloseOpportunityResponse](../../Models/Operations/CrmCloseOpportunityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCreateOpportunity

Create an opportunity for a contact in a stage of a pipeline.
- `amount` is a decimal string, for example `1250.00`.
- `contact_person_id` is the person you deal with at that contact.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateOpportunity" method="post" path="/companies/{company}/crm/opportunity" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmCreateOpportunityRequest(
    title: '<value>',
    contactId: '29417189-2e87-44eb-aeca-6e494b1b8281',
    pipelineId: '8754da3e-8e27-4d97-9112-756e43976702',
    stageId: '1d503639-c2c4-4c8d-8b41-112d43d65775',
    amount: '136.56',
    currency: 'Denar',
);

$response = $sdk->crmOpportunities->crmCreateOpportunity(
    company: '0f7fa45c-d9d7-4d34-8d34-3d892982a819',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateOpportunity" method="post" path="/companies/{company}/crm/opportunity" example="retired_active_profile_header" -->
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

$body = new Components\CrmCreateOpportunityRequest(
    title: '<value>',
    contactId: '29417189-2e87-44eb-aeca-6e494b1b8281',
    pipelineId: '8754da3e-8e27-4d97-9112-756e43976702',
    stageId: '1d503639-c2c4-4c8d-8b41-112d43d65775',
    amount: '136.56',
    currency: 'Denar',
);

$response = $sdk->crmOpportunities->crmCreateOpportunity(
    company: 'c3a8c204-7423-4b46-a68e-63374d87f5ab',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateOpportunity" method="post" path="/companies/{company}/crm/opportunity" example="success" -->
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

$body = new Components\CrmCreateOpportunityRequest(
    title: '<value>',
    contactId: '29417189-2e87-44eb-aeca-6e494b1b8281',
    pipelineId: '8754da3e-8e27-4d97-9112-756e43976702',
    stageId: '1d503639-c2c4-4c8d-8b41-112d43d65775',
    amount: '136.56',
    currency: 'Denar',
);

$response = $sdk->crmOpportunities->crmCreateOpportunity(
    company: '46b38029-0e5b-4d8e-a9d4-b4bd9d566ec3',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateOpportunity" method="post" path="/companies/{company}/crm/opportunity" example="unsupported_api_version" -->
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

$body = new Components\CrmCreateOpportunityRequest(
    title: '<value>',
    contactId: '29417189-2e87-44eb-aeca-6e494b1b8281',
    pipelineId: '8754da3e-8e27-4d97-9112-756e43976702',
    stageId: '1d503639-c2c4-4c8d-8b41-112d43d65775',
    amount: '136.56',
    currency: 'Denar',
);

$response = $sdk->crmOpportunities->crmCreateOpportunity(
    company: '5f557b3f-85f3-477e-8f3f-1a84c7b3b33a',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmCreateOpportunityRequest](../../Models/Components/CrmCreateOpportunityRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. An omitted field keeps its value and `null` clears an optional one.                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmCreateOpportunityResponse](../../Models/Operations/CrmCreateOpportunityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListOpportunities

Return the opportunities you can see, with filters and cursor pagination.
- Use `group_by` to also get totals by group. Totals are kept separate per currency.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListOpportunities" method="get" path="/companies/{company}/crm/opportunity" example="success" -->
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

$request = new Operations\CrmListOpportunitiesRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '71b0a8c9-5e3a-4bc3-a75b-cca9c87a5449',
);

$response = $sdk->crmOpportunities->crmListOpportunities(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmListOpportunitiesRequest](../../Models/Operations/CrmListOpportunitiesRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmListOpportunitiesResponse](../../Models/Operations/CrmListOpportunitiesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmExportOpportunities

Download the opportunities that match the filters, with the columns you choose.

### Example Usage: csv

<!-- UsageSnippet language="php" operationID="crmExportOpportunities" method="get" path="/companies/{company}/crm/opportunity/export" example="csv" -->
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

$request = new Operations\CrmExportOpportunitiesRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '611296c6-0a12-43c0-a785-2fa0223ba5a5',
    format: Operations\CrmExportOpportunitiesFormat::Csv,
    columns: '<value>',
);

$response = $sdk->crmOpportunities->crmExportOpportunities(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: json

<!-- UsageSnippet language="php" operationID="crmExportOpportunities" method="get" path="/companies/{company}/crm/opportunity/export" example="json" -->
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

$request = new Operations\CrmExportOpportunitiesRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '7987f6cc-34eb-433e-8eac-9c14614f1d41',
    format: Operations\CrmExportOpportunitiesFormat::Csv,
    columns: '<value>',
);

$response = $sdk->crmOpportunities->crmExportOpportunities(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\CrmExportOpportunitiesRequest](../../Models/Operations/CrmExportOpportunitiesRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\CrmExportOpportunitiesResponse](../../Models/Operations/CrmExportOpportunitiesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunityCreateOriginal

Find out what happened with a request to create an opportunity whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityCreateOriginal" method="get" path="/companies/{company}/crm/opportunity/create/original" example="success" -->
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



$response = $sdk->crmOpportunities->crmGetOpportunityCreateOriginal(
    idempotencyKey: '<value>',
    originalBodySha256: '<value>',
    company: 'ad57b37e-a833-4fd4-aa57-7ea29978caff',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                             | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | `Idempotency-Key` of the original write, exactly as it was sent. Reading it does not write anything.                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `originalBodySha256`                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | SHA-256 of the exact body of the original write, as 64 lowercase hexadecimal characters.                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetOpportunityCreateOriginalResponse](../../Models/Operations/CrmGetOpportunityCreateOriginalResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## crmGetOpportunityStageOriginal

Find out what happened with a request to move this opportunity whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityStageOriginal" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/stage/original" example="success" -->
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

$request = new Operations\CrmGetOpportunityStageOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    idempotencyKey: '<value>',
    originalBodySha256: '<value>',
    company: '022bf25f-4474-42a3-aa0c-6509e1fed72d',
    opportunity: 'ac13a6c6-c069-4270-b6bf-42b3ffc3f315',
);

$response = $sdk->crmOpportunities->crmGetOpportunityStageOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\CrmGetOpportunityStageOriginalRequest](../../Models/Operations/CrmGetOpportunityStageOriginalRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\CrmGetOpportunityStageOriginalResponse](../../Models/Operations/CrmGetOpportunityStageOriginalResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1CrmOpportunitiesTimeline

Return what happened in an opportunity, newest first: stage changes, activities, documents and closings.
- Use `kinds` to keep only some types of entry.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-opportunities.timeline" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/timeline" example="success" -->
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

$request = new Operations\PublicApiV1CrmOpportunitiesTimelineRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '6b2f670e-dfb9-48d7-bb9a-e5e607a0bf01',
    opportunity: 'e33f893a-d1b8-496a-b126-0a73cc4b3d99',
);

$response = $sdk->crmOpportunities->publicApiV1CrmOpportunitiesTimeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\PublicApiV1CrmOpportunitiesTimelineRequest](../../Models/Operations/PublicApiV1CrmOpportunitiesTimelineRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\PublicApiV1CrmOpportunitiesTimelineResponse](../../Models/Operations/PublicApiV1CrmOpportunitiesTimelineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmOpportunitiesTrend

Return how one or more metrics of your opportunities evolve over time.
- Amounts are kept separate per currency and never converted.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-opportunities.trend" method="get" path="/companies/{company}/crm/opportunity/trend" example="success" -->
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

$request = new Operations\PublicApiV1CrmOpportunitiesTrendRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9290ab2d-b57e-4613-9f7f-204e8bbcef68',
    metric: Operations\Metric::OpenAmount,
);

$response = $sdk->crmOpportunities->publicApiV1CrmOpportunitiesTrend(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1CrmOpportunitiesTrendRequest](../../Models/Operations/PublicApiV1CrmOpportunitiesTrendRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1CrmOpportunitiesTrendResponse](../../Models/Operations/PublicApiV1CrmOpportunitiesTrendResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunity

Return an opportunity with its contact, pipeline, stage, amount, owner and custom fields.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunity" method="get" path="/companies/{company}/crm/opportunity/{opportunity}" example="success" -->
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



$response = $sdk->crmOpportunities->crmGetOpportunity(
    company: '11038644-6e07-4477-bcb6-cd069f7a6d4a',
    opportunity: '11ef4e65-b534-4a22-b1bc-eb487e03c389',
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

**[?Operations\CrmGetOpportunityResponse](../../Models/Operations/CrmGetOpportunityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateOpportunity

Change the data of an opportunity. Send only the fields that change inside `changes`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- To move it, close it or reopen it, use their own endpoints.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunity" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '2b458eea-4ac0-4da2-9030-c512d29d846b',
    opportunity: 'bdafe848-0c43-4422-bb2c-fe7d03979452',
    body: new Components\CrmUpdateOpportunityRequest(
        expectedVersion: 961636,
        changes: new Components\CrmUpdateOpportunityRequestChanges(),
    ),
);

$response = $sdk->crmOpportunities->crmUpdateOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunity" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '47189ee1-08a3-4635-8790-5b64bf8e419c',
    opportunity: 'd183ea5e-b978-4b3c-9dad-8531897f3c2e',
    body: new Components\CrmUpdateOpportunityRequest(
        expectedVersion: 961636,
        changes: new Components\CrmUpdateOpportunityRequestChanges(),
    ),
);

$response = $sdk->crmOpportunities->crmUpdateOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunity" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}" example="success" -->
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

$request = new Operations\CrmUpdateOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'ee01de36-08a9-490c-9679-511ced6b30f3',
    opportunity: '46b7927b-55cf-42ac-ac08-fe00acfaf9a0',
    body: new Components\CrmUpdateOpportunityRequest(
        expectedVersion: 961636,
        changes: new Components\CrmUpdateOpportunityRequestChanges(),
    ),
);

$response = $sdk->crmOpportunities->crmUpdateOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunity" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9ceef3d3-7b54-4cdb-8d76-dc476e07387f',
    opportunity: '43cbf015-2921-4b4e-bb2a-c2b904069e85',
    body: new Components\CrmUpdateOpportunityRequest(
        expectedVersion: 961636,
        changes: new Components\CrmUpdateOpportunityRequestChanges(),
    ),
);

$response = $sdk->crmOpportunities->crmUpdateOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmUpdateOpportunityRequest](../../Models/Operations/CrmUpdateOpportunityRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmUpdateOpportunityResponse](../../Models/Operations/CrmUpdateOpportunityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmMoveOpportunityStage

Move an opportunity to another stage, in the same pipeline or in another one.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `expected_definition_version` is the `definition_version` of the target stage, so a stage that was changed or archived is never used by mistake.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmMoveOpportunityStage" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/stage" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmMoveOpportunityStageRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'b0833e9f-509b-4aa9-91f6-4a784d7b0e5e',
    opportunity: '902e3d93-99b7-43ed-9293-076d1f37656a',
    body: new Components\CrmMoveOpportunityStageRequest(
        expectedVersion: 233620,
        targetPipelineId: 'f86f7bba-d15d-4310-ac58-b3569da08937',
        targetStageId: 'd17c4ef3-3399-4b46-b734-a0a07465a39c',
        expectedDefinitionVersion: 808893,
    ),
);

$response = $sdk->crmOpportunities->crmMoveOpportunityStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmMoveOpportunityStage" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/stage" example="retired_active_profile_header" -->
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

$request = new Operations\CrmMoveOpportunityStageRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '274401ae-27cb-43e0-b220-c415ae74421a',
    opportunity: '6769f678-edf4-443e-96ee-40ffd502f93e',
    body: new Components\CrmMoveOpportunityStageRequest(
        expectedVersion: 233620,
        targetPipelineId: 'f86f7bba-d15d-4310-ac58-b3569da08937',
        targetStageId: 'd17c4ef3-3399-4b46-b734-a0a07465a39c',
        expectedDefinitionVersion: 808893,
    ),
);

$response = $sdk->crmOpportunities->crmMoveOpportunityStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmMoveOpportunityStage" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/stage" example="success" -->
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

$request = new Operations\CrmMoveOpportunityStageRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9a05200f-41cf-4591-980f-8708612c05ea',
    opportunity: '266734d0-74d4-4f5c-a05e-4f4e38462474',
    body: new Components\CrmMoveOpportunityStageRequest(
        expectedVersion: 233620,
        targetPipelineId: 'f86f7bba-d15d-4310-ac58-b3569da08937',
        targetStageId: 'd17c4ef3-3399-4b46-b734-a0a07465a39c',
        expectedDefinitionVersion: 808893,
    ),
);

$response = $sdk->crmOpportunities->crmMoveOpportunityStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmMoveOpportunityStage" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/stage" example="unsupported_api_version" -->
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

$request = new Operations\CrmMoveOpportunityStageRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '064bd22b-7682-4c55-8c25-63b254ae16ea',
    opportunity: '24d10d87-851c-4c1b-8e69-36397ca78f0e',
    body: new Components\CrmMoveOpportunityStageRequest(
        expectedVersion: 233620,
        targetPipelineId: 'f86f7bba-d15d-4310-ac58-b3569da08937',
        targetStageId: 'd17c4ef3-3399-4b46-b734-a0a07465a39c',
        expectedDefinitionVersion: 808893,
    ),
);

$response = $sdk->crmOpportunities->crmMoveOpportunityStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\CrmMoveOpportunityStageRequest](../../Models/Operations/CrmMoveOpportunityStageRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\CrmMoveOpportunityStageResponse](../../Models/Operations/CrmMoveOpportunityStageResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmReopenOpportunity

Reopen a closed opportunity in the stage you choose, with a reason.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The previous closing stays in its history.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReopenOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/reopen" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmReopenOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'ad035e74-8cea-4b4d-ac97-76da8208f313',
    opportunity: '28fbbb33-2433-45ed-96f4-af025d98db06',
    body: new Components\CrmReopenOpportunityRequest(
        expectedVersion: 43886,
        targetStageId: '8f967bb7-bcdf-4d09-9c60-3153659c9c4e',
        reason: '<value>',
    ),
);

$response = $sdk->crmOpportunities->crmReopenOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReopenOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/reopen" example="retired_active_profile_header" -->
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

$request = new Operations\CrmReopenOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'e6f3c7d3-338a-44a9-92af-6817be7763c3',
    opportunity: '7861741a-abfe-441f-a1f6-18d3b6cf80f9',
    body: new Components\CrmReopenOpportunityRequest(
        expectedVersion: 43886,
        targetStageId: '8f967bb7-bcdf-4d09-9c60-3153659c9c4e',
        reason: '<value>',
    ),
);

$response = $sdk->crmOpportunities->crmReopenOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReopenOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/reopen" example="success" -->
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

$request = new Operations\CrmReopenOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '38f5757a-66d3-40cf-8ee3-55383b862aa7',
    opportunity: 'e8dcaf58-0638-40c0-bba0-c3d68847714d',
    body: new Components\CrmReopenOpportunityRequest(
        expectedVersion: 43886,
        targetStageId: '8f967bb7-bcdf-4d09-9c60-3153659c9c4e',
        reason: '<value>',
    ),
);

$response = $sdk->crmOpportunities->crmReopenOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReopenOpportunity" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/reopen" example="unsupported_api_version" -->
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

$request = new Operations\CrmReopenOpportunityRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '26a4e963-b811-4d1e-b561-6172b0d41e23',
    opportunity: '49f9f031-00f7-465c-b4db-25b0813642ae',
    body: new Components\CrmReopenOpportunityRequest(
        expectedVersion: 43886,
        targetStageId: '8f967bb7-bcdf-4d09-9c60-3153659c9c4e',
        reason: '<value>',
    ),
);

$response = $sdk->crmOpportunities->crmReopenOpportunity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmReopenOpportunityRequest](../../Models/Operations/CrmReopenOpportunityRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmReopenOpportunityResponse](../../Models/Operations/CrmReopenOpportunityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmSetOpportunityParticipants

Replace the list of people from your team who take part in an opportunity.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The list you send replaces the current one.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSetOpportunityParticipants" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/participants" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSetOpportunityParticipantsRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '84dd2a87-523e-4316-b4e3-2c00fc2c6913',
    opportunity: '7a90d7b8-e3a6-4d72-9bd1-1023e37bc43a',
    body: new Components\CrmSetOpportunityParticipantsRequest(
        expectedVersion: 80602,
        participants: [],
    ),
);

$response = $sdk->crmOpportunities->crmSetOpportunityParticipants(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSetOpportunityParticipants" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/participants" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSetOpportunityParticipantsRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'fca2e09e-72b7-4745-8521-c35d51adf481',
    opportunity: '1b8845c2-1cb1-48a5-a870-6938242e78ad',
    body: new Components\CrmSetOpportunityParticipantsRequest(
        expectedVersion: 80602,
        participants: [],
    ),
);

$response = $sdk->crmOpportunities->crmSetOpportunityParticipants(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSetOpportunityParticipants" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/participants" example="success" -->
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

$request = new Operations\CrmSetOpportunityParticipantsRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '5c98f57e-0576-4e3f-8813-db57a388a730',
    opportunity: '2ef313ab-f2bd-4d13-a5da-cffdaae8e46a',
    body: new Components\CrmSetOpportunityParticipantsRequest(
        expectedVersion: 80602,
        participants: [],
    ),
);

$response = $sdk->crmOpportunities->crmSetOpportunityParticipants(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSetOpportunityParticipants" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/participants" example="unsupported_api_version" -->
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

$request = new Operations\CrmSetOpportunityParticipantsRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '461fa3fd-8348-418e-9ea6-d921fce6ec40',
    opportunity: 'b31ad244-a5a7-4f08-88e3-e1151a42fd0a',
    body: new Components\CrmSetOpportunityParticipantsRequest(
        expectedVersion: 80602,
        participants: [],
    ),
);

$response = $sdk->crmOpportunities->crmSetOpportunityParticipants(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\CrmSetOpportunityParticipantsRequest](../../Models/Operations/CrmSetOpportunityParticipantsRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\CrmSetOpportunityParticipantsResponse](../../Models/Operations/CrmSetOpportunityParticipantsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
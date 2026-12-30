# CrmTaskLinks

## Overview

### Available Operations

* [crmCreateLinkedCrmTask](#crmcreatelinkedcrmtask) - Create a task for a record
* [crmListLinkedCrmTasks](#crmlistlinkedcrmtasks) - List the tasks of a record
* [crmGetCrmTaskActionAvailability](#crmgetcrmtaskactionavailability) - Check what you can do with the tasks of a record
* [crmUnlinkCrmTask](#crmunlinkcrmtask) - Unlink a task from a record
* [crmUpdateLinkedCrmTask](#crmupdatelinkedcrmtask) - Update a linked task

## crmCreateLinkedCrmTask

Create a task in a project and link it to a contact or an opportunity.
- `project_id` is required: tasks always live in a project of the tasks module.
- The key also needs to read the linked record: `contacts:read` for a contact, `crm_opportunities:read` for an opportunity.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateLinkedCrmTask" method="post" path="/companies/{company}/crm/task-links" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmCreateLinkedCrmTaskRequest(
    entityType: Components\CrmCreateLinkedCrmTaskRequestEntityType::Contact,
    entityId: '973df3df-5914-465c-af1a-6b0d25517e49',
    projectId: 'b654857d-5b3b-44c7-bd73-d46d493b3000',
    title: '<value>',
);

$response = $sdk->crmTaskLinks->crmCreateLinkedCrmTask(
    company: 'fe158c5a-5b59-499e-b041-6df8f020aec2',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateLinkedCrmTask" method="post" path="/companies/{company}/crm/task-links" example="retired_active_profile_header" -->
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

$body = new Components\CrmCreateLinkedCrmTaskRequest(
    entityType: Components\CrmCreateLinkedCrmTaskRequestEntityType::Contact,
    entityId: '973df3df-5914-465c-af1a-6b0d25517e49',
    projectId: 'b654857d-5b3b-44c7-bd73-d46d493b3000',
    title: '<value>',
);

$response = $sdk->crmTaskLinks->crmCreateLinkedCrmTask(
    company: '414b62c8-0211-41a1-b49e-9ea4ed83061a',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateLinkedCrmTask" method="post" path="/companies/{company}/crm/task-links" example="success" -->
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

$body = new Components\CrmCreateLinkedCrmTaskRequest(
    entityType: Components\CrmCreateLinkedCrmTaskRequestEntityType::Contact,
    entityId: '973df3df-5914-465c-af1a-6b0d25517e49',
    projectId: 'b654857d-5b3b-44c7-bd73-d46d493b3000',
    title: '<value>',
);

$response = $sdk->crmTaskLinks->crmCreateLinkedCrmTask(
    company: '332d594b-2958-430b-8797-1170035611f0',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateLinkedCrmTask" method="post" path="/companies/{company}/crm/task-links" example="unsupported_api_version" -->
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

$body = new Components\CrmCreateLinkedCrmTaskRequest(
    entityType: Components\CrmCreateLinkedCrmTaskRequestEntityType::Contact,
    entityId: '973df3df-5914-465c-af1a-6b0d25517e49',
    projectId: 'b654857d-5b3b-44c7-bd73-d46d493b3000',
    title: '<value>',
);

$response = $sdk->crmTaskLinks->crmCreateLinkedCrmTask(
    company: '36a03ff7-ab3e-48d3-b4e2-6c13bd655853',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmCreateLinkedCrmTaskRequest](../../Models/Components/CrmCreateLinkedCrmTaskRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                        | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. An omitted field keeps its value and `null` clears an optional one. `expected_version` protects against concurrent changes.                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmCreateLinkedCrmTaskResponse](../../Models/Operations/CrmCreateLinkedCrmTaskResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListLinkedCrmTasks

Return the tasks linked to a contact or an opportunity.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListLinkedCrmTasks" method="get" path="/companies/{company}/crm/task-links" example="success" -->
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

$request = new Operations\CrmListLinkedCrmTasksRequest(
    company: '9391fa9c-1d2a-48b0-a5ee-eeeed96a636d',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    entityType: Operations\CrmListLinkedCrmTasksEntityType::Opportunity,
    entityId: '11dfafc6-2c1b-4981-b0f5-0eccdb352881',
);

$response = $sdk->crmTaskLinks->crmListLinkedCrmTasks(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmListLinkedCrmTasksRequest](../../Models/Operations/CrmListLinkedCrmTasksRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmListLinkedCrmTasksResponse](../../Models/Operations/CrmListLinkedCrmTasksResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCrmTaskActionAvailability

Return which actions are available for the tasks of a record: create, edit or unlink.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCrmTaskActionAvailability" method="get" path="/companies/{company}/crm/task-links/availability" example="success" -->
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

$request = new Operations\CrmGetCrmTaskActionAvailabilityRequest(
    company: 'ce0bfbd1-186d-4e3e-9f52-dcafff9e7c34',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    entityType: Operations\CrmGetCrmTaskActionAvailabilityEntityType::Opportunity,
    entityId: '30928b5f-357d-4b75-ac3a-97a068c05895',
);

$response = $sdk->crmTaskLinks->crmGetCrmTaskActionAvailability(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\CrmGetCrmTaskActionAvailabilityRequest](../../Models/Operations/CrmGetCrmTaskActionAvailabilityRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\CrmGetCrmTaskActionAvailabilityResponse](../../Models/Operations/CrmGetCrmTaskActionAvailabilityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUnlinkCrmTask

Remove the link between a task and a contact or an opportunity. The task is kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUnlinkCrmTask" method="delete" path="/companies/{company}/crm/task-links/{task}/links/{link}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUnlinkCrmTaskRequest(
    company: 'd06dc1e6-2260-4a6e-adbd-1c3438afe1ee',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: '68d2a597-d49e-4f8e-9614-38226f90094b',
    link: '684816dd-3c6a-4c60-b0af-d947f77bb724',
    body: new Components\CrmUnlinkCrmTaskRequest(
        entityType: Components\CrmUnlinkCrmTaskRequestEntityType::ServiceTicket,
        entityId: '2be7980e-0603-4c09-b260-fceebac98b17',
        expectedVersion: 84297,
    ),
);

$response = $sdk->crmTaskLinks->crmUnlinkCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUnlinkCrmTask" method="delete" path="/companies/{company}/crm/task-links/{task}/links/{link}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUnlinkCrmTaskRequest(
    company: 'c1f675d4-47f8-473c-8ce9-76be7a4822c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: 'fe35ddf2-75a8-4f6d-84be-aa778a16f596',
    link: '46c4fed3-243d-41c5-ac15-61714f6b4074',
    body: new Components\CrmUnlinkCrmTaskRequest(
        entityType: Components\CrmUnlinkCrmTaskRequestEntityType::ServiceTicket,
        entityId: '2be7980e-0603-4c09-b260-fceebac98b17',
        expectedVersion: 84297,
    ),
);

$response = $sdk->crmTaskLinks->crmUnlinkCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUnlinkCrmTask" method="delete" path="/companies/{company}/crm/task-links/{task}/links/{link}" example="success" -->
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

$request = new Operations\CrmUnlinkCrmTaskRequest(
    company: '7df9ce24-657e-4c65-9af9-3957ee6b2184',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: 'dbb3ad3a-2582-422c-b864-197d48b77d9c',
    link: 'ddc90ce0-2e88-45a5-ab85-e08c235fc8f7',
    body: new Components\CrmUnlinkCrmTaskRequest(
        entityType: Components\CrmUnlinkCrmTaskRequestEntityType::ServiceTicket,
        entityId: '2be7980e-0603-4c09-b260-fceebac98b17',
        expectedVersion: 84297,
    ),
);

$response = $sdk->crmTaskLinks->crmUnlinkCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUnlinkCrmTask" method="delete" path="/companies/{company}/crm/task-links/{task}/links/{link}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUnlinkCrmTaskRequest(
    company: 'cf20f1da-d9c8-4632-bd66-0f0614fb44ec',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: '26564cb1-21c5-41c3-b3ed-0eac3277968a',
    link: '53f44ebc-73be-45ef-b13c-77a0e27c5228',
    body: new Components\CrmUnlinkCrmTaskRequest(
        entityType: Components\CrmUnlinkCrmTaskRequestEntityType::ServiceTicket,
        entityId: '2be7980e-0603-4c09-b260-fceebac98b17',
        expectedVersion: 84297,
    ),
);

$response = $sdk->crmTaskLinks->crmUnlinkCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                | Type                                                                                     | Required                                                                                 | Description                                                                              |
| ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| `$request`                                                                               | [Operations\CrmUnlinkCrmTaskRequest](../../Models/Operations/CrmUnlinkCrmTaskRequest.md) | :heavy_check_mark:                                                                       | The request object to use for the request.                                               |

### Response

**[?Operations\CrmUnlinkCrmTaskResponse](../../Models/Operations/CrmUnlinkCrmTaskResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateLinkedCrmTask

Change a task from the record it is linked to.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `description_base_hash` identifies the description you edited. If somebody changed it, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateLinkedCrmTask" method="patch" path="/companies/{company}/crm/task-links/{task}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateLinkedCrmTaskRequest(
    company: '1680d0ac-c56c-4024-982b-35552237ba86',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: '76dfc25d-ce56-420c-a8bd-b873cc4d5865',
    body: new Components\CrmUpdateLinkedCrmTaskRequest(
        entityType: Components\CrmUpdateLinkedCrmTaskRequestEntityType::Contact,
        entityId: '2eb046a7-a06b-4345-b33d-c073136f4e02',
        expectedVersion: 597493,
    ),
);

$response = $sdk->crmTaskLinks->crmUpdateLinkedCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateLinkedCrmTask" method="patch" path="/companies/{company}/crm/task-links/{task}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateLinkedCrmTaskRequest(
    company: '9417e5a4-8bb9-4d34-961a-afcd30c3e4a0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: '5fab9148-9414-4e4e-950d-63223331f212',
    body: new Components\CrmUpdateLinkedCrmTaskRequest(
        entityType: Components\CrmUpdateLinkedCrmTaskRequestEntityType::Contact,
        entityId: '2eb046a7-a06b-4345-b33d-c073136f4e02',
        expectedVersion: 597493,
    ),
);

$response = $sdk->crmTaskLinks->crmUpdateLinkedCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateLinkedCrmTask" method="patch" path="/companies/{company}/crm/task-links/{task}" example="success" -->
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

$request = new Operations\CrmUpdateLinkedCrmTaskRequest(
    company: '305e1799-4254-4f2c-bbef-34f2c71a5284',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: '50970bd3-88e2-4a3f-932e-980a2d5c7f5f',
    body: new Components\CrmUpdateLinkedCrmTaskRequest(
        entityType: Components\CrmUpdateLinkedCrmTaskRequestEntityType::Contact,
        entityId: '2eb046a7-a06b-4345-b33d-c073136f4e02',
        expectedVersion: 597493,
    ),
);

$response = $sdk->crmTaskLinks->crmUpdateLinkedCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateLinkedCrmTask" method="patch" path="/companies/{company}/crm/task-links/{task}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateLinkedCrmTaskRequest(
    company: '3a335725-18d9-4698-80e6-487e3f3faaa5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    task: 'eaff5604-c6a3-45a0-8d5f-5993f389c5e5',
    body: new Components\CrmUpdateLinkedCrmTaskRequest(
        entityType: Components\CrmUpdateLinkedCrmTaskRequestEntityType::Contact,
        entityId: '2eb046a7-a06b-4345-b33d-c073136f4e02',
        expectedVersion: 597493,
    ),
);

$response = $sdk->crmTaskLinks->crmUpdateLinkedCrmTask(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\CrmUpdateLinkedCrmTaskRequest](../../Models/Operations/CrmUpdateLinkedCrmTaskRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\CrmUpdateLinkedCrmTaskResponse](../../Models/Operations/CrmUpdateLinkedCrmTaskResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
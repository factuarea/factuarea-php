# CrmActivities

## Overview

### Available Operations

* [crmCommentCrmActivity](#crmcommentcrmactivity) - Comment on an activity
* [crmCreateCrmActivity](#crmcreatecrmactivity) - Create an activity
* [crmListCrmActivities](#crmlistcrmactivities) - List activities
* [crmDeleteCrmActivityAttachment](#crmdeletecrmactivityattachment) - Remove an attachment from an activity
* [crmDownloadCrmActivityAttachment](#crmdownloadcrmactivityattachment) - Retrieve an attachment of an activity
* [crmGetCrmActivityCreateOriginal](#crmgetcrmactivitycreateoriginal) - Check the result of creating an activity
* [crmGetActivityResponseSla](#crmgetactivityresponsesla) - Retrieve the response time of an activity
* [publicApiV1CrmActivitiesStats](#publicapiv1crmactivitiesstats) - Retrieve activity statistics
* [crmGetCrmActivity](#crmgetcrmactivity) - Retrieve an activity
* [crmUpdateCrmActivity](#crmupdatecrmactivity) - Update an activity
* [crmLogCrmEmail](#crmlogcrmemail) - Log an email
* [crmTransitionCrmActivity](#crmtransitioncrmactivity) - Change the status of an activity
* [crmUploadCrmActivityAttachment](#crmuploadcrmactivityattachment) - Attach a file to an activity

## crmCommentCrmActivity

Add a comment to an activity and, if you want, mention people from your team.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCommentCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/comments" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmCommentCrmActivityRequest(
    company: '5113a8fb-4687-4b27-a4f8-0abafeb9249f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '24540c72-19fa-4037-b9c5-16db789b69a0',
    body: new Components\CrmCommentCrmActivityRequest(
        body: '<value>',
    ),
);

$response = $sdk->crmActivities->crmCommentCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCommentCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/comments" example="retired_active_profile_header" -->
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

$request = new Operations\CrmCommentCrmActivityRequest(
    company: '5ec53aed-4ce7-455b-8870-c24c6a9e300c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '8a46fae6-72bb-400a-a50b-d8dd56c9318a',
    body: new Components\CrmCommentCrmActivityRequest(
        body: '<value>',
    ),
);

$response = $sdk->crmActivities->crmCommentCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCommentCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/comments" example="success" -->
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

$request = new Operations\CrmCommentCrmActivityRequest(
    company: 'e187a598-ca2f-4bda-b4cc-4a4185ce1dca',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '04e1c9ed-1221-4e75-99bb-ca3eef091453',
    body: new Components\CrmCommentCrmActivityRequest(
        body: '<value>',
    ),
);

$response = $sdk->crmActivities->crmCommentCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCommentCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/comments" example="unsupported_api_version" -->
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

$request = new Operations\CrmCommentCrmActivityRequest(
    company: '3784314e-a429-44fc-a624-163c440a3927',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '2f25920c-ff71-4699-a602-cbc16d824bc0',
    body: new Components\CrmCommentCrmActivityRequest(
        body: '<value>',
    ),
);

$response = $sdk->crmActivities->crmCommentCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmCommentCrmActivityRequest](../../Models/Operations/CrmCommentCrmActivityRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmCommentCrmActivityResponse](../../Models/Operations/CrmCommentCrmActivityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCreateCrmActivity

Create a call, a meeting, a note or a task on a contact or an opportunity.
- A task needs `project_id`, the project it is created in. The other types do not accept it.
- The key also needs to read the linked record: `contacts:read` for a contact, `crm_opportunities:read` for an opportunity.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateCrmActivity" method="post" path="/companies/{company}/crm/crmactivity" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmCreateCrmActivityRequest(
    type: Components\CrmCreateCrmActivityRequestType::Note,
    title: '<value>',
    target: new Components\CrmCreateCrmActivityRequestTarget(
        type: Components\CrmCreateCrmActivityRequestTargetType::Booking,
        id: 'd10bc903-caa5-40e3-9f04-33a1a579d29c',
    ),
    timezone: 'Asia/Choibalsan',
    durationMinutes: 45,
);

$response = $sdk->crmActivities->crmCreateCrmActivity(
    company: '8338462f-2bad-4303-be23-f3ddfacbb1a4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateCrmActivity" method="post" path="/companies/{company}/crm/crmactivity" example="retired_active_profile_header" -->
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

$body = new Components\CrmCreateCrmActivityRequest(
    type: Components\CrmCreateCrmActivityRequestType::Note,
    title: '<value>',
    target: new Components\CrmCreateCrmActivityRequestTarget(
        type: Components\CrmCreateCrmActivityRequestTargetType::Booking,
        id: 'd10bc903-caa5-40e3-9f04-33a1a579d29c',
    ),
    timezone: 'Asia/Choibalsan',
    durationMinutes: 45,
);

$response = $sdk->crmActivities->crmCreateCrmActivity(
    company: 'e71dbb85-11e6-4cf1-8264-b442456ede03',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateCrmActivity" method="post" path="/companies/{company}/crm/crmactivity" example="success" -->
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

$body = new Components\CrmCreateCrmActivityRequest(
    type: Components\CrmCreateCrmActivityRequestType::Note,
    title: '<value>',
    target: new Components\CrmCreateCrmActivityRequestTarget(
        type: Components\CrmCreateCrmActivityRequestTargetType::Booking,
        id: 'd10bc903-caa5-40e3-9f04-33a1a579d29c',
    ),
    timezone: 'Asia/Choibalsan',
    durationMinutes: 45,
);

$response = $sdk->crmActivities->crmCreateCrmActivity(
    company: '6a66cdd9-d22a-4b57-ae50-becab268736f',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateCrmActivity" method="post" path="/companies/{company}/crm/crmactivity" example="unsupported_api_version" -->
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

$body = new Components\CrmCreateCrmActivityRequest(
    type: Components\CrmCreateCrmActivityRequestType::Note,
    title: '<value>',
    target: new Components\CrmCreateCrmActivityRequestTarget(
        type: Components\CrmCreateCrmActivityRequestTargetType::Booking,
        id: 'd10bc903-caa5-40e3-9f04-33a1a579d29c',
    ),
    timezone: 'Asia/Choibalsan',
    durationMinutes: 45,
);

$response = $sdk->crmActivities->crmCreateCrmActivity(
    company: '5e2c5e97-3a4a-45c1-b325-2c368ab89b98',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmCreateCrmActivityRequest](../../Models/Components/CrmCreateCrmActivityRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. An omitted field keeps its value and `null` clears an optional one. `expected_version` protects against concurrent changes.                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmCreateCrmActivityResponse](../../Models/Operations/CrmCreateCrmActivityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListCrmActivities

Return the calls, meetings, notes, emails and tasks you can see, with filters and cursor pagination.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListCrmActivities" method="get" path="/companies/{company}/crm/crmactivity" example="success" -->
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

$request = new Operations\CrmListCrmActivitiesRequest(
    company: '10d6a196-c94a-4c30-b8c3-c143447cabd3',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmActivities->crmListCrmActivities(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmListCrmActivitiesRequest](../../Models/Operations/CrmListCrmActivitiesRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmListCrmActivitiesResponse](../../Models/Operations/CrmListCrmActivitiesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmDeleteCrmActivityAttachment

Remove an attachment from an activity.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmDeleteCrmActivityAttachment" method="delete" path="/companies/{company}/crm/crmactivity/{activity}/attachments/{attachment}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmDeleteCrmActivityAttachmentRequest(
    company: '3d7155f5-9409-4098-a52f-b071aa313469',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: 'a9dba13a-c629-4793-943e-a18a5d1941ad',
    attachment: 'c64263bb-88c2-4870-844e-06d5463f08a6',
    body: new Components\CrmDeleteCrmActivityAttachmentRequest(
        expectedVersion: 17739,
    ),
);

$response = $sdk->crmActivities->crmDeleteCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmDeleteCrmActivityAttachment" method="delete" path="/companies/{company}/crm/crmactivity/{activity}/attachments/{attachment}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmDeleteCrmActivityAttachmentRequest(
    company: '4af1da46-40e3-44e9-ba24-e443852bd57b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: 'a168b59e-e8ab-405c-bed5-f7b902a001cc',
    attachment: '7034d8d5-3945-4ce2-9002-a628f053aa1f',
    body: new Components\CrmDeleteCrmActivityAttachmentRequest(
        expectedVersion: 17739,
    ),
);

$response = $sdk->crmActivities->crmDeleteCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmDeleteCrmActivityAttachment" method="delete" path="/companies/{company}/crm/crmactivity/{activity}/attachments/{attachment}" example="success" -->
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

$request = new Operations\CrmDeleteCrmActivityAttachmentRequest(
    company: '6e79e330-422d-4326-9c85-7c4c55944168',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '47508cbe-3f22-4fa7-a32b-bc2a2f72b7d5',
    attachment: '1fc9bf29-12b1-4819-89af-8f0985a8d375',
    body: new Components\CrmDeleteCrmActivityAttachmentRequest(
        expectedVersion: 17739,
    ),
);

$response = $sdk->crmActivities->crmDeleteCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmDeleteCrmActivityAttachment" method="delete" path="/companies/{company}/crm/crmactivity/{activity}/attachments/{attachment}" example="unsupported_api_version" -->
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

$request = new Operations\CrmDeleteCrmActivityAttachmentRequest(
    company: 'c4a37cb5-fb04-47f1-9112-d976e2d8fc3d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '02b685cd-7785-4829-a4a3-933693b29db1',
    attachment: '86b71973-40b5-4967-a055-b83f59169061',
    body: new Components\CrmDeleteCrmActivityAttachmentRequest(
        expectedVersion: 17739,
    ),
);

$response = $sdk->crmActivities->crmDeleteCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\CrmDeleteCrmActivityAttachmentRequest](../../Models/Operations/CrmDeleteCrmActivityAttachmentRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\CrmDeleteCrmActivityAttachmentResponse](../../Models/Operations/CrmDeleteCrmActivityAttachmentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmDownloadCrmActivityAttachment

Return the data of an attachment: name, type and size.
- The answer does not contain the file. The `ticket` is for the Factuarea app and cannot be used with an API key.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmDownloadCrmActivityAttachment" method="get" path="/companies/{company}/crm/crmactivity/{activity}/attachments/{attachment}" example="success" -->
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



$response = $sdk->crmActivities->crmDownloadCrmActivityAttachment(
    company: '0f627276-8fd8-47ac-952b-71e765f8f2a3',
    activity: 'fe493e67-8cf1-44a0-9cad-87ecf1d77766',
    attachment: 'f235aa25-044a-45cb-8ab3-fe8b2d1fda04',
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
| `activity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the CRM activity.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `attachment`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the task attachment.                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmDownloadCrmActivityAttachmentResponse](../../Models/Operations/CrmDownloadCrmActivityAttachmentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCrmActivityCreateOriginal

Find out what happened with a request to create an activity whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCrmActivityCreateOriginal" method="get" path="/companies/{company}/crm/crmactivity/create/original" example="success" -->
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



$response = $sdk->crmActivities->crmGetCrmActivityCreateOriginal(
    idempotencyKey: '<value>',
    originalBodySha256: '<value>',
    company: '3eaa2a02-ab46-40d3-97d2-830f1bf2fd09',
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

**[?Operations\CrmGetCrmActivityCreateOriginalResponse](../../Models/Operations/CrmGetCrmActivityCreateOriginalResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## crmGetActivityResponseSla

Return the response deadline that applies to an activity and how it is going.
- Send the version of the activity in `expected_activity_version`. If it has changed, the answer is `409`.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetActivityResponseSla" method="get" path="/companies/{company}/crm/crmactivity/{activity}/response-sla" example="success" -->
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



$response = $sdk->crmActivities->crmGetActivityResponseSla(
    company: '728222b0-3936-487e-952e-26b9935f5f11',
    activity: '32b8ca13-2fd0-4824-82ec-08b05f11387c',
    expectedActivityVersion: 799551,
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
| `activity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the CRM activity.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `expectedActivityVersion`                                                                                                                                                                                                                                                                                                                                                    | *int*                                                                                                                                                                                                                                                                                                                                                                        | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Version of the activity you last read. It protects against concurrent changes.                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetActivityResponseSlaResponse](../../Models/Operations/CrmGetActivityResponseSlaResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1CrmActivitiesStats

Return how many activities were planned and completed between two dates, by day or by person.
- `done` counts the completed ones. `done_on_time` counts those completed by their due date or without one.
- Cancelled activities are not counted. Only the activities you can see are included.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-activities.stats" method="get" path="/companies/{company}/crm/crmactivity/stats" example="success" -->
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

$request = new Operations\PublicApiV1CrmActivitiesStatsRequest(
    company: 'f1bad279-d301-407f-b3b1-ad0e183d8011',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    from: LocalDate::parse('2024-10-26'),
    to: LocalDate::parse('2024-04-23'),
);

$response = $sdk->crmActivities->publicApiV1CrmActivitiesStats(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1CrmActivitiesStatsRequest](../../Models/Operations/PublicApiV1CrmActivitiesStatsRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1CrmActivitiesStatsResponse](../../Models/Operations/PublicApiV1CrmActivitiesStatsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCrmActivity

Return an activity with its comments and attachments.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCrmActivity" method="get" path="/companies/{company}/crm/crmactivity/{activity}" example="success" -->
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



$response = $sdk->crmActivities->crmGetCrmActivity(
    company: 'dd834805-23f8-4b94-b48b-1bb76ff60b44',
    activity: 'abe3eb71-3f5c-4e61-b2bf-9db6f4830f5c',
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
| `activity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the CRM activity.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetCrmActivityResponse](../../Models/Operations/CrmGetCrmActivityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateCrmActivity

Change the data of an activity. Send only the fields that change inside `changes`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateCrmActivity" method="patch" path="/companies/{company}/crm/crmactivity/{activity}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateCrmActivityRequest(
    company: '1290fc83-9720-44f4-b462-77fb7a8c5647',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '690a76d1-088e-4962-857e-ec98a9db0985',
    body: new Components\CrmUpdateCrmActivityRequest(
        expectedVersion: 295375,
        changes: new Components\CrmUpdateCrmActivityRequestChanges(
            durationMinutes: 45,
        ),
    ),
);

$response = $sdk->crmActivities->crmUpdateCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateCrmActivity" method="patch" path="/companies/{company}/crm/crmactivity/{activity}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateCrmActivityRequest(
    company: '82df7ffd-6d7e-4ef6-a705-f0568fc8c4b5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '7647e795-6e1d-4467-9d71-9257d3d410e4',
    body: new Components\CrmUpdateCrmActivityRequest(
        expectedVersion: 295375,
        changes: new Components\CrmUpdateCrmActivityRequestChanges(
            durationMinutes: 45,
        ),
    ),
);

$response = $sdk->crmActivities->crmUpdateCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateCrmActivity" method="patch" path="/companies/{company}/crm/crmactivity/{activity}" example="success" -->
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

$request = new Operations\CrmUpdateCrmActivityRequest(
    company: 'e272580a-b51c-4005-8fd1-77b2e01b3b1b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '59d58d9a-e338-4249-aea5-fc4b7f3652d8',
    body: new Components\CrmUpdateCrmActivityRequest(
        expectedVersion: 295375,
        changes: new Components\CrmUpdateCrmActivityRequestChanges(
            durationMinutes: 45,
        ),
    ),
);

$response = $sdk->crmActivities->crmUpdateCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateCrmActivity" method="patch" path="/companies/{company}/crm/crmactivity/{activity}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateCrmActivityRequest(
    company: '45ba3a59-d2ee-4ce0-807e-86306d74f58c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '3db9442e-d3e0-4dd9-a249-75f9066b134e',
    body: new Components\CrmUpdateCrmActivityRequest(
        expectedVersion: 295375,
        changes: new Components\CrmUpdateCrmActivityRequestChanges(
            durationMinutes: 45,
        ),
    ),
);

$response = $sdk->crmActivities->crmUpdateCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmUpdateCrmActivityRequest](../../Models/Operations/CrmUpdateCrmActivityRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmUpdateCrmActivityResponse](../../Models/Operations/CrmUpdateCrmActivityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmLogCrmEmail

Record an email that was already sent or received as a completed activity. Nothing is sent.
- `completed_at` is the moment of the email in UTC. It cannot be in the future.
- `targets` links it to between 1 and 20 contacts, people or opportunities. Loose email addresses are not accepted.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmLogCrmEmail" method="post" path="/companies/{company}/crm/crmactivity/emails" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Components\CrmLogCrmEmailRequest(
    direction: Components\CrmLogCrmEmailRequestDirection::Sent,
    title: '<value>',
    targets: [],
    completedAt: Utils\Utils::parseDateTime('2025-03-01T00:08:39.797Z'),
    timezone: 'Asia/Novokuznetsk',
);

$response = $sdk->crmActivities->crmLogCrmEmail(
    company: 'e59a109f-564f-4305-9752-8ad54e7d8744',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmLogCrmEmail" method="post" path="/companies/{company}/crm/crmactivity/emails" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Components\CrmLogCrmEmailRequest(
    direction: Components\CrmLogCrmEmailRequestDirection::Sent,
    title: '<value>',
    targets: [],
    completedAt: Utils\Utils::parseDateTime('2025-03-01T00:08:39.797Z'),
    timezone: 'Asia/Novokuznetsk',
);

$response = $sdk->crmActivities->crmLogCrmEmail(
    company: 'fe13d993-c745-4459-9309-9c1f5f54df0c',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmLogCrmEmail" method="post" path="/companies/{company}/crm/crmactivity/emails" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Components\CrmLogCrmEmailRequest(
    direction: Components\CrmLogCrmEmailRequestDirection::Sent,
    title: '<value>',
    targets: [],
    completedAt: Utils\Utils::parseDateTime('2025-03-01T00:08:39.797Z'),
    timezone: 'Asia/Novokuznetsk',
);

$response = $sdk->crmActivities->crmLogCrmEmail(
    company: 'b1674abd-d813-4715-bf63-9282b941b493',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmLogCrmEmail" method="post" path="/companies/{company}/crm/crmactivity/emails" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Components\CrmLogCrmEmailRequest(
    direction: Components\CrmLogCrmEmailRequestDirection::Sent,
    title: '<value>',
    targets: [],
    completedAt: Utils\Utils::parseDateTime('2025-03-01T00:08:39.797Z'),
    timezone: 'Asia/Novokuznetsk',
);

$response = $sdk->crmActivities->crmLogCrmEmail(
    company: 'ebd18650-61af-4f8a-93ee-c702a4c3e162',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmLogCrmEmailRequest](../../Models/Components/CrmLogCrmEmailRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                        | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. An omitted field keeps its value and `null` clears an optional one. `expected_version` protects against concurrent changes.                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmLogCrmEmailResponse](../../Models/Operations/CrmLogCrmEmailResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmTransitionCrmActivity

Complete an activity, cancel it or open it again.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmTransitionCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/status" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmTransitionCrmActivityRequest(
    company: 'c7bc9b43-5152-477d-abdc-bdf6ca8a41ee',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '9eb53f79-807d-4dbc-a085-d9c41489028f',
    body: new Components\CrmTransitionCrmActivityRequest(
        expectedVersion: 504762,
        status: Components\CrmTransitionCrmActivityRequestStatus::Completed,
    ),
);

$response = $sdk->crmActivities->crmTransitionCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmTransitionCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/status" example="retired_active_profile_header" -->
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

$request = new Operations\CrmTransitionCrmActivityRequest(
    company: '4ea9cd9f-4799-48a5-806b-3803032a3812',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '60504c98-cdb7-430d-94f9-41533aa189c5',
    body: new Components\CrmTransitionCrmActivityRequest(
        expectedVersion: 504762,
        status: Components\CrmTransitionCrmActivityRequestStatus::Completed,
    ),
);

$response = $sdk->crmActivities->crmTransitionCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmTransitionCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/status" example="success" -->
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

$request = new Operations\CrmTransitionCrmActivityRequest(
    company: '3677fe42-9908-4960-bdf2-e904a9e08015',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '5af7804b-9b8a-4b59-934b-b9f8462841d3',
    body: new Components\CrmTransitionCrmActivityRequest(
        expectedVersion: 504762,
        status: Components\CrmTransitionCrmActivityRequestStatus::Completed,
    ),
);

$response = $sdk->crmActivities->crmTransitionCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmTransitionCrmActivity" method="post" path="/companies/{company}/crm/crmactivity/{activity}/status" example="unsupported_api_version" -->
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

$request = new Operations\CrmTransitionCrmActivityRequest(
    company: '85f37fa0-317d-497b-ba2e-55415744e324',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: 'f85050b4-f751-4765-bcdb-be1f1c9ace66',
    body: new Components\CrmTransitionCrmActivityRequest(
        expectedVersion: 504762,
        status: Components\CrmTransitionCrmActivityRequestStatus::Completed,
    ),
);

$response = $sdk->crmActivities->crmTransitionCrmActivity(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\CrmTransitionCrmActivityRequest](../../Models/Operations/CrmTransitionCrmActivityRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\CrmTransitionCrmActivityResponse](../../Models/Operations/CrmTransitionCrmActivityResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUploadCrmActivityAttachment

Upload a private file to an activity as `multipart/form-data`, in the `file` field.
- The `Idempotency-Key` header is required, so a retry never uploads the file twice.
- The file is scanned for viruses. It cannot be downloaded until the scan ends.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUploadCrmActivityAttachment" method="post" path="/companies/{company}/crm/crmactivity/{activity}/attachments" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUploadCrmActivityAttachmentRequest(
    company: '62023841-3739-40d9-a4e9-f0d2f957e7e7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: 'db68f175-7bcb-4a93-8805-cbb1ab65a370',
    body: new Components\CrmUploadCrmActivityAttachmentRequest(
        file: new Components\CrmUploadCrmActivityAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmActivities->crmUploadCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUploadCrmActivityAttachment" method="post" path="/companies/{company}/crm/crmactivity/{activity}/attachments" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUploadCrmActivityAttachmentRequest(
    company: '39d227a5-33a7-46ef-b5a8-3554acbe2241',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '0eac2a56-705b-4142-b2b6-25c542559759',
    body: new Components\CrmUploadCrmActivityAttachmentRequest(
        file: new Components\CrmUploadCrmActivityAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmActivities->crmUploadCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUploadCrmActivityAttachment" method="post" path="/companies/{company}/crm/crmactivity/{activity}/attachments" example="success" -->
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

$request = new Operations\CrmUploadCrmActivityAttachmentRequest(
    company: '58edccb6-267e-4fb7-afc1-87c32089f064',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: 'a56a3913-c721-475b-a3bb-3c91a7c02c1c',
    body: new Components\CrmUploadCrmActivityAttachmentRequest(
        file: new Components\CrmUploadCrmActivityAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmActivities->crmUploadCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUploadCrmActivityAttachment" method="post" path="/companies/{company}/crm/crmactivity/{activity}/attachments" example="unsupported_api_version" -->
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

$request = new Operations\CrmUploadCrmActivityAttachmentRequest(
    company: '68d41c93-8055-4494-90c4-0bf16b43a226',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    activity: '0bdd8a86-8955-4920-9d1e-94b9cd00a6e7',
    body: new Components\CrmUploadCrmActivityAttachmentRequest(
        file: new Components\CrmUploadCrmActivityAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmActivities->crmUploadCrmActivityAttachment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\CrmUploadCrmActivityAttachmentRequest](../../Models/Operations/CrmUploadCrmActivityAttachmentRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\CrmUploadCrmActivityAttachmentResponse](../../Models/Operations/CrmUploadCrmActivityAttachmentResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 409                               | application/json                  |
| Errors\Error                      | 400, 401, 402, 403, 404, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
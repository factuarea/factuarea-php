# CrmContactLeads

## Overview

### Available Operations

* [crmAssignLead](#crmassignlead) - Assign a lead
* [crmBulkUpdateLeads](#crmbulkupdateleads) - Update leads in bulk
* [crmChangeLeadStage](#crmchangeleadstage) - Change the stage of a lead
* [crmDisqualifyLead](#crmdisqualifylead) - Discard a lead
* [crmExportLeadData](#crmexportleaddata) - Export the data of a lead
* [crmGetLeadHistory](#crmgetleadhistory) - List the history of a lead
* [crmGetLeadStats](#crmgetleadstats) - Retrieve lead statistics
* [crmFindLead](#crmfindlead) - Retrieve the lead of a contact
* [crmUpdateLead](#crmupdatelead) - Update a lead
* [crmPreviewLeadErasure](#crmpreviewleaderasure) - Preview the erasure of a lead
* [crmQualifyLead](#crmqualifylead) - Qualify a lead
* [crmRecordLeadConsent](#crmrecordleadconsent) - Record a consent of a lead
* [crmReopenLead](#crmreopenlead) - Reopen a lead

## crmAssignLead

Set the person, and optionally the team, in charge of a lead.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmAssignLead" method="patch" path="/companies/{company}/contacts/{contact}/lead/assign" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmAssignLeadRequest(
    company: '9a23bad5-0c43-4aa8-842b-663e29315c4a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '1384737d-73a1-4366-b46e-c905d5ca1940',
    body: new Components\CrmAssignLeadRequest(
        expectedVersion: 753220,
        ownerId: '9d5dbb35-7652-4024-aedd-6556ad8ec83b',
        teamId: 'f35f3cd7-06b9-4235-a591-02ac11a7fc50',
    ),
);

$response = $sdk->crmContactLeads->crmAssignLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmAssignLead" method="patch" path="/companies/{company}/contacts/{contact}/lead/assign" example="retired_active_profile_header" -->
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

$request = new Operations\CrmAssignLeadRequest(
    company: '547df326-0dbb-4878-b052-901d48ae709d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '75470d64-bc72-4217-8de5-ac5650b7bf33',
    body: new Components\CrmAssignLeadRequest(
        expectedVersion: 753220,
        ownerId: '9d5dbb35-7652-4024-aedd-6556ad8ec83b',
        teamId: 'f35f3cd7-06b9-4235-a591-02ac11a7fc50',
    ),
);

$response = $sdk->crmContactLeads->crmAssignLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmAssignLead" method="patch" path="/companies/{company}/contacts/{contact}/lead/assign" example="success" -->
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

$request = new Operations\CrmAssignLeadRequest(
    company: 'dccc8190-0aa3-40c7-b8f9-562bde4a8d55',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '14150a6f-1f07-4acc-b00b-db4539ce0925',
    body: new Components\CrmAssignLeadRequest(
        expectedVersion: 753220,
        ownerId: '9d5dbb35-7652-4024-aedd-6556ad8ec83b',
        teamId: 'f35f3cd7-06b9-4235-a591-02ac11a7fc50',
    ),
);

$response = $sdk->crmContactLeads->crmAssignLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmAssignLead" method="patch" path="/companies/{company}/contacts/{contact}/lead/assign" example="unsupported_api_version" -->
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

$request = new Operations\CrmAssignLeadRequest(
    company: 'a3226f36-70c6-4111-b621-f874fd2267bb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'ff2a6bdf-cbda-435f-8024-3773f7198ccb',
    body: new Components\CrmAssignLeadRequest(
        expectedVersion: 753220,
        ownerId: '9d5dbb35-7652-4024-aedd-6556ad8ec83b',
        teamId: 'f35f3cd7-06b9-4235-a591-02ac11a7fc50',
    ),
);

$response = $sdk->crmContactLeads->crmAssignLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\CrmAssignLeadRequest](../../Models/Operations/CrmAssignLeadRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\CrmAssignLeadResponse](../../Models/Operations/CrmAssignLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmBulkUpdateLeads

Apply one action to several leads: assign them, change their stage, discard them or reopen them.
- Each item carries the version of its lead, so a lead that changed in the meantime is reported and not overwritten.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmBulkUpdateLeads" method="post" path="/companies/{company}/contacts/lead/bulk" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmBulkUpdateLeadsRequest(
    action: Components\CrmBulkUpdateLeadsRequestAction::Disqualify,
    items: [],
);

$response = $sdk->crmContactLeads->crmBulkUpdateLeads(
    company: '6021e356-6388-4081-a6a6-75d0fa287475',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmBulkUpdateLeads" method="post" path="/companies/{company}/contacts/lead/bulk" example="retired_active_profile_header" -->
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

$body = new Components\CrmBulkUpdateLeadsRequest(
    action: Components\CrmBulkUpdateLeadsRequestAction::Disqualify,
    items: [],
);

$response = $sdk->crmContactLeads->crmBulkUpdateLeads(
    company: '81f0846e-ddcf-41c3-af74-61a70470616b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmBulkUpdateLeads" method="post" path="/companies/{company}/contacts/lead/bulk" example="success" -->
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

$body = new Components\CrmBulkUpdateLeadsRequest(
    action: Components\CrmBulkUpdateLeadsRequestAction::Disqualify,
    items: [],
);

$response = $sdk->crmContactLeads->crmBulkUpdateLeads(
    company: 'fc9fdac7-f3e5-4f4d-b915-8d7263993c13',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmBulkUpdateLeads" method="post" path="/companies/{company}/contacts/lead/bulk" example="unsupported_api_version" -->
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

$body = new Components\CrmBulkUpdateLeadsRequest(
    action: Components\CrmBulkUpdateLeadsRequestAction::Disqualify,
    items: [],
);

$response = $sdk->crmContactLeads->crmBulkUpdateLeads(
    company: '3cc8fd68-02d9-4063-85fa-9cd4fb0a292c',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\CrmBulkUpdateLeadsRequest](../../Models/Components/CrmBulkUpdateLeadsRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | JSON object with only the documented fields. The profile, the field definition and the field values each have their own version.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmBulkUpdateLeadsResponse](../../Models/Operations/CrmBulkUpdateLeadsResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmChangeLeadStage

Move a lead to another stage: `inbox`, `contacted` or `qualified`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmChangeLeadStage" method="patch" path="/companies/{company}/contacts/{contact}/lead/stage" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmChangeLeadStageRequest(
    company: '7282875d-310d-4e94-865a-59bca3ccdc94',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '6bf3ef2a-fdd2-4f85-adde-2e139c1bf206',
    body: new Components\CrmChangeLeadStageRequest(
        expectedVersion: 486892,
        stage: Components\CrmChangeLeadStageRequestStage::Inbox,
    ),
);

$response = $sdk->crmContactLeads->crmChangeLeadStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmChangeLeadStage" method="patch" path="/companies/{company}/contacts/{contact}/lead/stage" example="retired_active_profile_header" -->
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

$request = new Operations\CrmChangeLeadStageRequest(
    company: 'c7ca2430-1b2d-4868-b6c7-8525adafd32e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '6c0dab1e-8a42-4fce-ba1d-032811c9d837',
    body: new Components\CrmChangeLeadStageRequest(
        expectedVersion: 486892,
        stage: Components\CrmChangeLeadStageRequestStage::Inbox,
    ),
);

$response = $sdk->crmContactLeads->crmChangeLeadStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmChangeLeadStage" method="patch" path="/companies/{company}/contacts/{contact}/lead/stage" example="success" -->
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

$request = new Operations\CrmChangeLeadStageRequest(
    company: 'f4718b82-6692-4449-819d-ef471576df06',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'f3c273ea-61c3-4e05-a9c8-6fce9041f5b2',
    body: new Components\CrmChangeLeadStageRequest(
        expectedVersion: 486892,
        stage: Components\CrmChangeLeadStageRequestStage::Inbox,
    ),
);

$response = $sdk->crmContactLeads->crmChangeLeadStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmChangeLeadStage" method="patch" path="/companies/{company}/contacts/{contact}/lead/stage" example="unsupported_api_version" -->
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

$request = new Operations\CrmChangeLeadStageRequest(
    company: 'b4e9442c-7c08-4ea8-b39f-43545672c413',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '65deaff1-5ce9-4612-ba5b-e96ad6ed0d6b',
    body: new Components\CrmChangeLeadStageRequest(
        expectedVersion: 486892,
        stage: Components\CrmChangeLeadStageRequestStage::Inbox,
    ),
);

$response = $sdk->crmContactLeads->crmChangeLeadStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\CrmChangeLeadStageRequest](../../Models/Operations/CrmChangeLeadStageRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\CrmChangeLeadStageResponse](../../Models/Operations/CrmChangeLeadStageResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmDisqualifyLead

Discard a lead with a reason and an optional note.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The contact and its history are kept. Use the reopen endpoint to bring the lead back.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmDisqualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/disqualify" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmDisqualifyLeadRequest(
    company: '25f46126-c2f1-45ad-85fe-6ccd9c7476a2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'a70354c7-1c6e-404f-91a3-b35bb25f2d15',
    body: new Components\CrmDisqualifyLeadRequest(
        expectedVersion: 197993,
        reason: Components\CrmDisqualifyLeadRequestReason::NotInterested,
    ),
);

$response = $sdk->crmContactLeads->crmDisqualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmDisqualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/disqualify" example="retired_active_profile_header" -->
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

$request = new Operations\CrmDisqualifyLeadRequest(
    company: 'a9c7bd3c-1405-4e16-8764-01e3d2c251f1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'bd7f36f8-fd0b-4712-857b-2c0c4b849e9b',
    body: new Components\CrmDisqualifyLeadRequest(
        expectedVersion: 197993,
        reason: Components\CrmDisqualifyLeadRequestReason::NotInterested,
    ),
);

$response = $sdk->crmContactLeads->crmDisqualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmDisqualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/disqualify" example="success" -->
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

$request = new Operations\CrmDisqualifyLeadRequest(
    company: '44d7c96a-e118-4e5a-aff0-3ea6f0094479',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'ed8a0fba-6e10-47d7-b7ae-8e9e5a228ff1',
    body: new Components\CrmDisqualifyLeadRequest(
        expectedVersion: 197993,
        reason: Components\CrmDisqualifyLeadRequestReason::NotInterested,
    ),
);

$response = $sdk->crmContactLeads->crmDisqualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmDisqualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/disqualify" example="unsupported_api_version" -->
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

$request = new Operations\CrmDisqualifyLeadRequest(
    company: 'baa5a573-cbc8-46c6-94c1-7dd5c1af1f88',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '2e6e43ee-e0dd-411c-92a4-2910171c97a0',
    body: new Components\CrmDisqualifyLeadRequest(
        expectedVersion: 197993,
        reason: Components\CrmDisqualifyLeadRequestReason::NotInterested,
    ),
);

$response = $sdk->crmContactLeads->crmDisqualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\CrmDisqualifyLeadRequest](../../Models/Operations/CrmDisqualifyLeadRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\CrmDisqualifyLeadResponse](../../Models/Operations/CrmDisqualifyLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmExportLeadData

Return the data stored about a lead, for example to answer a data access request.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmExportLeadData" method="get" path="/companies/{company}/contacts/{contact}/lead/export" example="success" -->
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



$response = $sdk->crmContactLeads->crmExportLeadData(
    company: 'a507a6dc-5612-4fb1-9c62-6440966771a4',
    contact: '39eaf911-9c5a-4508-8cef-47d152142d50',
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
| `contact`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the contact.                                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmExportLeadDataResponse](../../Models/Operations/CrmExportLeadDataResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmGetLeadHistory

Return the changes of a lead, such as assignments, stages, qualification and consents, page by page.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetLeadHistory" method="get" path="/companies/{company}/contacts/{contact}/lead/history" example="success" -->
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

$request = new Operations\CrmGetLeadHistoryRequest(
    company: '7b2cab3c-305f-4f4a-8ef0-93416a1391c5',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '843de1bd-d270-410a-af6f-5d2f1f1ac2ef',
);

$response = $sdk->crmContactLeads->crmGetLeadHistory(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\CrmGetLeadHistoryRequest](../../Models/Operations/CrmGetLeadHistoryRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\CrmGetLeadHistoryResponse](../../Models/Operations/CrmGetLeadHistoryResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmGetLeadStats

Return lead totals for the filters you send, optionally grouped.
- `hot_score_min` sets the score from which a lead counts as hot.
- Only the leads you can see are counted.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetLeadStats" method="get" path="/companies/{company}/contacts/lead-stats" example="success" -->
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

$request = new Operations\CrmGetLeadStatsRequest(
    company: '346bd97f-236e-4bef-a511-2f9957e66040',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmContactLeads->crmGetLeadStats(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                              | Type                                                                                   | Required                                                                               | Description                                                                            |
| -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| `$request`                                                                             | [Operations\CrmGetLeadStatsRequest](../../Models/Operations/CrmGetLeadStatsRequest.md) | :heavy_check_mark:                                                                     | The request object to use for the request.                                             |

### Response

**[?Operations\CrmGetLeadStatsResponse](../../Models/Operations/CrmGetLeadStatsResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmFindLead

Return the lead data of a contact: stage, owner, team, score, estimated value, source and custom fields.
- The name, email and phone belong to the contact. Read them with the contacts endpoints.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmFindLead" method="get" path="/companies/{company}/contacts/{contact}/lead" example="success" -->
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



$response = $sdk->crmContactLeads->crmFindLead(
    company: '7716574f-1f73-4561-921d-96e6c7be7bce',
    contact: '6550b9d3-c047-467f-8a95-4d231d50fba5',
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
| `contact`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the contact.                                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmFindLeadResponse](../../Models/Operations/CrmFindLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmUpdateLead

Change the estimated value, the source or the custom fields of a lead.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Fields you leave out keep their value. `null` clears a field that allows it.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateLead" method="patch" path="/companies/{company}/contacts/{contact}/lead" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateLeadRequest(
    company: 'b1a10bdb-96b2-4af8-8acc-b9db34d281f7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'bd74fc83-8983-495e-b249-2ddcd8b9556f',
    body: new Components\CrmUpdateLeadRequest(
        expectedVersion: 401232,
    ),
);

$response = $sdk->crmContactLeads->crmUpdateLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateLead" method="patch" path="/companies/{company}/contacts/{contact}/lead" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateLeadRequest(
    company: 'f516b90a-ddce-4088-81b9-1f0cc7d85a98',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '0da008f2-0feb-454b-a220-be16bb43e029',
    body: new Components\CrmUpdateLeadRequest(
        expectedVersion: 401232,
    ),
);

$response = $sdk->crmContactLeads->crmUpdateLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateLead" method="patch" path="/companies/{company}/contacts/{contact}/lead" example="success" -->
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

$request = new Operations\CrmUpdateLeadRequest(
    company: 'ab52c4f2-e7f3-42c9-a425-3b6182b2cce4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '68b5ed07-2ee7-4251-9d55-b5a8b4f82fbe',
    body: new Components\CrmUpdateLeadRequest(
        expectedVersion: 401232,
    ),
);

$response = $sdk->crmContactLeads->crmUpdateLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateLead" method="patch" path="/companies/{company}/contacts/{contact}/lead" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateLeadRequest(
    company: '13a6d086-a9b5-4eb1-89dc-989e482693b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'c37bf06e-0c4e-4e9b-81f4-e9f055580500',
    body: new Components\CrmUpdateLeadRequest(
        expectedVersion: 401232,
    ),
);

$response = $sdk->crmContactLeads->crmUpdateLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\CrmUpdateLeadRequest](../../Models/Operations/CrmUpdateLeadRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\CrmUpdateLeadResponse](../../Models/Operations/CrmUpdateLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmPreviewLeadErasure

Return what would be erased, and what must be kept, if the data of this lead were deleted.
- It only calculates: nothing is erased.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmPreviewLeadErasure" method="post" path="/companies/{company}/contacts/{contact}/lead/erasure-preview" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmPreviewLeadErasureRequest(
    company: 'a25cc6be-2989-4784-8c64-b386f31528f3',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '5156522c-d82d-4c78-9c10-7082384b3124',
    body: new Components\CrmPreviewLeadErasureRequest(),
);

$response = $sdk->crmContactLeads->crmPreviewLeadErasure(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmPreviewLeadErasure" method="post" path="/companies/{company}/contacts/{contact}/lead/erasure-preview" example="retired_active_profile_header" -->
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

$request = new Operations\CrmPreviewLeadErasureRequest(
    company: '08f8157e-35a2-43d0-8cdf-67bf99508b62',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '91370824-cede-49aa-8dac-3e1b5782695e',
    body: new Components\CrmPreviewLeadErasureRequest(),
);

$response = $sdk->crmContactLeads->crmPreviewLeadErasure(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmPreviewLeadErasure" method="post" path="/companies/{company}/contacts/{contact}/lead/erasure-preview" example="success" -->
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

$request = new Operations\CrmPreviewLeadErasureRequest(
    company: '16ee23c9-5822-45f7-828c-22107618c63a',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'aea08942-df7c-4ec0-9116-8003f24b2e1d',
    body: new Components\CrmPreviewLeadErasureRequest(),
);

$response = $sdk->crmContactLeads->crmPreviewLeadErasure(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmPreviewLeadErasure" method="post" path="/companies/{company}/contacts/{contact}/lead/erasure-preview" example="unsupported_api_version" -->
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

$request = new Operations\CrmPreviewLeadErasureRequest(
    company: '80e078fc-2a22-43c1-b613-e7bb15aadd1c',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '9e965069-78f6-4ed3-bd8e-a06c6e903424',
    body: new Components\CrmPreviewLeadErasureRequest(),
);

$response = $sdk->crmContactLeads->crmPreviewLeadErasure(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmPreviewLeadErasureRequest](../../Models/Operations/CrmPreviewLeadErasureRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmPreviewLeadErasureResponse](../../Models/Operations/CrmPreviewLeadErasureResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmQualifyLead

Mark a lead as qualified.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The contact stays a lead. To turn it into a customer, assign the `customer` role to the contact.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmQualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/qualify" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmQualifyLeadRequest(
    company: 'b63c9d6e-689d-46a2-8b45-61bf497eb2f0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '7c743f35-f643-429e-b4e5-32b5ae4b60bd',
    body: new Components\CrmQualifyLeadRequest(
        expectedVersion: 883421,
    ),
);

$response = $sdk->crmContactLeads->crmQualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmQualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/qualify" example="retired_active_profile_header" -->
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

$request = new Operations\CrmQualifyLeadRequest(
    company: 'd6123834-b42d-47e8-af50-7f12d34ad269',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'ae5890ec-472f-4847-b53e-e67a50015069',
    body: new Components\CrmQualifyLeadRequest(
        expectedVersion: 883421,
    ),
);

$response = $sdk->crmContactLeads->crmQualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmQualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/qualify" example="success" -->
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

$request = new Operations\CrmQualifyLeadRequest(
    company: '5a173e32-3e83-4ef7-a5ef-d3db2461ccfe',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'c1f4df3f-fd2b-4406-b7cf-8a5704ebdc87',
    body: new Components\CrmQualifyLeadRequest(
        expectedVersion: 883421,
    ),
);

$response = $sdk->crmContactLeads->crmQualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmQualifyLead" method="post" path="/companies/{company}/contacts/{contact}/lead/qualify" example="unsupported_api_version" -->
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

$request = new Operations\CrmQualifyLeadRequest(
    company: '4f03e48e-3800-445c-856b-2ea1e49dae80',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '2d1be9d6-8587-4ccb-9d82-907a5500d04c',
    body: new Components\CrmQualifyLeadRequest(
        expectedVersion: 883421,
    ),
);

$response = $sdk->crmContactLeads->crmQualifyLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\CrmQualifyLeadRequest](../../Models/Operations/CrmQualifyLeadRequest.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\CrmQualifyLeadResponse](../../Models/Operations/CrmQualifyLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmRecordLeadConsent

Record that a lead gave or withdrew consent for a purpose and channel.
- Consents are added to the history of the lead. They never replace earlier ones.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRecordLeadConsent" method="post" path="/companies/{company}/contacts/{contact}/lead/consents" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRecordLeadConsentRequest(
    company: '016d33da-7e8d-4527-84d9-198ead704d38',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '690a935b-7d4e-46f4-a5bf-ad018cc7fec8',
    body: new Components\CrmRecordLeadConsentRequest(
        expectedVersion: 725092,
        purposeKey: '<value>',
        state: Components\CrmRecordLeadConsentRequestState::Denied,
        noticeVersion: 256015,
        locale: Components\CrmRecordLeadConsentRequestLocale::Es,
        evidenceMedium: Components\EvidenceMedium::PublicForm,
        evidenceAt: Utils\Utils::parseDateTime('2024-07-24T11:32:35.684Z'),
        authorType: Components\CrmRecordLeadConsentRequestAuthorType::Manual,
    ),
);

$response = $sdk->crmContactLeads->crmRecordLeadConsent(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRecordLeadConsent" method="post" path="/companies/{company}/contacts/{contact}/lead/consents" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRecordLeadConsentRequest(
    company: '3c07d7f0-666b-4cf5-a25c-7ae0d554791f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '7ba9a5d2-89fa-4ef2-acf8-009052590745',
    body: new Components\CrmRecordLeadConsentRequest(
        expectedVersion: 725092,
        purposeKey: '<value>',
        state: Components\CrmRecordLeadConsentRequestState::Denied,
        noticeVersion: 256015,
        locale: Components\CrmRecordLeadConsentRequestLocale::Es,
        evidenceMedium: Components\EvidenceMedium::PublicForm,
        evidenceAt: Utils\Utils::parseDateTime('2024-07-24T11:32:35.684Z'),
        authorType: Components\CrmRecordLeadConsentRequestAuthorType::Manual,
    ),
);

$response = $sdk->crmContactLeads->crmRecordLeadConsent(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRecordLeadConsent" method="post" path="/companies/{company}/contacts/{contact}/lead/consents" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRecordLeadConsentRequest(
    company: 'ea597339-3124-4e74-9583-8f96088baffe',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'bda849f0-14a5-4c5c-8137-2bdaa197491c',
    body: new Components\CrmRecordLeadConsentRequest(
        expectedVersion: 725092,
        purposeKey: '<value>',
        state: Components\CrmRecordLeadConsentRequestState::Denied,
        noticeVersion: 256015,
        locale: Components\CrmRecordLeadConsentRequestLocale::Es,
        evidenceMedium: Components\EvidenceMedium::PublicForm,
        evidenceAt: Utils\Utils::parseDateTime('2024-07-24T11:32:35.684Z'),
        authorType: Components\CrmRecordLeadConsentRequestAuthorType::Manual,
    ),
);

$response = $sdk->crmContactLeads->crmRecordLeadConsent(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRecordLeadConsent" method="post" path="/companies/{company}/contacts/{contact}/lead/consents" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;
use Factuarea\Sdk\Utils;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRecordLeadConsentRequest(
    company: '5d154513-8662-4891-bfee-810781cc9386',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '85d0ae40-7c21-4da1-9b3f-6ac2b433157b',
    body: new Components\CrmRecordLeadConsentRequest(
        expectedVersion: 725092,
        purposeKey: '<value>',
        state: Components\CrmRecordLeadConsentRequestState::Denied,
        noticeVersion: 256015,
        locale: Components\CrmRecordLeadConsentRequestLocale::Es,
        evidenceMedium: Components\EvidenceMedium::PublicForm,
        evidenceAt: Utils\Utils::parseDateTime('2024-07-24T11:32:35.684Z'),
        authorType: Components\CrmRecordLeadConsentRequestAuthorType::Manual,
    ),
);

$response = $sdk->crmContactLeads->crmRecordLeadConsent(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmRecordLeadConsentRequest](../../Models/Operations/CrmRecordLeadConsentRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmRecordLeadConsentResponse](../../Models/Operations/CrmRecordLeadConsentResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmReopenLead

Bring a discarded lead back to work. Its history is kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReopenLead" method="post" path="/companies/{company}/contacts/{contact}/lead/reopen" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmReopenLeadRequest(
    company: '968e1183-a1c2-499a-ad1f-e480292ad76f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '7f025498-9d68-4aa3-b53d-8d340d7ee9d2',
    body: new Components\CrmReopenLeadRequest(
        expectedVersion: 237359,
    ),
);

$response = $sdk->crmContactLeads->crmReopenLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReopenLead" method="post" path="/companies/{company}/contacts/{contact}/lead/reopen" example="retired_active_profile_header" -->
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

$request = new Operations\CrmReopenLeadRequest(
    company: 'e0b279d9-9289-48a4-917a-66b881495476',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '02af7724-cfe1-4a73-84bc-323a21711852',
    body: new Components\CrmReopenLeadRequest(
        expectedVersion: 237359,
    ),
);

$response = $sdk->crmContactLeads->crmReopenLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReopenLead" method="post" path="/companies/{company}/contacts/{contact}/lead/reopen" example="success" -->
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

$request = new Operations\CrmReopenLeadRequest(
    company: 'c288f4e3-8045-453e-a5a6-f5cc745bf324',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: 'a40e1cf8-9fa7-44d5-ae5f-27945a0420cf',
    body: new Components\CrmReopenLeadRequest(
        expectedVersion: 237359,
    ),
);

$response = $sdk->crmContactLeads->crmReopenLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReopenLead" method="post" path="/companies/{company}/contacts/{contact}/lead/reopen" example="unsupported_api_version" -->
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

$request = new Operations\CrmReopenLeadRequest(
    company: 'b2c942eb-51b3-47cb-a3de-e014fe99b4c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    contact: '18cda97a-2704-45e0-a2ff-d469c4e5c6b3',
    body: new Components\CrmReopenLeadRequest(
        expectedVersion: 237359,
    ),
);

$response = $sdk->crmContactLeads->crmReopenLead(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\CrmReopenLeadRequest](../../Models/Operations/CrmReopenLeadRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\CrmReopenLeadResponse](../../Models/Operations/CrmReopenLeadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 409                | application/json        |
| Errors\Error            | 401, 403, 404, 422, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
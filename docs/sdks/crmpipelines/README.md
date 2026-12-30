# CrmPipelines

## Overview

### Available Operations

* [archivePipelineStage](#archivepipelinestage) - Archive a stage
* [archivePipeline](#archivepipeline) - Archive a pipeline
* [createCrmStagePlaybook](#createcrmstageplaybook) - Create the guide of a stage
* [findCrmStagePlaybook](#findcrmstageplaybook) - Retrieve the guide of a stage
* [saveCrmStagePlaybook](#savecrmstageplaybook) - Update the guide of a stage
* [createPipeline](#createpipeline) - Create a pipeline
* [listPipelines](#listpipelines) - List pipelines
* [getPipeline](#getpipeline) - Retrieve a pipeline
* [updatePipeline](#updatepipeline) - Update a pipeline
* [previewStageRemap](#previewstageremap) - Preview archiving a pipeline or a stage
* [publishCrmStagePlaybook](#publishcrmstageplaybook) - Publish the guide of a stage
* [reorderPipelineStages](#reorderpipelinestages) - Reorder the stages of a pipeline
* [saveLossReason](#savelossreason) - Create or update a loss reason
* [savePipelineStage](#savepipelinestage) - Create or update a stage
* [saveStageHealthConfiguration](#savestagehealthconfiguration) - Configure the health of a stage

## archivePipelineStage

Archive a stage and move its opportunities to `target_stage_id`.
- Call the archive preview first and send its `plan_token` with `confirmed: true`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="archivePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/archive" example="confirmed_receipt" -->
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

$request = new Operations\ArchivePipelineStageRequest(
    company: 'cabf7447-0302-44c0-ac8d-82d8cc356ff8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'a37a3d82-a5f0-4f55-a84d-22370fafd87e',
    stage: '7bc5e017-ae6b-4121-a9e1-82b94074b7f3',
    body: new Components\PipelineArchivePipelineStageRequest(
        expectedVersion: 865602,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="archivePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\ArchivePipelineStageRequest(
    company: '45a189c8-d20d-4f80-b070-57737489bd93',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'e284a973-8df1-4243-9167-4a18daffb5fb',
    stage: '0b2d14aa-32aa-43e5-9f50-e899db5cf95e',
    body: new Components\PipelineArchivePipelineStageRequest(
        expectedVersion: 865602,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="archivePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\ArchivePipelineStageRequest(
    company: '12f0bb32-2513-4eb7-8a91-5aa43c7a4450',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'e8615244-f8d0-4d8d-bee9-fc322de5a25d',
    stage: '68c64ed9-aa5f-46d4-82d7-8d9195ccc47b',
    body: new Components\PipelineArchivePipelineStageRequest(
        expectedVersion: 865602,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="archivePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/archive" example="success" -->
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

$request = new Operations\ArchivePipelineStageRequest(
    company: '33775cf9-3441-4bf2-bcc5-02415cf4bd28',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '6b9bfbd7-b80d-4ee8-996a-97a482c3a685',
    stage: '9014f74a-36cc-4bac-9299-a47601ea5116',
    body: new Components\PipelineArchivePipelineStageRequest(
        expectedVersion: 865602,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="archivePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/archive" example="unsupported_api_version" -->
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

$request = new Operations\ArchivePipelineStageRequest(
    company: '18ac6c54-3c00-4cb2-a083-c6dbfc690651',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'd674685b-cc2f-439f-8fdc-43814c81c505',
    stage: 'b850f2c2-7100-4ec0-8137-f88460e6c9fa',
    body: new Components\PipelineArchivePipelineStageRequest(
        expectedVersion: 865602,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\ArchivePipelineStageRequest](../../Models/Operations/ArchivePipelineStageRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\ArchivePipelineStageResponse](../../Models/Operations/ArchivePipelineStageResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## archivePipeline

Archive a pipeline so it is no longer offered.
- Call the archive preview first and send its `plan_token` with `confirmed: true`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="archivePipeline" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive" example="confirmed_receipt" -->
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

$request = new Operations\ArchivePipelineRequest(
    company: '0b685ed8-1c0a-4b22-9add-2e56a3206f30',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '2b67e9e1-3db2-4f79-9c34-ae5f31e2e1ae',
    body: new Components\PipelineArchivePipelineRequest(
        expectedVersion: 272391,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="archivePipeline" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\ArchivePipelineRequest(
    company: 'cfba7318-a168-4acd-8448-097d86e9395f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'f6957926-c920-40d1-a198-d4c4133de105',
    body: new Components\PipelineArchivePipelineRequest(
        expectedVersion: 272391,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="archivePipeline" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\ArchivePipelineRequest(
    company: '6f148b58-5a7e-4dca-9291-89b619f35280',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'd083251a-9a6a-48c0-a1cd-2534fff192ca',
    body: new Components\PipelineArchivePipelineRequest(
        expectedVersion: 272391,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="archivePipeline" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive" example="success" -->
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

$request = new Operations\ArchivePipelineRequest(
    company: '28f585d2-4dd8-4dc3-85d3-11e00cbe7933',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '94d569c6-bb66-4f87-a710-837682c0fc88',
    body: new Components\PipelineArchivePipelineRequest(
        expectedVersion: 272391,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="archivePipeline" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive" example="unsupported_api_version" -->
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

$request = new Operations\ArchivePipelineRequest(
    company: '4d9fb9f1-cf02-4a1c-99b1-3e6170d4024d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'f503effd-865d-4880-9c63-6ab92f7ea8a9',
    body: new Components\PipelineArchivePipelineRequest(
        expectedVersion: 272391,
        planToken: '<value>',
    ),
);

$response = $sdk->crmPipelines->archivePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                              | Type                                                                                   | Required                                                                               | Description                                                                            |
| -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| `$request`                                                                             | [Operations\ArchivePipelineRequest](../../Models/Operations/ArchivePipelineRequest.md) | :heavy_check_mark:                                                                     | The request object to use for the request.                                             |

### Response

**[?Operations\ArchivePipelineResponse](../../Models/Operations/ArchivePipelineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## createCrmStagePlaybook

Create the guide of a stage as a draft.
- It is not used until you publish it.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="createCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook" example="confirmed_receipt" -->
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

$request = new Operations\CreateCrmStagePlaybookRequest(
    company: '936c5e18-ba3f-412d-b853-e6ead01b3a00',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'cf271a5a-8d94-4a37-8ae5-34c51e00dad1',
    body: new Components\PipelineCreateCrmStagePlaybookRequest(
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->createCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="createCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CreateCrmStagePlaybookRequest(
    company: 'd917cd45-2652-49e7-a82c-6499c234a421',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'd19bd2d4-5647-456f-a241-cd030aa81e90',
    body: new Components\PipelineCreateCrmStagePlaybookRequest(
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->createCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="createCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook" example="retired_active_profile_header" -->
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

$request = new Operations\CreateCrmStagePlaybookRequest(
    company: '54ef014e-b69a-4719-a597-0a3980e4e7a9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '748bce89-24fb-4b93-9185-7332748c9d4d',
    body: new Components\PipelineCreateCrmStagePlaybookRequest(
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->createCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="createCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook" example="success" -->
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

$request = new Operations\CreateCrmStagePlaybookRequest(
    company: '21bd5e39-b2db-4f06-b313-78593326a9dc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'e874bede-196d-41ee-8a6b-6d3d9dcfa729',
    body: new Components\PipelineCreateCrmStagePlaybookRequest(
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->createCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="createCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook" example="unsupported_api_version" -->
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

$request = new Operations\CreateCrmStagePlaybookRequest(
    company: '07836366-4103-45a3-94f5-ce420f189e4e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'fa542327-d81f-4807-a742-1e2c5e46ba4b',
    body: new Components\PipelineCreateCrmStagePlaybookRequest(
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->createCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\CreateCrmStagePlaybookRequest](../../Models/Operations/CreateCrmStagePlaybookRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\CreateCrmStagePlaybookResponse](../../Models/Operations/CreateCrmStagePlaybookResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## findCrmStagePlaybook

Return the guide of a stage: the questions to ask, the evidence to collect and the conditions to move on.
- `version` returns an earlier version of the guide.

### Example Usage

<!-- UsageSnippet language="php" operationID="findCrmStagePlaybook" method="get" path="/companies/{company}/crm/stages/{stage}/playbook" example="success" -->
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



$response = $sdk->crmPipelines->findCrmStagePlaybook(
    company: '9721b40b-da65-4c30-8a90-5d43a6c54e7d',
    stage: '43b8572c-fcfd-4eb2-b635-f706a370a007',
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
| `stage`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the pipeline or service stage.                                                                                                                                                                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `version`                                                                                                                                                                                                                                                                                                                                                                    | *?int*                                                                                                                                                                                                                                                                                                                                                                       | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Version number of the item to return.                                                                                                                                                                                                                                                                                                                                        |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\FindCrmStagePlaybookResponse](../../Models/Operations/FindCrmStagePlaybookResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## saveCrmStagePlaybook

Change the draft of the guide of a stage.
- Send the `expectedVersion` you last read. If the guide has changed since then, the answer is `409`.
- The published guide does not change until you publish the draft.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="saveCrmStagePlaybook" method="patch" path="/companies/{company}/crm/stages/{stage}/playbook" example="confirmed_receipt" -->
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

$request = new Operations\SaveCrmStagePlaybookRequest(
    company: '6439c90f-f868-4cf4-bfbc-962f0235073f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '3a44a223-7a02-4688-a2bf-1164a3abe53a',
    body: new Components\PipelineSaveCrmStagePlaybookRequest(
        expectedVersion: 242557,
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="saveCrmStagePlaybook" method="patch" path="/companies/{company}/crm/stages/{stage}/playbook" example="factuarea_version_invalid_format" -->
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

$request = new Operations\SaveCrmStagePlaybookRequest(
    company: 'db3ffa51-c9c0-4bad-bbfa-c8fb00c3d774',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '86bd966a-c7f6-49f7-8fbf-819d7dcd7f58',
    body: new Components\PipelineSaveCrmStagePlaybookRequest(
        expectedVersion: 242557,
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="saveCrmStagePlaybook" method="patch" path="/companies/{company}/crm/stages/{stage}/playbook" example="retired_active_profile_header" -->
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

$request = new Operations\SaveCrmStagePlaybookRequest(
    company: '32d98b47-252e-459b-8031-e73b97361c19',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '015a6986-5a63-4744-9aa0-2640e614ffe3',
    body: new Components\PipelineSaveCrmStagePlaybookRequest(
        expectedVersion: 242557,
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="saveCrmStagePlaybook" method="patch" path="/companies/{company}/crm/stages/{stage}/playbook" example="success" -->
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

$request = new Operations\SaveCrmStagePlaybookRequest(
    company: '8982d956-8664-47ef-9849-a4fc5e5316bd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'fdb224f8-455b-44aa-af1f-9beba082de9e',
    body: new Components\PipelineSaveCrmStagePlaybookRequest(
        expectedVersion: 242557,
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="saveCrmStagePlaybook" method="patch" path="/companies/{company}/crm/stages/{stage}/playbook" example="unsupported_api_version" -->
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

$request = new Operations\SaveCrmStagePlaybookRequest(
    company: '40dafda4-0a33-44b4-8636-da31985eacbb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'ca5cd5f1-bc19-4229-9a98-41dc2cc3e30d',
    body: new Components\PipelineSaveCrmStagePlaybookRequest(
        expectedVersion: 242557,
        questionsJson: '<value>',
        evidenceKindsJson: '<value>',
        blockingRulesJson: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\SaveCrmStagePlaybookRequest](../../Models/Operations/SaveCrmStagePlaybookRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\SaveCrmStagePlaybookResponse](../../Models/Operations/SaveCrmStagePlaybookResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## createPipeline

Create a sales pipeline with its first stage.
- `visibility` is `company` for everyone or `team` for the teams in `team_ids`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="createPipeline" method="post" path="/companies/{company}/crm/pipelines" example="confirmed_receipt" -->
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

$body = new Components\PipelineCreatePipelineRequest(
    name: '<value>',
    visibility: Components\PipelineCreatePipelineRequestVisibility::Team,
    teamIds: [],
    initialStage: new Components\InitialStage(
        name: '<value>',
        probability: '<value>',
        definitionVersion: 654991,
    ),
);

$response = $sdk->crmPipelines->createPipeline(
    company: '77b26cc0-c942-4af7-84c4-63e786aa3d48',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="createPipeline" method="post" path="/companies/{company}/crm/pipelines" example="factuarea_version_invalid_format" -->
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

$body = new Components\PipelineCreatePipelineRequest(
    name: '<value>',
    visibility: Components\PipelineCreatePipelineRequestVisibility::Team,
    teamIds: [],
    initialStage: new Components\InitialStage(
        name: '<value>',
        probability: '<value>',
        definitionVersion: 654991,
    ),
);

$response = $sdk->crmPipelines->createPipeline(
    company: '649fb86d-b5a0-41d7-ac8e-360ac7a29554',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="createPipeline" method="post" path="/companies/{company}/crm/pipelines" example="retired_active_profile_header" -->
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

$body = new Components\PipelineCreatePipelineRequest(
    name: '<value>',
    visibility: Components\PipelineCreatePipelineRequestVisibility::Team,
    teamIds: [],
    initialStage: new Components\InitialStage(
        name: '<value>',
        probability: '<value>',
        definitionVersion: 654991,
    ),
);

$response = $sdk->crmPipelines->createPipeline(
    company: 'faa8faf2-9670-467a-ac11-cc30daca908c',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="createPipeline" method="post" path="/companies/{company}/crm/pipelines" example="success" -->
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

$body = new Components\PipelineCreatePipelineRequest(
    name: '<value>',
    visibility: Components\PipelineCreatePipelineRequestVisibility::Team,
    teamIds: [],
    initialStage: new Components\InitialStage(
        name: '<value>',
        probability: '<value>',
        definitionVersion: 654991,
    ),
);

$response = $sdk->crmPipelines->createPipeline(
    company: '3a2219ed-f014-4dab-bba4-19475a874e01',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="createPipeline" method="post" path="/companies/{company}/crm/pipelines" example="unsupported_api_version" -->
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

$body = new Components\PipelineCreatePipelineRequest(
    name: '<value>',
    visibility: Components\PipelineCreatePipelineRequestVisibility::Team,
    teamIds: [],
    initialStage: new Components\InitialStage(
        name: '<value>',
        probability: '<value>',
        definitionVersion: 654991,
    ),
);

$response = $sdk->crmPipelines->createPipeline(
    company: '46228aaf-30e1-4d7a-8a97-a52a88edb336',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\PipelineCreatePipelineRequest](../../Models/Components/PipelineCreatePipelineRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                        | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields, up to 256 KiB. An omitted field keeps its value and `null` clears an optional one. Stage probabilities are decimal strings.                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CreatePipelineResponse](../../Models/Operations/CreatePipelineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## listPipelines

Return the sales pipelines you can see, with their stages.

### Example Usage

<!-- UsageSnippet language="php" operationID="listPipelines" method="get" path="/companies/{company}/crm/pipelines" example="success" -->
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

$request = new Operations\ListPipelinesRequest(
    company: 'aa99b0d5-569a-4556-ac6a-ba7c2e80a1a1',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmPipelines->listPipelines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                          | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `$request`                                                                         | [Operations\ListPipelinesRequest](../../Models/Operations/ListPipelinesRequest.md) | :heavy_check_mark:                                                                 | The request object to use for the request.                                         |

### Response

**[?Operations\ListPipelinesResponse](../../Models/Operations/ListPipelinesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## getPipeline

Return a pipeline with its stages, loss reasons and rules.

### Example Usage

<!-- UsageSnippet language="php" operationID="getPipeline" method="get" path="/companies/{company}/crm/pipelines/{pipeline}" example="success" -->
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



$response = $sdk->crmPipelines->getPipeline(
    company: 'a281833c-6d5a-46a0-b46a-1346ce0f8c60',
    pipeline: '4d83d344-6f3f-41ae-931f-51fb3fdaa1ef',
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
| `pipeline`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the pipeline.                                                                                                                                                                                                                                                                                                                                 |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `includeArchived`                                                                                                                                                                                                                                                                                                                                                            | *?bool*                                                                                                                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `true` to include archived records.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\GetPipelineResponse](../../Models/Operations/GetPipelineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## updatePipeline

Change the name, the visibility or the rules of a pipeline.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="updatePipeline" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}" example="confirmed_receipt" -->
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

$request = new Operations\UpdatePipelineRequest(
    company: 'aae6d801-436f-4389-9cf8-1da01d76f0c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'fd0fb2ff-8808-492c-ae39-dad0d1763169',
    body: new Components\PipelineUpdatePipelineRequest(
        expectedVersion: 996875,
    ),
);

$response = $sdk->crmPipelines->updatePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="updatePipeline" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\UpdatePipelineRequest(
    company: '02c9b5c6-719b-4a89-80a9-3cb63b53e3c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '4e31e283-c30b-41f4-a563-b37d1a243c43',
    body: new Components\PipelineUpdatePipelineRequest(
        expectedVersion: 996875,
    ),
);

$response = $sdk->crmPipelines->updatePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="updatePipeline" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}" example="retired_active_profile_header" -->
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

$request = new Operations\UpdatePipelineRequest(
    company: '4979cedd-e93d-4e2f-89be-8610572c4c63',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '50dc942c-848b-42a0-9939-cf0e14cf74ba',
    body: new Components\PipelineUpdatePipelineRequest(
        expectedVersion: 996875,
    ),
);

$response = $sdk->crmPipelines->updatePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="updatePipeline" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}" example="success" -->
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

$request = new Operations\UpdatePipelineRequest(
    company: '39a6d3d2-86ce-42a0-b818-5af1fb7077fb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '90325656-c816-459e-938b-4c099a5bbe58',
    body: new Components\PipelineUpdatePipelineRequest(
        expectedVersion: 996875,
    ),
);

$response = $sdk->crmPipelines->updatePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="updatePipeline" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}" example="unsupported_api_version" -->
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

$request = new Operations\UpdatePipelineRequest(
    company: 'cbcbc168-631d-4a0d-9b3c-8ae3644b11f3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '43ae3fc2-73a5-400d-82f0-8d847f33c0f5',
    body: new Components\PipelineUpdatePipelineRequest(
        expectedVersion: 996875,
    ),
);

$response = $sdk->crmPipelines->updatePipeline(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\UpdatePipelineRequest](../../Models/Operations/UpdatePipelineRequest.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\UpdatePipelineResponse](../../Models/Operations/UpdatePipelineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## previewStageRemap

Return the opportunities affected by archiving a pipeline or one of its stages, and the `plan_token` to confirm it.
- It only calculates: nothing is archived or moved.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="previewStageRemap" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive-preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\PipelinePreviewStageRemapRequest();

$response = $sdk->crmPipelines->previewStageRemap(
    company: '946b65a2-25b1-4cb2-9652-920dec200f92',
    pipeline: '4aba1f0d-0f7b-4f82-8d88-38883e4b30b5',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="previewStageRemap" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive-preview" example="retired_active_profile_header" -->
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

$body = new Components\PipelinePreviewStageRemapRequest();

$response = $sdk->crmPipelines->previewStageRemap(
    company: '738ce744-7d45-4882-b121-1ae8ab6d2cbf',
    pipeline: '70c60d3c-9151-4509-9938-fd0eb09a164c',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="previewStageRemap" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive-preview" example="success" -->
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

$body = new Components\PipelinePreviewStageRemapRequest();

$response = $sdk->crmPipelines->previewStageRemap(
    company: '5758584b-b0cb-4cc1-b98b-7b37b606e92e',
    pipeline: '7810440c-f23b-4c7b-a166-bd7996857ca5',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="previewStageRemap" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/archive-preview" example="unsupported_api_version" -->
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

$body = new Components\PipelinePreviewStageRemapRequest();

$response = $sdk->crmPipelines->previewStageRemap(
    company: '26b8176d-a555-4611-977f-50a8492c107c',
    pipeline: '3e02e018-8f58-4fa7-9bfe-f5693f9eebd6',
    body: $body,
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
| `pipeline`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the pipeline.                                                                                                                                                                                                                                                                                                                                 |                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\PipelinePreviewStageRemapRequest](../../Models/Components/PipelinePreviewStageRemapRequest.md)                                                                                                                                                                                                                                                                   | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | JSON object with only the documented fields, up to 256 KiB. An omitted field keeps its value and `null` clears an optional one. Stage probabilities are decimal strings.                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PreviewStageRemapResponse](../../Models/Operations/PreviewStageRemapResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publishCrmStagePlaybook

Publish the draft of the guide so the team starts using it.
- Send the `expectedVersion` you last read. If the guide has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="publishCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook/publish" example="confirmed_receipt" -->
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

$request = new Operations\PublishCrmStagePlaybookRequest(
    company: '2694745d-cc02-4904-848f-330d32b272ec',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'f4558387-a8b3-4040-93ab-fe5df32b9751',
    body: new Components\PipelinePublishCrmStagePlaybookRequest(
        expectedVersion: 657151,
    ),
);

$response = $sdk->crmPipelines->publishCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="publishCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook/publish" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublishCrmStagePlaybookRequest(
    company: '939d4c3d-f9b4-4c16-a7c8-d96b6b59fc0b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'c8a59d32-a315-45f8-a8b5-39df1fa59d8b',
    body: new Components\PipelinePublishCrmStagePlaybookRequest(
        expectedVersion: 657151,
    ),
);

$response = $sdk->crmPipelines->publishCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="publishCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook/publish" example="retired_active_profile_header" -->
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

$request = new Operations\PublishCrmStagePlaybookRequest(
    company: '5d4fbff9-8523-4eeb-95a3-99c3769551c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '186820ce-1a76-4c35-b3af-c8c7d77dc29d',
    body: new Components\PipelinePublishCrmStagePlaybookRequest(
        expectedVersion: 657151,
    ),
);

$response = $sdk->crmPipelines->publishCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="publishCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook/publish" example="success" -->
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

$request = new Operations\PublishCrmStagePlaybookRequest(
    company: 'e160ffd5-ff0c-4d82-a882-10a79d66c2e6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: '71ed16b7-2d21-41b4-9c8c-47b278592b92',
    body: new Components\PipelinePublishCrmStagePlaybookRequest(
        expectedVersion: 657151,
    ),
);

$response = $sdk->crmPipelines->publishCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="publishCrmStagePlaybook" method="post" path="/companies/{company}/crm/stages/{stage}/playbook/publish" example="unsupported_api_version" -->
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

$request = new Operations\PublishCrmStagePlaybookRequest(
    company: '0a6e4411-6f09-444d-a7bc-9f3fdcee2366',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    stage: 'd423166c-91d3-4b64-a862-d011b58b7d60',
    body: new Components\PipelinePublishCrmStagePlaybookRequest(
        expectedVersion: 657151,
    ),
);

$response = $sdk->crmPipelines->publishCrmStagePlaybook(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\PublishCrmStagePlaybookRequest](../../Models/Operations/PublishCrmStagePlaybookRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\PublishCrmStagePlaybookResponse](../../Models/Operations/PublishCrmStagePlaybookResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## reorderPipelineStages

Set the order of the stages. Send all of them, in the new order.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="reorderPipelineStages" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/order" example="confirmed_receipt" -->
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

$request = new Operations\ReorderPipelineStagesRequest(
    company: '2e2ea0fb-6790-49de-9043-bfe701fc4527',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '3405750c-bd95-449a-bd4e-6df6a16c5ab7',
    body: new Components\PipelineReorderPipelineStagesRequest(
        expectedVersion: 192380,
        stageIds: [
            'e627e0ba-77de-48b9-ba5c-64b8ee1c5347',
            'f7c22203-fffe-4f5d-9604-ef226359bfd9',
            '905dddfb-c199-4ba4-9df8-6e0df1f4b7ce',
        ],
    ),
);

$response = $sdk->crmPipelines->reorderPipelineStages(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="reorderPipelineStages" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/order" example="factuarea_version_invalid_format" -->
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

$request = new Operations\ReorderPipelineStagesRequest(
    company: '5edd5d8e-1ef0-4de1-b363-37e9fe924cb7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '0782a69d-34d5-4642-9777-ccad92a6e94b',
    body: new Components\PipelineReorderPipelineStagesRequest(
        expectedVersion: 192380,
        stageIds: [
            'e627e0ba-77de-48b9-ba5c-64b8ee1c5347',
            'f7c22203-fffe-4f5d-9604-ef226359bfd9',
            '905dddfb-c199-4ba4-9df8-6e0df1f4b7ce',
        ],
    ),
);

$response = $sdk->crmPipelines->reorderPipelineStages(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="reorderPipelineStages" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/order" example="retired_active_profile_header" -->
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

$request = new Operations\ReorderPipelineStagesRequest(
    company: '78b6e180-947c-4a49-812c-1f371ed4f74a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'ef001404-54d5-4b1c-957d-35d2b47cd4b9',
    body: new Components\PipelineReorderPipelineStagesRequest(
        expectedVersion: 192380,
        stageIds: [
            'e627e0ba-77de-48b9-ba5c-64b8ee1c5347',
            'f7c22203-fffe-4f5d-9604-ef226359bfd9',
            '905dddfb-c199-4ba4-9df8-6e0df1f4b7ce',
        ],
    ),
);

$response = $sdk->crmPipelines->reorderPipelineStages(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="reorderPipelineStages" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/order" example="success" -->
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

$request = new Operations\ReorderPipelineStagesRequest(
    company: '99dd2e26-0529-4491-b15a-2c8cecc79eb9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '5d975ff9-793d-4657-8041-fd3c539a3aa3',
    body: new Components\PipelineReorderPipelineStagesRequest(
        expectedVersion: 192380,
        stageIds: [
            'e627e0ba-77de-48b9-ba5c-64b8ee1c5347',
            'f7c22203-fffe-4f5d-9604-ef226359bfd9',
            '905dddfb-c199-4ba4-9df8-6e0df1f4b7ce',
        ],
    ),
);

$response = $sdk->crmPipelines->reorderPipelineStages(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="reorderPipelineStages" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/order" example="unsupported_api_version" -->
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

$request = new Operations\ReorderPipelineStagesRequest(
    company: 'ad5d31c0-b315-4c63-a1b1-1433957900f5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'c544f039-69fb-4e31-b110-f1f4204cb9c0',
    body: new Components\PipelineReorderPipelineStagesRequest(
        expectedVersion: 192380,
        stageIds: [
            'e627e0ba-77de-48b9-ba5c-64b8ee1c5347',
            'f7c22203-fffe-4f5d-9604-ef226359bfd9',
            '905dddfb-c199-4ba4-9df8-6e0df1f4b7ce',
        ],
    ),
);

$response = $sdk->crmPipelines->reorderPipelineStages(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\ReorderPipelineStagesRequest](../../Models/Operations/ReorderPipelineStagesRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\ReorderPipelineStagesResponse](../../Models/Operations/ReorderPipelineStagesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## saveLossReason

Add a loss reason to a pipeline, or change one if you send its identifier.
- These are the reasons you can choose when an opportunity is closed as lost.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="saveLossReason" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/loss-reasons/save" example="confirmed_receipt" -->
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

$request = new Operations\SaveLossReasonRequest(
    company: 'a47ef1ea-8490-4db0-9ca5-1e9e01a99ab8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '60e5b29a-5b4a-41ca-b04e-97532fab1541',
    body: new Components\PipelineSaveLossReasonRequest2(
        expectedVersion: 936584,
        label: '<value>',
    ),
);

$response = $sdk->crmPipelines->saveLossReason(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="saveLossReason" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/loss-reasons/save" example="factuarea_version_invalid_format" -->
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

$request = new Operations\SaveLossReasonRequest(
    company: '130d4b2f-3680-4d8e-91ee-68bfcf463f15',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'b36a6163-a308-49e2-a23f-c0204854f8e5',
    body: new Components\PipelineSaveLossReasonRequest1(
        id: '6a13456e-3195-410c-b461-bb33a50aa5ad',
        expectedVersion: 486502,
    ),
);

$response = $sdk->crmPipelines->saveLossReason(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="saveLossReason" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/loss-reasons/save" example="retired_active_profile_header" -->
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

$request = new Operations\SaveLossReasonRequest(
    company: '6a635cad-849e-4112-a3f0-a6a48e363a27',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'a2f6be9f-d208-41fc-be02-e7a4accca182',
    body: new Components\PipelineSaveLossReasonRequest1(
        id: '6a13456e-3195-410c-b461-bb33a50aa5ad',
        expectedVersion: 486502,
    ),
);

$response = $sdk->crmPipelines->saveLossReason(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="saveLossReason" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/loss-reasons/save" example="success" -->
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

$request = new Operations\SaveLossReasonRequest(
    company: 'a30380c9-cc49-4e56-9303-e580e67146b2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '69c60152-8fae-42ce-b6f0-694c9b56f076',
    body: new Components\PipelineSaveLossReasonRequest1(
        id: '6a13456e-3195-410c-b461-bb33a50aa5ad',
        expectedVersion: 486502,
    ),
);

$response = $sdk->crmPipelines->saveLossReason(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="saveLossReason" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/loss-reasons/save" example="unsupported_api_version" -->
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

$request = new Operations\SaveLossReasonRequest(
    company: 'fd176336-d608-4d96-917c-1e4d40633d61',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'c190d58a-79c0-417a-9743-398621825a12',
    body: new Components\PipelineSaveLossReasonRequest1(
        id: '6a13456e-3195-410c-b461-bb33a50aa5ad',
        expectedVersion: 486502,
    ),
);

$response = $sdk->crmPipelines->saveLossReason(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                            | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `$request`                                                                           | [Operations\SaveLossReasonRequest](../../Models/Operations/SaveLossReasonRequest.md) | :heavy_check_mark:                                                                   | The request object to use for the request.                                           |

### Response

**[?Operations\SaveLossReasonResponse](../../Models/Operations/SaveLossReasonResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## savePipelineStage

Add a stage to a pipeline, or change one if you send its identifier.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: confirmed_receipt

<!-- UsageSnippet language="php" operationID="savePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/save" example="confirmed_receipt" -->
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

$request = new Operations\SavePipelineStageRequest(
    company: 'e73063ed-7276-4d96-94db-9e5ce6c53e7d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'bdfde392-826d-46db-beda-ca450e9ef922',
    body: new Components\PipelineSavePipelineStageRequest2(
        expectedVersion: 207056,
        name: '<value>',
        probability: '<value>',
        definitionVersion: 149331,
    ),
);

$response = $sdk->crmPipelines->savePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="savePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/save" example="factuarea_version_invalid_format" -->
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

$request = new Operations\SavePipelineStageRequest(
    company: '2389c4fa-1727-4c56-b519-54f1c53eae19',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '5e1144d5-58fb-4d7d-9ccd-e6fb9d4d2872',
    body: new Components\PipelineSavePipelineStageRequest1(
        id: '337d3e12-7075-490e-b700-7c6f839825c3',
        expectedVersion: 857319,
        definitionVersion: 249393,
    ),
);

$response = $sdk->crmPipelines->savePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="savePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/save" example="retired_active_profile_header" -->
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

$request = new Operations\SavePipelineStageRequest(
    company: '1326a3e7-ad93-4179-9a18-26511b6ae918',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '642ce6d1-be55-4d1e-a401-9cd0087bda75',
    body: new Components\PipelineSavePipelineStageRequest1(
        id: '337d3e12-7075-490e-b700-7c6f839825c3',
        expectedVersion: 857319,
        definitionVersion: 249393,
    ),
);

$response = $sdk->crmPipelines->savePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="savePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/save" example="success" -->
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

$request = new Operations\SavePipelineStageRequest(
    company: '519383a5-1b64-4d73-b946-9042e528583d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: 'a8d2c741-d648-4a23-80eb-cdc5bd5a0d25',
    body: new Components\PipelineSavePipelineStageRequest2(
        expectedVersion: 207056,
        name: '<value>',
        probability: '<value>',
        definitionVersion: 149331,
    ),
);

$response = $sdk->crmPipelines->savePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="savePipelineStage" method="post" path="/companies/{company}/crm/pipelines/{pipeline}/stages/save" example="unsupported_api_version" -->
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

$request = new Operations\SavePipelineStageRequest(
    company: 'fa66758d-4554-42d4-b89f-e40c5f68ebcf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    pipeline: '8be7b45c-eb7e-46b3-a174-77eeed9d15a2',
    body: new Components\PipelineSavePipelineStageRequest2(
        expectedVersion: 207056,
        name: '<value>',
        probability: '<value>',
        definitionVersion: 149331,
    ),
);

$response = $sdk->crmPipelines->savePipelineStage(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\SavePipelineStageRequest](../../Models/Operations/SavePipelineStageRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\SavePipelineStageResponse](../../Models/Operations/SavePipelineStageResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## saveStageHealthConfiguration

Set the limits from which an opportunity in this stage is considered at risk.
- Send `null` to remove the limits. There are no default ones.
- Send the versions of the pipeline and of the stage. If either has changed, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="saveStageHealthConfiguration" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/health-configuration" example="factuarea_version_invalid_format" -->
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

$request = new Operations\SaveStageHealthConfigurationRequest(
    company: 'bc376817-36d0-408a-8f8e-276bda59b1be',
    pipeline: '76286074-3882-4ef4-a5a0-8c847e98fce0',
    stage: 'ea1f5117-2e08-470f-80d6-b277b645af6b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\SaveStageHealthConfigurationRequestBody(
        expectedVersion: 160031,
        expectedStageRevision: 946000,
        healthConfiguration: new Operations\HealthConfigurationRequest(
            expectedDays: 482035,
            warningDays: null,
            stalledMultiplier: '<value>',
        ),
    ),
);

$response = $sdk->crmPipelines->saveStageHealthConfiguration(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="saveStageHealthConfiguration" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/health-configuration" example="retired_active_profile_header" -->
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

$request = new Operations\SaveStageHealthConfigurationRequest(
    company: 'a19f4e49-e74b-4326-b815-2d861c67a2b5',
    pipeline: '3288d2b7-e7ef-40f3-9264-1c1092c23d5a',
    stage: '73dc8096-3b58-4921-9204-46e321d05509',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\SaveStageHealthConfigurationRequestBody(
        expectedVersion: 160031,
        expectedStageRevision: 946000,
        healthConfiguration: new Operations\HealthConfigurationRequest(
            expectedDays: 482035,
            warningDays: null,
            stalledMultiplier: '<value>',
        ),
    ),
);

$response = $sdk->crmPipelines->saveStageHealthConfiguration(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="saveStageHealthConfiguration" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/health-configuration" example="success" -->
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

$request = new Operations\SaveStageHealthConfigurationRequest(
    company: '4907187f-c3fd-4104-bbc9-5e8dadc0571b',
    pipeline: 'b0d214ae-c468-4463-a3fd-addc6598e5e0',
    stage: 'bad97740-76e7-4e53-a8b7-7ea224c9ff02',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\SaveStageHealthConfigurationRequestBody(
        expectedVersion: 160031,
        expectedStageRevision: 946000,
        healthConfiguration: new Operations\HealthConfigurationRequest(
            expectedDays: 482035,
            warningDays: null,
            stalledMultiplier: '<value>',
        ),
    ),
);

$response = $sdk->crmPipelines->saveStageHealthConfiguration(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="saveStageHealthConfiguration" method="patch" path="/companies/{company}/crm/pipelines/{pipeline}/stages/{stage}/health-configuration" example="unsupported_api_version" -->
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

$request = new Operations\SaveStageHealthConfigurationRequest(
    company: '56f4e96d-4e66-4f11-a982-2a662ad0f369',
    pipeline: '1f272fec-a3a6-423a-a21d-530b1d20dd29',
    stage: '6f022d3f-51ab-4cca-8e59-81b9de9e3685',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\SaveStageHealthConfigurationRequestBody(
        expectedVersion: 160031,
        expectedStageRevision: 946000,
        healthConfiguration: new Operations\HealthConfigurationRequest(
            expectedDays: 482035,
            warningDays: null,
            stalledMultiplier: '<value>',
        ),
    ),
);

$response = $sdk->crmPipelines->saveStageHealthConfiguration(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\SaveStageHealthConfigurationRequest](../../Models/Operations/SaveStageHealthConfigurationRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\SaveStageHealthConfigurationResponse](../../Models/Operations/SaveStageHealthConfigurationResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
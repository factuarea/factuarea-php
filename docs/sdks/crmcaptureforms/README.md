# CrmCaptureForms

## Overview

### Available Operations

* [crmGetCaptureForm](#crmgetcaptureform) - Retrieve a capture form
* [crmGetCaptureMetricsSummary](#crmgetcapturemetricssummary) - Retrieve the metrics of all forms
* [crmGetCaptureMetrics](#crmgetcapturemetrics) - Retrieve the metrics of a form
* [crmGetOriginalCaptureFormSave](#crmgetoriginalcaptureformsave) - Check the result of saving a form
* [crmListCaptureForms](#crmlistcaptureforms) - List capture forms
* [crmSaveCaptureForm](#crmsavecaptureform) - Create or update a capture form
* [crmPrepareCaptureFormSave](#crmpreparecaptureformsave) - Prepare a safe save of a form
* [crmPublishCaptureForm](#crmpublishcaptureform) - Publish a capture form
* [crmReauthorizeCaptureForm](#crmreauthorizecaptureform) - Change the person responsible for a form
* [crmRotateCaptureAccess](#crmrotatecaptureaccess) - Renew the code of a form

## crmGetCaptureForm

Return a form with its fields, texts and publication.
- `publication_preview` returns the `snapshot_checksum` you need to publish it.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCaptureForm" method="get" path="/companies/{company}/crm/capture/forms/{form}" example="success" -->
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



$response = $sdk->crmCaptureForms->crmGetCaptureForm(
    company: '035d3625-d25f-4210-a602-e3a5a86dac3a',
    form: '9f2efd6c-b372-450a-b2c4-1ad90308b7ca',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    publicationPreview: false

);

if ($response->crmGetCaptureFormResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `form`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the capture form.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `publicationPreview`                                                                                                                                                                                                                                                                                                                                                         | *?bool*                                                                                                                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `true` to return the preview of what publishing would do.                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmGetCaptureFormResponse](../../Models/Operations/CrmGetCaptureFormResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCaptureMetricsSummary

Return the views, submissions and conversion of all your forms between two dates.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCaptureMetricsSummary" method="get" path="/companies/{company}/crm/capture/forms/metrics" example="success" -->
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

$request = new Operations\CrmGetCaptureMetricsSummaryRequest(
    company: '8967f2ae-6c4a-4e4f-b78e-aa9b27588650',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    from: Utils\Utils::parseDateTime('2025-04-16T13:39:22.009Z'),
    to: Utils\Utils::parseDateTime('2026-11-23T04:42:06.782Z'),
);

$response = $sdk->crmCaptureForms->crmGetCaptureMetricsSummary(
    request: $request
);

if ($response->crmGetCaptureMetricsSummaryResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\CrmGetCaptureMetricsSummaryRequest](../../Models/Operations/CrmGetCaptureMetricsSummaryRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\CrmGetCaptureMetricsSummaryResponse](../../Models/Operations/CrmGetCaptureMetricsSummaryResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCaptureMetrics

Return the views, submissions and conversion of a form between two dates.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCaptureMetrics" method="get" path="/companies/{company}/crm/capture/forms/{form}/metrics" example="success" -->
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

$request = new Operations\CrmGetCaptureMetricsRequest(
    company: 'd997987d-f161-4f98-bc9b-6371c1a09209',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '9e178216-8649-452d-8d98-74b4bedee2bf',
    from: Utils\Utils::parseDateTime('2025-12-22T02:00:44.712Z'),
    to: Utils\Utils::parseDateTime('2026-11-08T08:17:39.264Z'),
);

$response = $sdk->crmCaptureForms->crmGetCaptureMetrics(
    request: $request
);

if ($response->crmGetCaptureMetricsResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                        | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `$request`                                                                                       | [Operations\CrmGetCaptureMetricsRequest](../../Models/Operations/CrmGetCaptureMetricsRequest.md) | :heavy_check_mark:                                                                               | The request object to use for the request.                                                       |

### Response

**[?Operations\CrmGetCaptureMetricsResponse](../../Models/Operations/CrmGetCaptureMetricsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOriginalCaptureFormSave

Find out what happened with a request to save a form whose answer you did not receive.
- Send the `X-Crm-Save-Attempt` you used and the SHA-256 of the exact body in `original_body_sha256`.
- It only reads: it never saves the form.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOriginalCaptureFormSave" method="get" path="/companies/{company}/crm/capture/forms/save-original" example="success" -->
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



$response = $sdk->crmCaptureForms->crmGetOriginalCaptureFormSave(
    company: '9202e3a3-f35c-4755-af8f-b74fefd894ba',
    xCrmSaveAttempt: '<value>',
    originalBodySha256: '<value>',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->crmGetOriginalCaptureFormSaveResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `xCrmSaveAttempt`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Key returned when the submission or the form was prepared, up to 4096 bytes and without spaces. It works like a password: do not log it or store it.                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `originalBodySha256`                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | SHA-256 of the exact body of the original write, as 64 lowercase hexadecimal characters.                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetOriginalCaptureFormSaveResponse](../../Models/Operations/CrmGetOriginalCaptureFormSaveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListCaptureForms

Return the forms that capture leads on your website, with filters and cursor pagination.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListCaptureForms" method="get" path="/companies/{company}/crm/capture/forms" example="success" -->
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

$request = new Operations\CrmListCaptureFormsRequest(
    company: '4b7ca7f1-6215-4400-aa35-ea34096f31dd',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmCaptureForms->crmListCaptureForms(
    request: $request
);

if ($response->crmListCaptureFormsResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmListCaptureFormsRequest](../../Models/Operations/CrmListCaptureFormsRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmListCaptureFormsResponse](../../Models/Operations/CrmListCaptureFormsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmSaveCaptureForm

Create a form, or change one if you send its `form_id` and `expected_version`.
- The published form does not change until you publish it again.
- To make sure a retry is never saved twice, prepare the request first and send the `X-Crm-Save-Attempt` header it returns.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSaveCaptureForm" method="post" path="/companies/{company}/crm/capture/forms" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSaveCaptureFormRequest(
    company: '907b7338-8098-4a54-87a5-75311f51ed10',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CrmSaveCaptureFormRequest(
        configuration: new Components\CrmSaveCaptureFormRequestConfiguration(),
    ),
);

$response = $sdk->crmCaptureForms->crmSaveCaptureForm(
    request: $request
);

if ($response->crmSaveCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSaveCaptureForm" method="post" path="/companies/{company}/crm/capture/forms" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSaveCaptureFormRequest(
    company: '88ff5f0a-dd6c-4cf4-9deb-57132bc43c95',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CrmSaveCaptureFormRequest(
        configuration: new Components\CrmSaveCaptureFormRequestConfiguration(),
    ),
);

$response = $sdk->crmCaptureForms->crmSaveCaptureForm(
    request: $request
);

if ($response->crmSaveCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSaveCaptureForm" method="post" path="/companies/{company}/crm/capture/forms" example="success" -->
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

$request = new Operations\CrmSaveCaptureFormRequest(
    company: 'a0749c09-d410-4167-89a3-2497c943e24a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CrmSaveCaptureFormRequest(
        configuration: new Components\CrmSaveCaptureFormRequestConfiguration(),
    ),
);

$response = $sdk->crmCaptureForms->crmSaveCaptureForm(
    request: $request
);

if ($response->crmSaveCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSaveCaptureForm" method="post" path="/companies/{company}/crm/capture/forms" example="unsupported_api_version" -->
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

$request = new Operations\CrmSaveCaptureFormRequest(
    company: 'f30e8e99-a9f0-4dc0-b42f-0722fe68a1cf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CrmSaveCaptureFormRequest(
        configuration: new Components\CrmSaveCaptureFormRequestConfiguration(),
    ),
);

$response = $sdk->crmCaptureForms->crmSaveCaptureForm(
    request: $request
);

if ($response->crmSaveCaptureFormResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\CrmSaveCaptureFormRequest](../../Models/Operations/CrmSaveCaptureFormRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\CrmSaveCaptureFormResponse](../../Models/Operations/CrmSaveCaptureFormResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmPrepareCaptureFormSave

Return the `X-Crm-Save-Attempt` value that makes saving a form safe to retry.
- `original_body_sha256` is the SHA-256 of the exact body you are going to send. Do not change the body afterwards.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmPrepareCaptureFormSave" method="get" path="/companies/{company}/crm/capture/forms/save-attempt" example="success" -->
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

$request = new Operations\CrmPrepareCaptureFormSaveRequest(
    company: 'f97bed46-a644-4edb-a3bd-0d1d8d3b294c',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    originalBodySha256: '<value>',
);

$response = $sdk->crmCaptureForms->crmPrepareCaptureFormSave(
    request: $request
);

if ($response->crmPrepareCaptureFormSaveResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\CrmPrepareCaptureFormSaveRequest](../../Models/Operations/CrmPrepareCaptureFormSaveRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\CrmPrepareCaptureFormSaveResponse](../../Models/Operations/CrmPrepareCaptureFormSaveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmPublishCaptureForm

Publish the current version of a form on your website.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `snapshot_checksum` comes from the preview of the form, so you publish exactly what you reviewed.
- Send `confirmed: true`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmPublishCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/publish" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmPublishCaptureFormRequest(
    company: 'd142f408-404b-45f3-b8d3-a49e20c31271',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '64b8e1e4-92ed-439c-96a3-e5b32ea7bec4',
    body: new Components\CrmPublishCaptureFormRequest(
        expectedVersion: 405611,
        snapshotChecksum: '<value>',
    ),
);

$response = $sdk->crmCaptureForms->crmPublishCaptureForm(
    request: $request
);

if ($response->crmPublishCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmPublishCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/publish" example="retired_active_profile_header" -->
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

$request = new Operations\CrmPublishCaptureFormRequest(
    company: '6678d9d4-f392-40af-8a6c-5330a76d9f54',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '7f3e4492-f1f7-4e1e-90b1-f647f1ed2813',
    body: new Components\CrmPublishCaptureFormRequest(
        expectedVersion: 405611,
        snapshotChecksum: '<value>',
    ),
);

$response = $sdk->crmCaptureForms->crmPublishCaptureForm(
    request: $request
);

if ($response->crmPublishCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmPublishCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/publish" example="success" -->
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

$request = new Operations\CrmPublishCaptureFormRequest(
    company: '163f07af-87f6-4d89-a24c-332b7a46b59c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '36596447-4183-4bf7-b1af-e11ba67d036b',
    body: new Components\CrmPublishCaptureFormRequest(
        expectedVersion: 405611,
        snapshotChecksum: '<value>',
    ),
);

$response = $sdk->crmCaptureForms->crmPublishCaptureForm(
    request: $request
);

if ($response->crmPublishCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmPublishCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/publish" example="unsupported_api_version" -->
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

$request = new Operations\CrmPublishCaptureFormRequest(
    company: '927e696f-a3b1-4e63-9934-f0a473316d9d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: 'fde45661-ba98-4286-9cdc-3c5d29ca96f2',
    body: new Components\CrmPublishCaptureFormRequest(
        expectedVersion: 405611,
        snapshotChecksum: '<value>',
    ),
);

$response = $sdk->crmCaptureForms->crmPublishCaptureForm(
    request: $request
);

if ($response->crmPublishCaptureFormResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmPublishCaptureFormRequest](../../Models/Operations/CrmPublishCaptureFormRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmPublishCaptureFormResponse](../../Models/Operations/CrmPublishCaptureFormResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmReauthorizeCaptureForm

Set the person on whose behalf a form saves the leads it receives.
- Use it when the previous person leaves the company or loses their permissions. Until then the form cannot save leads.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReauthorizeCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/reauthorize" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmReauthorizeCaptureFormRequest(
    company: 'f0cd0fdb-e8c6-4e74-bdb8-3e670a3f8889',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: 'e55142c9-5e50-4010-ab92-31bcac516930',
    body: new Components\CrmReauthorizeCaptureFormRequest(
        expectedAuthorizationVersion: 726493,
        responsibleId: 'a2439004-10e9-4fe8-aa36-a61d3524c1aa',
    ),
);

$response = $sdk->crmCaptureForms->crmReauthorizeCaptureForm(
    request: $request
);

if ($response->crmReauthorizeCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReauthorizeCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/reauthorize" example="retired_active_profile_header" -->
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

$request = new Operations\CrmReauthorizeCaptureFormRequest(
    company: '1ac191c1-07b6-4fa9-be9f-e78677f45592',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '2c8978c8-0ccd-4773-a5ed-68cb7cc6d287',
    body: new Components\CrmReauthorizeCaptureFormRequest(
        expectedAuthorizationVersion: 726493,
        responsibleId: 'a2439004-10e9-4fe8-aa36-a61d3524c1aa',
    ),
);

$response = $sdk->crmCaptureForms->crmReauthorizeCaptureForm(
    request: $request
);

if ($response->crmReauthorizeCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReauthorizeCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/reauthorize" example="success" -->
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

$request = new Operations\CrmReauthorizeCaptureFormRequest(
    company: 'f904f1a3-6771-46bd-a3ba-650026ee218d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '0e0ec0a4-a71f-4387-ba9f-9adcb907a4e8',
    body: new Components\CrmReauthorizeCaptureFormRequest(
        expectedAuthorizationVersion: 726493,
        responsibleId: 'a2439004-10e9-4fe8-aa36-a61d3524c1aa',
    ),
);

$response = $sdk->crmCaptureForms->crmReauthorizeCaptureForm(
    request: $request
);

if ($response->crmReauthorizeCaptureFormResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReauthorizeCaptureForm" method="post" path="/companies/{company}/crm/capture/forms/{form}/reauthorize" example="unsupported_api_version" -->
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

$request = new Operations\CrmReauthorizeCaptureFormRequest(
    company: 'ab92a951-d77f-475e-b2e5-45280c8ae011',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: 'be3b1127-a6e8-4177-a60a-318f564be7fc',
    body: new Components\CrmReauthorizeCaptureFormRequest(
        expectedAuthorizationVersion: 726493,
        responsibleId: 'a2439004-10e9-4fe8-aa36-a61d3524c1aa',
    ),
);

$response = $sdk->crmCaptureForms->crmReauthorizeCaptureForm(
    request: $request
);

if ($response->crmReauthorizeCaptureFormResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\CrmReauthorizeCaptureFormRequest](../../Models/Operations/CrmReauthorizeCaptureFormRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\CrmReauthorizeCaptureFormResponse](../../Models/Operations/CrmReauthorizeCaptureFormResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmRotateCaptureAccess

Replace the public code of a form with a new one.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The previous code stops working. Paste the new one on your website.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRotateCaptureAccess" method="post" path="/companies/{company}/crm/capture/forms/{form}/rotate" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmRotateCaptureAccessRequest(
    company: '4aa0510d-f980-4105-9f70-da47c2ecf848',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: 'dd352e4b-eda6-4029-aac4-b8f2ce31ac73',
    body: new Components\CrmRotateCaptureAccessRequest(
        expectedVersion: 549837,
    ),
);

$response = $sdk->crmCaptureForms->crmRotateCaptureAccess(
    request: $request
);

if ($response->crmRotateCaptureAccessResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRotateCaptureAccess" method="post" path="/companies/{company}/crm/capture/forms/{form}/rotate" example="retired_active_profile_header" -->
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

$request = new Operations\CrmRotateCaptureAccessRequest(
    company: 'f8b37d0c-f0c3-4705-8dcb-351fdf41d3a6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '25ec5005-4af0-4c48-82a2-9c61a60366f5',
    body: new Components\CrmRotateCaptureAccessRequest(
        expectedVersion: 549837,
    ),
);

$response = $sdk->crmCaptureForms->crmRotateCaptureAccess(
    request: $request
);

if ($response->crmRotateCaptureAccessResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRotateCaptureAccess" method="post" path="/companies/{company}/crm/capture/forms/{form}/rotate" example="success" -->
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

$request = new Operations\CrmRotateCaptureAccessRequest(
    company: '6c8bc51d-6d61-4af3-948b-4aa2f7fcb92c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '740f2ff5-0e58-4502-b9c8-80248750aa2c',
    body: new Components\CrmRotateCaptureAccessRequest(
        expectedVersion: 549837,
    ),
);

$response = $sdk->crmCaptureForms->crmRotateCaptureAccess(
    request: $request
);

if ($response->crmRotateCaptureAccessResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRotateCaptureAccess" method="post" path="/companies/{company}/crm/capture/forms/{form}/rotate" example="unsupported_api_version" -->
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

$request = new Operations\CrmRotateCaptureAccessRequest(
    company: '452b6d98-2178-496a-97b6-b44e79186d1e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '4b911dbf-2b4d-440e-a343-cec1d0a4df1d',
    body: new Components\CrmRotateCaptureAccessRequest(
        expectedVersion: 549837,
    ),
);

$response = $sdk->crmCaptureForms->crmRotateCaptureAccess(
    request: $request
);

if ($response->crmRotateCaptureAccessResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\CrmRotateCaptureAccessRequest](../../Models/Operations/CrmRotateCaptureAccessRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\CrmRotateCaptureAccessResponse](../../Models/Operations/CrmRotateCaptureAccessResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# CrmCaptureSubmissions

## Overview

### Available Operations

* [crmGetServiceFormSubmission](#crmgetserviceformsubmission) - Retrieve a form submission
* [crmListCaptureSubmissions](#crmlistcapturesubmissions) - List form submissions
* [crmReplayCaptureSubmission](#crmreplaycapturesubmission) - Retry a form submission
* [crmSubmitAuthenticatedCapture](#crmsubmitauthenticatedcapture) - Send a submission to a form

## crmGetServiceFormSubmission

Return the state of a submission. The data written by the visitor is not included.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetServiceFormSubmission" method="get" path="/companies/{company}/crm/capture/submissions/{submission}" example="success" -->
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



$response = $sdk->crmCaptureSubmissions->crmGetServiceFormSubmission(
    company: '82d0e912-cb4f-4749-a1e2-9653663160ce',
    submission: '6d083aa4-61c2-44b9-86c6-931e4297f935',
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
| `submission`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the capture submission.                                                                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetServiceFormSubmissionResponse](../../Models/Operations/CrmGetServiceFormSubmissionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListCaptureSubmissions

Return the submissions received by your forms, with their state. The data written by the visitor is not included.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListCaptureSubmissions" method="get" path="/companies/{company}/crm/capture/submissions" example="success" -->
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

$request = new Operations\CrmListCaptureSubmissionsRequest(
    company: '9314c4ca-49a3-4cff-9058-27bee79c3b1a',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmCaptureSubmissions->crmListCaptureSubmissions(
    request: $request
);

if ($response->crmListCaptureSubmissionsResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\CrmListCaptureSubmissionsRequest](../../Models/Operations/CrmListCaptureSubmissionsRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\CrmListCaptureSubmissionsResponse](../../Models/Operations/CrmListCaptureSubmissionsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmReplayCaptureSubmission

Process again a submission that could not be saved.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Send `confirmed: true`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReplayCaptureSubmission" method="post" path="/companies/{company}/crm/capture/submissions/{submission}/replay" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmReplayCaptureSubmissionRequest(
    company: 'b12c7ad3-07cf-48ec-b91d-418186b8152e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    submission: 'c48174c9-9854-404d-9910-cfb6fda5fdc7',
    body: new Components\CrmReplayCaptureSubmissionRequest(
        expectedVersion: 351893,
    ),
);

$response = $sdk->crmCaptureSubmissions->crmReplayCaptureSubmission(
    request: $request
);

if ($response->crmReplayCaptureSubmissionResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReplayCaptureSubmission" method="post" path="/companies/{company}/crm/capture/submissions/{submission}/replay" example="retired_active_profile_header" -->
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

$request = new Operations\CrmReplayCaptureSubmissionRequest(
    company: '9cc018c3-60e0-4b3d-8781-208f9edcbdf1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    submission: 'd85052d1-924c-4f01-9b89-34bd7d7d68c1',
    body: new Components\CrmReplayCaptureSubmissionRequest(
        expectedVersion: 351893,
    ),
);

$response = $sdk->crmCaptureSubmissions->crmReplayCaptureSubmission(
    request: $request
);

if ($response->crmReplayCaptureSubmissionResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReplayCaptureSubmission" method="post" path="/companies/{company}/crm/capture/submissions/{submission}/replay" example="success" -->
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

$request = new Operations\CrmReplayCaptureSubmissionRequest(
    company: 'c9650522-d563-4d5c-9e85-84245a0746f7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    submission: 'f03edd93-f58b-445a-8c4f-80ce05028a17',
    body: new Components\CrmReplayCaptureSubmissionRequest(
        expectedVersion: 351893,
    ),
);

$response = $sdk->crmCaptureSubmissions->crmReplayCaptureSubmission(
    request: $request
);

if ($response->crmReplayCaptureSubmissionResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReplayCaptureSubmission" method="post" path="/companies/{company}/crm/capture/submissions/{submission}/replay" example="unsupported_api_version" -->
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

$request = new Operations\CrmReplayCaptureSubmissionRequest(
    company: '04d5d547-ab38-453c-84e6-fc85a561b862',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    submission: 'd9d74936-cbec-4a3b-808b-c312a2a3e1db',
    body: new Components\CrmReplayCaptureSubmissionRequest(
        expectedVersion: 351893,
    ),
);

$response = $sdk->crmCaptureSubmissions->crmReplayCaptureSubmission(
    request: $request
);

if ($response->crmReplayCaptureSubmissionResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\CrmReplayCaptureSubmissionRequest](../../Models/Operations/CrmReplayCaptureSubmissionRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\CrmReplayCaptureSubmissionResponse](../../Models/Operations/CrmReplayCaptureSubmissionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmSubmitAuthenticatedCapture

Send the data of a form from your server instead of from the website.
- `202` means it was received. The contact is created shortly after.
- Reuse the same `idempotency_key` when you retry, so the lead is not duplicated.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSubmitAuthenticatedCapture" method="post" path="/companies/{company}/crm/capture/forms/{form}/submissions" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSubmitAuthenticatedCaptureRequest(
    company: '5c3e9d8a-30dd-4b13-a343-bc5a4b32203b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '04a06ef8-438a-463d-acd2-030a975ea2ab',
    body: new Components\CrmSubmitAuthenticatedCaptureRequest(
        idempotencyKey: '<value>',
        payload: new Components\Payload(),
    ),
);

$response = $sdk->crmCaptureSubmissions->crmSubmitAuthenticatedCapture(
    request: $request
);

if ($response->crmSubmitAuthenticatedCaptureResponse !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSubmitAuthenticatedCapture" method="post" path="/companies/{company}/crm/capture/forms/{form}/submissions" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSubmitAuthenticatedCaptureRequest(
    company: '0b0e8e76-f006-41db-b827-57d8e036650c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '5fd653e9-92f3-454b-a006-a4709d8ffc60',
    body: new Components\CrmSubmitAuthenticatedCaptureRequest(
        idempotencyKey: '<value>',
        payload: new Components\Payload(),
    ),
);

$response = $sdk->crmCaptureSubmissions->crmSubmitAuthenticatedCapture(
    request: $request
);

if ($response->crmSubmitAuthenticatedCaptureResponse !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSubmitAuthenticatedCapture" method="post" path="/companies/{company}/crm/capture/forms/{form}/submissions" example="success" -->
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

$request = new Operations\CrmSubmitAuthenticatedCaptureRequest(
    company: '5660427c-5169-42e9-b1e0-622a0f42fc0f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '44011a2d-3b7a-4f8f-8aa3-44ac8ff0f5fc',
    body: new Components\CrmSubmitAuthenticatedCaptureRequest(
        idempotencyKey: '<value>',
        payload: new Components\Payload(),
    ),
);

$response = $sdk->crmCaptureSubmissions->crmSubmitAuthenticatedCapture(
    request: $request
);

if ($response->crmSubmitAuthenticatedCaptureResponse !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSubmitAuthenticatedCapture" method="post" path="/companies/{company}/crm/capture/forms/{form}/submissions" example="unsupported_api_version" -->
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

$request = new Operations\CrmSubmitAuthenticatedCaptureRequest(
    company: '1fc2e9d3-2fcb-4e11-a7f6-ff9e8d126c56',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    form: '6d5007f6-af2e-4eda-b84d-c35e6fa5002d',
    body: new Components\CrmSubmitAuthenticatedCaptureRequest(
        idempotencyKey: '<value>',
        payload: new Components\Payload(),
    ),
);

$response = $sdk->crmCaptureSubmissions->crmSubmitAuthenticatedCapture(
    request: $request
);

if ($response->crmSubmitAuthenticatedCaptureResponse !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\CrmSubmitAuthenticatedCaptureRequest](../../Models/Operations/CrmSubmitAuthenticatedCaptureRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\CrmSubmitAuthenticatedCaptureResponse](../../Models/Operations/CrmSubmitAuthenticatedCaptureResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
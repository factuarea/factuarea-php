# CrmSpreadsheetImports

## Overview

### Available Operations

* [publicApiV1CrmSpreadsheetImportsApply](#publicapiv1crmspreadsheetimportsapply) - Apply an import
* [publicApiV1CrmSpreadsheetImportsShow](#publicapiv1crmspreadsheetimportsshow) - Retrieve an import
* [publicApiV1CrmSpreadsheetImportsApplyOriginal](#publicapiv1crmspreadsheetimportsapplyoriginal) - Check the result of applying an import
* [publicApiV1CrmSpreadsheetImportsRecoveryPreview](#publicapiv1crmspreadsheetimportsrecoverypreview) - Preview the recovery of an import
* [publicApiV1CrmSpreadsheetImportsPreview](#publicapiv1crmspreadsheetimportspreview) - Preview an import

## publicApiV1CrmSpreadsheetImportsApply

Start a previewed import, retry its failed rows or undo it, depending on `mode`.
- `202` means it has started. Read the import until it ends, because some rows may fail.
- The key also needs the read and write scopes of every record type in the file. For contacts: `crm_contact_leads:read`, `crm_contact_leads:write` and `crm_contact_people:read`.
- Use the key that made the preview. With another one, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.apply" method="post" path="/companies/{company}/crm/imports/{run}/apply" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequest(
    company: '53652737-37d2-4529-b110-05015e255cf5',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    run: '230ac26b-5b24-4bd0-a7da-01c61a85330d',
    body: new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequestBody(
        expectedVersion: 260832,
        previewHash: '<value>',
        effectUuid: 'e87cfd99-c15b-4a68-b451-c79c1c2a5ed8',
        mode: Operations\PublicApiV1CrmSpreadsheetImportsApplyMode::Compensate,
    ),
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsApply(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.apply" method="post" path="/companies/{company}/crm/imports/{run}/apply" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequest(
    company: 'cef5a6be-e3fd-4732-9ebd-80049dad03d2',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    run: '50316921-7a69-4936-82ae-a20f3b78c3db',
    body: new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequestBody(
        expectedVersion: 260832,
        previewHash: '<value>',
        effectUuid: 'e87cfd99-c15b-4a68-b451-c79c1c2a5ed8',
        mode: Operations\PublicApiV1CrmSpreadsheetImportsApplyMode::Compensate,
    ),
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsApply(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.apply" method="post" path="/companies/{company}/crm/imports/{run}/apply" example="success" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequest(
    company: '1e6aaf93-ced6-4318-826e-3931857ad3cd',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    run: 'f1a405f5-03c1-4309-8442-b7f89d333e95',
    body: new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequestBody(
        expectedVersion: 260832,
        previewHash: '<value>',
        effectUuid: 'e87cfd99-c15b-4a68-b451-c79c1c2a5ed8',
        mode: Operations\PublicApiV1CrmSpreadsheetImportsApplyMode::Compensate,
    ),
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsApply(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.apply" method="post" path="/companies/{company}/crm/imports/{run}/apply" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequest(
    company: '5c2db38b-d2e4-417d-b812-69bbe0983db9',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    run: '58cf7e5c-e89e-4563-acf2-e784b427e440',
    body: new Operations\PublicApiV1CrmSpreadsheetImportsApplyRequestBody(
        expectedVersion: 260832,
        previewHash: '<value>',
        effectUuid: 'e87cfd99-c15b-4a68-b451-c79c1c2a5ed8',
        mode: Operations\PublicApiV1CrmSpreadsheetImportsApplyMode::Compensate,
    ),
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsApply(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\PublicApiV1CrmSpreadsheetImportsApplyRequest](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsApplyRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\PublicApiV1CrmSpreadsheetImportsApplyResponse](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsApplyResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmSpreadsheetImportsShow

Return the state of an import, its totals and the rows that failed, page by page.
- With `report_format=csv` and `expected_version` you download the report instead.
- The key also needs the read and write scopes of every record type in the file. For contacts: `crm_contact_leads:read`, `crm_contact_leads:write` and `crm_contact_people:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.show" method="get" path="/companies/{company}/crm/imports/{run}" example="success" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsShowRequest(
    company: '63f5fe77-14bf-4526-9258-30d8245a4064',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    run: '891bf483-d48f-46fe-8f3f-47b339c5e532',
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsShow(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1CrmSpreadsheetImportsShowRequest](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsShowRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1CrmSpreadsheetImportsShowResponse](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmSpreadsheetImportsApplyOriginal

Find out what happened with a request to apply an import whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.apply-original" method="get" path="/companies/{company}/crm/imports/{run}/apply/original" example="success" -->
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

$request = new Operations\PublicApiV1CrmSpreadsheetImportsApplyOriginalRequest(
    company: '78fe04e5-0e79-4773-adaf-65fe316cdb91',
    run: '534611a1-8e46-4cc4-bd9b-670de553f261',
    originalBodySha256: '<value>',
    idempotencyKey: '<value>',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsApplyOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                          | Type                                                                                                                                               | Required                                                                                                                                           | Description                                                                                                                                        |
| -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                         | [Operations\PublicApiV1CrmSpreadsheetImportsApplyOriginalRequest](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsApplyOriginalRequest.md) | :heavy_check_mark:                                                                                                                                 | The request object to use for the request.                                                                                                         |

### Response

**[?Operations\PublicApiV1CrmSpreadsheetImportsApplyOriginalResponse](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsApplyOriginalResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1CrmSpreadsheetImportsRecoveryPreview

Return what would happen if you retried the failed rows of an import or undid it.
- It only calculates: apply the import with that `mode` to do it.
- The key also needs the read and write scopes of every record type in the file. For contacts: `crm_contact_leads:read`, `crm_contact_leads:write` and `crm_contact_people:read`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.recovery-preview" method="post" path="/companies/{company}/crm/imports/{run}/recovery-preview" example="factuarea_version_invalid_format" -->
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

$body = new Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody(
    expectedVersion: 831476,
    mode: Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewMode::Compensate,
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsRecoveryPreview(
    company: '244de2ea-5b79-4633-9653-c1890b8b9915',
    run: 'a958b29e-5727-4786-a501-f73bbd1ce78c',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.recovery-preview" method="post" path="/companies/{company}/crm/imports/{run}/recovery-preview" example="retired_active_profile_header" -->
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

$body = new Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody(
    expectedVersion: 831476,
    mode: Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewMode::Compensate,
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsRecoveryPreview(
    company: 'ee99c8ff-4242-4685-b8df-d374f48646a6',
    run: 'a18d2c30-91dc-45de-98a0-70e88fa3ab3d',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.recovery-preview" method="post" path="/companies/{company}/crm/imports/{run}/recovery-preview" example="success" -->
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

$body = new Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody(
    expectedVersion: 831476,
    mode: Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewMode::Compensate,
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsRecoveryPreview(
    company: '5ecad4ad-ad91-48b0-b995-8a85cc7bcacf',
    run: '7601e7f8-f228-4a07-96d4-afaa5921ece2',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.recovery-preview" method="post" path="/companies/{company}/crm/imports/{run}/recovery-preview" example="unsupported_api_version" -->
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

$body = new Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody(
    expectedVersion: 831476,
    mode: Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewMode::Compensate,
);

$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsRecoveryPreview(
    company: '12a766dd-b810-4c05-a451-ffacd942978a',
    run: '5694e2e1-9761-436f-84cf-54f7056e9f1f',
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
| `run`                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the spreadsheet import.                                                                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsRecoveryPreviewRequestBody.md)                                                                                                                                                                                                               | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1CrmSpreadsheetImportsRecoveryPreviewResponse](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsRecoveryPreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CrmSpreadsheetImportsPreview

Check a spreadsheet and return what would be created, updated or rejected. Nothing is saved.
- First upload the file to the document library. Then send here the `source_blob_id` of its version.
- The key also needs the read and write scopes of every record type in the file. For contacts: `crm_contact_leads:read`, `crm_contact_leads:write` and `crm_contact_people:read`.
- Apply the import with the same key. With another one, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.preview" method="post" path="/companies/{company}/crm/imports/preview" example="factuarea_version_invalid_format" -->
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



$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsPreview(
    company: '7c9dfdd1-b193-4e42-b3b2-2fe78bba30fa',
    body: new Operations\RequestBody2(
        sourceBlobId: '180f3454-35eb-464a-aabf-324da89a1028',
        effectUuid: '620080bc-d874-4514-bb96-1a5c8c630877',
        mappingJson: '<value>',
        objectTypesJson: '<value>',
    ),
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.preview" method="post" path="/companies/{company}/crm/imports/preview" example="retired_active_profile_header" -->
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



$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsPreview(
    company: 'c6266932-77f3-4043-843e-eacd6a032bd0',
    body: new Operations\RequestBody2(
        sourceBlobId: '180f3454-35eb-464a-aabf-324da89a1028',
        effectUuid: '620080bc-d874-4514-bb96-1a5c8c630877',
        mappingJson: '<value>',
        objectTypesJson: '<value>',
    ),
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.preview" method="post" path="/companies/{company}/crm/imports/preview" example="success" -->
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



$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsPreview(
    company: '734d2921-8eb2-474e-8c3e-2af9455f3624',
    body: new Operations\RequestBody2(
        sourceBlobId: '180f3454-35eb-464a-aabf-324da89a1028',
        effectUuid: '620080bc-d874-4514-bb96-1a5c8c630877',
        mappingJson: '<value>',
        objectTypesJson: '<value>',
    ),
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.crm-spreadsheet-imports.preview" method="post" path="/companies/{company}/crm/imports/preview" example="unsupported_api_version" -->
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



$response = $sdk->crmSpreadsheetImports->publicApiV1CrmSpreadsheetImportsPreview(
    company: '84ee2aac-c44a-4b62-86b2-818e4f73bab8',
    body: new Operations\RequestBody1(
        sourceBlobId: 'e3be8fc4-a115-427f-a6e2-f0f004a883cd',
        entityType: Operations\PublicApiV1CrmSpreadsheetImportsPreviewEntityTypeRequest1::Person,
        mapping: [
            'key' => '<value>',
            'key1' => '<value>',
            'key2' => '<value>',
        ],
        effectUuid: 'd3b0efff-efb9-4990-a64f-5874d2632881',
    ),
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Operations\RequestBody1\|Operations\RequestBody2](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsPreviewRequestBody.md)                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Preview of a spreadsheet import: the file, the mapping (`entity_type` and `mapping`, or `mapping_json` and `object_types_json`) and `effect_uuid`, which you keep to apply it.                                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1CrmSpreadsheetImportsPreviewResponse](../../Models/Operations/PublicApiV1CrmSpreadsheetImportsPreviewResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
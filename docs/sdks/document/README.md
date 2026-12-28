# SelfBillingAgreements.Document

## Overview

### Available Operations

* [publicApiV1SelfBillingAgreementsDocumentDownload](#publicapiv1selfbillingagreementsdocumentdownload) - Download the signed copy of a self-billing agreement
* [publicApiV1SelfBillingAgreementsDocumentUpload](#publicapiv1selfbillingagreementsdocumentupload) - Upload the signed copy of a self-billing agreement

## publicApiV1SelfBillingAgreementsDocumentDownload

Download the signed copy of the agreement as a binary file, with its original file name and its type (PDF, JPEG or PNG).
- An agreement with no signed copy answers 404 `resource_not_found`, and so does an agreement of another company.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.document.download" method="get" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/document" -->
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



$response = $sdk->selfBillingAgreements->document->publicApiV1SelfBillingAgreementsDocumentDownload(
    company: 'f70f2130-5c47-425b-b61b-82c7fa5cc1a8',
    selfBillingAgreement: '16aeee43-fa67-4da7-9bcd-b8b70cd73c67',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationPdfBytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `selfBillingAgreement`                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billing agreement.                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsDocumentDownloadResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsDocumentDownloadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBillingAgreementsDocumentUpload

Upload the signed copy of the agreement as a multipart `POST` with the file in `file`: a PDF, JPEG or PNG of up to 10 MB. It replaces the previous copy, which can no longer be downloaded, and returns the agreement with its `signed_copy`.
- The file is stored encrypted and counts against the storage quota of your company (402 `storage_quota_exceeded`).
- A text file or a file over 10 MB returns 422 `invalid_param_value` on `file` and keeps the previous copy.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.document.upload" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/document" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsDocumentUploadRequest(
    company: 'f0729519-a08c-4ff8-86bd-09529ffecdd0',
    selfBillingAgreement: '84283677-f995-405d-8f0b-992b80f76bf5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadSelfBillingAgreementDocumentRequest(
        file: new Components\UploadSelfBillingAgreementDocumentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->selfBillingAgreements->document->publicApiV1SelfBillingAgreementsDocumentUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.document.upload" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/document" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsDocumentUploadRequest(
    company: '60b2a78c-5cf8-446a-a4dc-ada87b6668a2',
    selfBillingAgreement: '548e5783-af3d-471a-acdb-ca9cf2811015',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadSelfBillingAgreementDocumentRequest(
        file: new Components\UploadSelfBillingAgreementDocumentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->selfBillingAgreements->document->publicApiV1SelfBillingAgreementsDocumentUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.document.upload" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/document" example="success" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsDocumentUploadRequest(
    company: '20f78845-5586-4f17-985d-2a8c7748f6f5',
    selfBillingAgreement: '42c60d9e-ba27-4409-827d-2d8acc52a909',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadSelfBillingAgreementDocumentRequest(
        file: new Components\UploadSelfBillingAgreementDocumentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->selfBillingAgreements->document->publicApiV1SelfBillingAgreementsDocumentUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.document.upload" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/document" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsDocumentUploadRequest(
    company: 'e21d1fa6-03d9-4197-a279-967e0ffc14d2',
    selfBillingAgreement: '95c32940-24bc-4529-9a60-fb0beb81fbbb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadSelfBillingAgreementDocumentRequest(
        file: new Components\UploadSelfBillingAgreementDocumentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->selfBillingAgreements->document->publicApiV1SelfBillingAgreementsDocumentUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                            | Type                                                                                                                                                 | Required                                                                                                                                             | Description                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                           | [Operations\PublicApiV1SelfBillingAgreementsDocumentUploadRequest](../../Models/Operations/PublicApiV1SelfBillingAgreementsDocumentUploadRequest.md) | :heavy_check_mark:                                                                                                                                   | The request object to use for the request.                                                                                                           |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsDocumentUploadResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsDocumentUploadResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 402, 403, 404, 409, 422, 429 | application/json                       |
| Errors\Error                           | 500                                    | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |
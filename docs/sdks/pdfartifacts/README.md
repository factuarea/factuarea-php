# PdfArtifacts

## Overview

### Available Operations

* [publicApiV1PdfArtifactsDownload](#publicapiv1pdfartifactsdownload) - Download the exact retained PDF
* [publicApiV1PdfArtifactsShow](#publicapiv1pdfartifactsshow) - Read PDF artifact metadata
* [publicApiV1PdfArtifactsPrepare](#publicapiv1pdfartifactsprepare) - Prepare an exact presentation PDF
* [publicApiV1PdfArtifactsRender](#publicapiv1pdfartifactsrender) - Render a prepared PDF artifact

## publicApiV1PdfArtifactsDownload

Download the retained bytes of a ready artifact as `application/pdf` (`Content-Disposition: attachment`). The `ETag` is the SHA-256 of the file; send it in `If-None-Match` to receive `304 Not Modified`. Authorization and integrity are verified before any 304. Requires `pdfs:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.download" method="get" path="/companies/{company}/pdf-artifacts/{artifact}/download" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsDownload(
    company: '25fe902a-fa24-4cb9-8ea6-4f99fb82083f',
    artifact: 'b86c4b42-f20c-4d06-bec3-95834fea1846',
    ifNoneMatch: '"5d41402abc4b2a76b9719d911017c592"',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `artifact`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF artifact.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `ifNoneMatch`                                                                                                                                                                                                                                                                                                                                                                | *?string*                                                                                                                                                                                                                                                                                                                                                                    | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Conditional request: send the `ETag` you stored from a previous response of this operation (quoted, as received) to get `304 Not Modified` without a body when the content has not changed. Omit it to always receive the full response.                                                                                                                                     | "5d41402abc4b2a76b9719d911017c592"                                                                                                                                                                                                                                                                                                                                           |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfArtifactsDownloadResponse](../../Models/Operations/PublicApiV1PdfArtifactsDownloadResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 410, 422, 429 | application/json                  |
| Errors\Error                      | 500, 503                          | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfArtifactsShow

Read the state of an artifact (`prepared`, `queued`, `processing`, `ready`, `failed`, `unavailable` or `corrupt`), its hash, size and `download_url` once it is ready. It never prepares or renders anything. Requires `pdfs:read`.

### Example Usage: corrupt

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="corrupt" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: '1e097733-781b-4ffd-8adf-5c179e67d611',
    artifact: 'a63afcce-8b23-4d39-a689-26710c970baf',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: failed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="failed" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: '6c29950d-c9c8-41a1-833b-d0fe8be50eb7',
    artifact: 'b097d408-5e76-4798-b0a7-5f5dc9b50610',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: privacy_erased

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="privacy_erased" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: 'c55fd4bd-bf76-4fbd-b7eb-5195fd8b5f66',
    artifact: 'd2bbaa7f-ce7e-4c59-99b9-2a4818ecb961',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: processing

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="processing" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: '7879989b-6076-41de-92cb-e9fc28a2e96a',
    artifact: '5e93d191-ea38-4680-9d50-ccb2542c02e3',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ready

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="ready" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: 'de0dc3ae-03fe-4fbb-b549-0a9542138ed7',
    artifact: '32c05f9b-f760-4fab-8deb-a00f59ba26ee',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.show" method="get" path="/companies/{company}/pdf-artifacts/{artifact}" example="unavailable" -->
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



$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsShow(
    company: '183d5f8e-94f8-4004-a77c-7c74b59571bc',
    artifact: 'bbb84ecb-6cb7-446d-b171-099880ad8731',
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
| `artifact`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF artifact.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfArtifactsShowResponse](../../Models/Operations/PublicApiV1PdfArtifactsShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PdfArtifactsPrepare

Reserve the artifact of one retained presentation of a document without rendering it. Send `document_type`, `document_id`, `presentation_id`, `purpose`, `format` and `variant` (`official` or `alternative`); every field is required and unknown fields are rejected. Repeating the same selection returns the same artifact. Render it afterwards with the render operation. Requires `pdfs:read` and `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="api_key_expired" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: 'c97943ad-f132-4c27-895e-582faa63f71e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="api_key_revoked" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: 'ce076c27-431d-46b4-8f5e-27082cad505f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="factuarea_version_invalid_format" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: 'a6b14dc9-7bfb-44a2-af2c-6d588d6d3360',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="invalid_api_key" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '483b765c-c98b-4efe-a6ae-72ae45f02e83',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="ip_not_allowed" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '5e129222-c260-452a-b0ab-14c403b57e42',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="missing_api_key" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '813333c4-e5ad-462a-b2b9-10c88494f37b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: prepared

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="prepared" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: 'ba7861bb-bb66-4688-bd77-43c0f7f19129',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ready

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="ready" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '94bd1043-c6a2-46e3-a73d-38eb68f383ee',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="retired_active_profile_header" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '71082db2-8d44-49a1-b101-74cdad5a2ce7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.prepare" method="post" path="/companies/{company}/pdf-artifacts" example="unsupported_api_version" -->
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

$body = new Components\PreparePdfArtifactRequest(
    documentType: Components\PreparePdfArtifactRequestDocumentType::Proforma,
    documentId: '1082db28-d449-4a11-a017-4cdad5a2ce7d',
    presentationId: '6b14dc97-bfb4-4a2f-82c6-d588d6d33608',
    purpose: Components\PreparePdfArtifactRequestPurpose::Corrective,
    format: Components\PreparePdfArtifactRequestFormat::A4,
    variant: Components\PreparePdfArtifactRequestVariant::Alternative,
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare(
    company: '3b39bfc2-3f64-4422-972a-bdf86f86777e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\PreparePdfArtifactRequest](../../Models/Components/PreparePdfArtifactRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Internal reversible preparation/rendering uses the existing idempotency policy; the same key and raw body replay, another body with that key is rejected with `422 idempotency_key_reused` before admission.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1PdfArtifactsPrepareResponse](../../Models/Operations/PublicApiV1PdfArtifactsPrepareResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 403, 404, 409, 410, 422, 429 | application/json                       |
| Errors\Error                           | 500, 503                               | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |

## publicApiV1PdfArtifactsRender

Render a prepared artifact. `mode` is required: `sync` waits for the result and `async` queues it. The artifact is returned in state `ready` (200) or still pending (202); poll the show operation while it is `queued` or `processing`. Rendering an artifact that is already ready changes nothing. It counts against the PDF generation budget. Requires `pdfs:read` and `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: 'c4e0353e-ccb7-4544-bcee-36c360cdc909',
    artifact: 'c1d7d589-b534-4c67-b443-f631a62cf550',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '041fd19e-ac7a-41d0-89ea-cf9f77fa9726',
    artifact: '20bd96a5-ae67-4709-8c84-65d70d601919',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '6d1f448a-3339-4d3b-9a14-2f996ae7c9fd',
    artifact: 'a8e19118-6236-48b4-81b8-2110c81ea356',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '45768083-e5eb-49db-96d9-a5e1accbb748',
    artifact: 'a3975182-f9ed-43f5-9ab5-1180a1dba887',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '640fc1ce-1ae4-41f4-8e62-441f82d9fdfa',
    artifact: 'd317122e-a1d5-455f-a9f8-74f878321c95',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '76dad5f2-6755-4fc5-80c1-f3322662f108',
    artifact: '363c51a2-5332-4e74-9c62-c92cc9209778',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: processing

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="processing" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: 'a808164b-e4a1-4e26-87ea-3cc04f0aa2e8',
    artifact: '798c116b-467b-4d26-9a0a-6612b0a4ccae',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: queued

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="queued" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: 'a2d3e68c-5315-4f64-988f-76beef01316f',
    artifact: '022625d4-70e9-4fd5-9982-ec46fddf1ade',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ready

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="ready" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '81fc0371-cabb-45c7-a99e-f18a40bf1071',
    artifact: 'a02f476f-cfaa-40da-937b-e049f633dcf2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: 'a1a2031c-9f66-46d7-8d3a-ef02df1285bc',
    artifact: 'f44378e8-72c5-4e06-b780-5a3a588013aa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_artifacts.render" method="post" path="/companies/{company}/pdf-artifacts/{artifact}/render" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfArtifactsRenderRequest(
    company: '143b9885-0281-4fc0-a371-cabb5c799ef1',
    artifact: 'a40bf107-1aa0-42f4-976f-cfaa0da37be0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RenderPdfArtifactRequest(
        mode: Components\RenderPdfArtifactRequestMode::Async,
    ),
);

$response = $sdk->pdfArtifacts->publicApiV1PdfArtifactsRender(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1PdfArtifactsRenderRequest](../../Models/Operations/PublicApiV1PdfArtifactsRenderRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1PdfArtifactsRenderResponse](../../Models/Operations/PublicApiV1PdfArtifactsRenderResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 410, 422, 429 | application/json                  |
| Errors\Error                      | 500, 503                          | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
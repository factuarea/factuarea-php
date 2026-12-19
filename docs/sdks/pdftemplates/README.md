# PdfTemplates

## Overview

### Available Operations

* [publicApiV1PdfTemplatesArchive](#publicapiv1pdftemplatesarchive) - Archive a PDF template
* [publicApiV1PdfTemplatesCreate](#publicapiv1pdftemplatescreate) - Create a PDF template
* [publicApiV1PdfTemplatesList](#publicapiv1pdftemplateslist) - List PDF templates
* [publicApiV1PdfTemplatesDuplicate](#publicapiv1pdftemplatesduplicate) - Duplicate a PDF template
* [publicApiV1PdfTemplatesFind](#publicapiv1pdftemplatesfind) - Retrieve a PDF template
* [publicApiV1PdfTemplatesUpdate](#publicapiv1pdftemplatesupdate) - Update PDF template metadata
* [publicApiV1PdfTemplatesContactDefaultGet](#publicapiv1pdftemplatescontactdefaultget) - Retrieve a contact PDF template preference
* [publicApiV1PdfTemplatesContactDefaultSet](#publicapiv1pdftemplatescontactdefaultset) - Set a contact PDF template preference
* [publicApiV1PdfTemplatesDefaultsGet](#publicapiv1pdftemplatesdefaultsget) - Retrieve the PDF template defaults
* [publicApiV1PdfTemplatesDefaultsSet](#publicapiv1pdftemplatesdefaultsset) - Update the PDF template defaults
* [publicApiV1PdfTemplatesImpact](#publicapiv1pdftemplatesimpact) - Inspect the impact of a PDF template change
* [publicApiV1PdfTemplatesAssetGet](#publicapiv1pdftemplatesassetget) - Retrieve a PDF template image
* [publicApiV1PdfTemplatesRevision](#publicapiv1pdftemplatesrevision) - Retrieve a PDF template revision
* [publicApiV1PdfTemplatesPublishRevision](#publicapiv1pdftemplatespublishrevision) - Publish a PDF template revision
* [publicApiV1PdfTemplatesRestore](#publicapiv1pdftemplatesrestore) - Restore a PDF template
* [publicApiV1PdfTemplatesAssetUpload](#publicapiv1pdftemplatesassetupload) - Upload a PDF template image

## publicApiV1PdfTemplatesArchive

Archive a template and resolve every association that depends on it in one atomic step. First read the impact of the template with `action=archive`, then send its `expected_impact_fingerprint`, the `expected_version` of the template and one decision per listed association in `replacements` (`replace`, `clear` or `pause`). A changed impact returns 409 `pdf_library_impact_conflict` and nothing is modified. Archived templates keep their revisions and the documents that already used them. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: 'b24ba33e-341b-4a7e-ada5-8e77396ea159',
    template: '26ae9a2a-1c82-4c13-836c-082f0ccada2e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: '8875fe89-7560-4450-b91f-d2b714b0d80b',
    template: 'a6b410d0-cb82-4286-ac54-e0da20db0744',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: archived

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="archived" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: 'f150193b-f858-461b-b6a5-dd3d9d5a56ed',
    template: 'bc3f0559-0047-4ee4-a9f8-d2edd881c9d0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: '7cab72dd-a1c6-4622-a939-aba7e5d69119',
    template: '06a11900-4c7a-4fd2-b9fa-97e898d254b1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: 'bf3ae425-7785-48a1-9e07-51471f390d0c',
    template: '039c86c7-838c-4d51-89a4-bb58c3066e71',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: '31d57c3e-4111-486a-869b-a9eb2f9c95f2',
    template: '98514332-47cd-4f08-88ee-221c01e6ff02',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: 'd2672f52-686e-4f2f-82a9-9ad0d5fc3d87',
    template: 'bcbe9bb4-119b-463b-8c0b-948a3d6f70b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: '6558af7b-e3a2-400f-9cd8-56b091f938d1',
    template: '78f1d758-13d1-4844-ae94-8eeec1358b71',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.archive" method="post" path="/companies/{company}/pdf-templates/{template}/archive" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesArchiveRequest(
    company: '23aa5013-5b09-40f7-a326-92904df9554c',
    template: '4d2e209c-93d7-4b5f-84c3-fdab25bd0900',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesArchiveRequestBody(
        expectedVersion: 432019,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesArchive(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\PublicApiV1PdfTemplatesArchiveRequest](../../Models/Operations/PublicApiV1PdfTemplatesArchiveRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\PublicApiV1PdfTemplatesArchiveResponse](../../Models/Operations/PublicApiV1PdfTemplatesArchiveResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfTemplatesCreate

Create a template with its first revision; only `name` is required (optional `id` and `revision_id`, UUID v7). Returns 201.
- `document_kind`: `commercial` (default), `transport-document` (DeCA), `logistic-sheet` or `self-billing`; it never changes. Those accept only `branding`, `typography` and `colors` (`self-billing` also two `sections` texts) and `self-billing` needs the `self_billing` module.
- A logo or brand image needs an effective brand; HTML, CSS, scripts, URLs and legal or bank data are rejected.
- Company administrators only, with `pdf_templates:write`; supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="api_key_expired" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: '064bedc5-9941-4c62-876e-4d5776455873',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="api_key_revoked" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: '6bb7dbc8-10f8-4931-b9a4-7677580ec102',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: created

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="created" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: 'a6e85939-4844-4f98-aa46-a6293bc590ab',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: created_logistic_sheet

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="created_logistic_sheet" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: 'ac5abbf2-db99-452e-a803-593725128063',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="factuarea_version_invalid_format" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: '02fd5882-d319-41fc-b173-44276e344e92',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="invalid_api_key" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: 'a6a38d2a-9858-4f9e-9c27-8f32cefbbdf5',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="ip_not_allowed" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: 'c5e384ec-464c-44d9-b448-2ca526849ab8',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="missing_api_key" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: 'f9352332-1c26-469a-9bfb-9b8f36303b7d',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="retired_active_profile_header" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: '09cf2e87-bf0e-4b0e-a5b0-b6b75a60b415',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.create" method="post" path="/companies/{company}/pdf-templates" example="unsupported_api_version" -->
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

$body = new Operations\PublicApiV1PdfTemplatesCreateRequestBody(
    name: '<value>',
    documentKind: Operations\PublicApiV1PdfTemplatesCreateDocumentKind::Commercial,
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesCreate(
    company: '4eb5c424-edd1-4177-99bf-fd89f3a0d8e5',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Operations\PublicApiV1PdfTemplatesCreateRequestBody](../../Models/Operations/PublicApiV1PdfTemplatesCreateRequestBody.md)                                                                                                                                                                                                                                                                                                                                                                                                  | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Internal reversible write: idempotency follows the current policy; a supplied key is replayed before CAS. Unknown fields are rejected. Until the company is prepared for revisioned templates (tenant initialization pending or revisioned rendering off) every library write returns 422 `pdf_presentation_not_ready` before any precondition or effect; reads stay available and no `Retry-After` applies.                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1PdfTemplatesCreateResponse](../../Models/Operations/PublicApiV1PdfTemplatesCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfTemplatesList

List the PDF templates of your company, paginated by `page` and `per_page` (up to 100) and ordered by name, then id.
- Filters: `q` (name), `state` (`active` by default, `archived` or `all`), `document_kind` (`commercial`, `transport-document`, `logistic-sheet` or `self-billing`), `document_type`, `purpose` and `format`.
- A filter or page value out of range returns 422 instead of being trimmed silently.
- Requires `pdf_templates:read`; employees are not allowed.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.list" method="get" path="/companies/{company}/pdf-templates" example="list" -->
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

$request = new Operations\PublicApiV1PdfTemplatesListRequest(
    company: '856e4652-96ab-4930-9f61-781cfc565feb',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesList(
    request: $request
);

if ($response->tenantPdfTemplateList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\PublicApiV1PdfTemplatesListRequest](../../Models/Operations/PublicApiV1PdfTemplatesListRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\PublicApiV1PdfTemplatesListResponse](../../Models/Operations/PublicApiV1PdfTemplatesListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PdfTemplatesDuplicate

Create a new active template from the current configuration of a source, which may be archived. Returns 201.
- Send `name` and the source `expected_version` in the body; `If-Match` is not accepted.
- `document_kind` keeps the kind of the source; `transport-document`, `logistic-sheet` or `self-billing` on a commercial source creates a control template copying only branding, typography, colors and brand; `self-billing` needs the `self_billing` module.
- The copy starts at version 1 with no defaults, series or contact preferences. Requires `pdf_templates:write`; supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'cb0a73da-16a4-47a7-8826-4799938f45a4',
    template: '872ac857-b2aa-443a-a877-49c7877c2c81',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'b5172fb7-25b6-440d-ba87-cae593fadf07',
    template: '0c2f46fb-0e42-4a29-9365-b2e658f46da1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: duplicated

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="duplicated" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'b227c773-5469-46ee-8801-84299a3f5c8e',
    template: '669d8806-e7b2-49cd-80c7-db8581e4efaa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'a883ef0b-3fc9-44a0-9970-134bbb941a13',
    template: 'bc360719-127c-478c-b196-ae26e541d75c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'd88ea33c-b2c3-4961-8b00-63d34ad05bcf',
    template: '455d16ba-291c-48ae-9774-37ad993a02e2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: '30e7900f-a3f6-46fe-b5a1-953fbc5355b2',
    template: '28925a43-97c0-4eab-bc8d-866d876643c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: '3d31ee14-29fd-48a4-84d5-b2845e8a0d9e',
    template: '187fca7e-c13e-4808-81fb-f61f6ddcadab',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'a7dd11c1-42a9-4aef-ac44-7a4fca08a0f0',
    template: '8c338b62-6a01-4142-9eff-2db18efac7b9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.duplicate" method="post" path="/companies/{company}/pdf-templates/{template}/duplicate" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDuplicateRequest(
    company: 'ba44e138-a369-4ff2-9bb2-b0dfad0320ef',
    template: '1e67fc60-0cbb-4c81-9aa2-94fc320daac5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDuplicateRequestBody(
        expectedVersion: 646146,
        name: '<value>',
        documentKind: Operations\PublicApiV1PdfTemplatesDuplicateDocumentKind::Commercial,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1PdfTemplatesDuplicateRequest](../../Models/Operations/PublicApiV1PdfTemplatesDuplicateRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1PdfTemplatesDuplicateResponse](../../Models/Operations/PublicApiV1PdfTemplatesDuplicateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfTemplatesFind

Retrieve one template of your company with its current revision, its availability for the plan of your company and its version. An unknown identifier and one that belongs to another company are indistinguishable (404). Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.find" method="get" path="/companies/{company}/pdf-templates/{template}" example="found" -->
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



$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesFind(
    company: 'ab805f0c-82a4-48e1-9f21-7f78c6594564',
    template: '6d21c551-a993-4577-b5b3-0928c35bebdb',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `template`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF template.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesFindResponse](../../Models/Operations/PublicApiV1PdfTemplatesFindResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesUpdate

Change only the name and the description of a template; the visual content is published with a new revision instead. Send the current `expected_version` in the body or the strong `ETag` of this same template in `If-Match`. A wrong tag returns 412, an outdated version returns 409 with `current_version`, and sending neither returns 428. Omitting the description keeps it; `null` clears it. A request that changes nothing does not create a new version. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: 'bae8cbad-7620-4305-9a2f-72efe6fcbeaf',
    template: '81f631b7-c1c3-4e90-ab21-6f9ad257d64c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: '7fcf36d9-c29d-453b-808f-91f35cf3cc4c',
    template: '11fd030e-adcc-4f99-b861-ecd47d8f988d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: '22f715f7-3a06-490d-827d-b987918479e7',
    template: '8cb26823-2a08-4c9e-9841-6979c2eff06b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: 'c775cf3e-a9af-41c2-aee9-abd5afe1abda',
    template: '564c7d98-b72e-41fe-8709-ba5e0ee70ec1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: '664eb56f-cffc-473c-81c0-9560864c7917',
    template: '6aaaa944-a854-4638-a580-1cee90575baf',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: 'bc1771d1-51cb-4a48-904a-066af8b02dae',
    template: 'd293d36f-f404-402f-9d08-cae7b71b52de',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: 'd265c36d-9709-4f1d-a912-12c853c15589',
    template: '4a77dd48-3a39-4625-a96e-4865b4fb3098',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: 'bd065695-1bd6-4189-8e3e-24537ef65a41',
    template: '1d728f98-ad8e-44e9-acdc-9d980876d048',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: updated

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.update" method="patch" path="/companies/{company}/pdf-templates/{template}" example="updated" -->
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

$request = new Operations\PublicApiV1PdfTemplatesUpdateRequest(
    company: '22035ae9-9c39-42d0-b5ac-e1d9c704b3c5',
    template: 'defcd102-e2e0-4068-8004-31fddfe4c473',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesUpdateRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1PdfTemplatesUpdateRequest](../../Models/Operations/PublicApiV1PdfTemplatesUpdateRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1PdfTemplatesUpdateResponse](../../Models/Operations/PublicApiV1PdfTemplatesUpdateResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 412, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500                                         | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1PdfTemplatesContactDefaultGet

Retrieve the template that your company prefers for one contact, document type (`invoice`, `quote`, `proforma`, `delivery-note`, `sales-order` or `purchase-order`) and purpose. A merged contact is resolved to its surviving contact. When nothing is stored the response is virtual (version 1, `template_id` null) and nothing is written. An unknown or foreign contact returns 404. Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_get" method="get" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="not_persisted" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultGetRequest(
    company: '4eaffaa3-7fbe-4e66-8121-7d2c7ce92387',
    contact: '7b7dcb2a-8027-49fb-8ffa-cbf36842da76',
    documentType: '<value>',
    purpose: '<value>',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultGet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1PdfTemplatesContactDefaultGetRequest](../../Models/Operations/PublicApiV1PdfTemplatesContactDefaultGetRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1PdfTemplatesContactDefaultGetResponse](../../Models/Operations/PublicApiV1PdfTemplatesContactDefaultGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesContactDefaultSet

Set or clear (`template_id: null`) the template used by default for one contact, document type and purpose. The template must be active and compatible with that type and purpose, and the contact must be a customer (a supplier for `purchase-order`). Send the current `expected_version` in the body or the strong `ETag` of this preference in `If-Match`. Omitting `template_id` keeps the stored value. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '4ae99fb8-f969-4ac9-92cc-f00b6d862b33',
    contact: '64b18a96-8228-4910-96cc-1d62d566996a',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '21acde62-6cc9-4c83-8b3e-da81adcb248a',
    contact: '91b2cdf2-476f-4fd8-b87e-eb608e252533',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '49dc2a09-d952-4271-b435-0d4074f2b9a3',
    contact: '3debe5c7-58c5-4b4c-ac1d-485210312c31',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: 'e2f316ca-0174-4074-a22a-7943f29ad41d',
    contact: '37c8dcdb-4d61-4cee-b4db-cad1071b8340',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '8c6f5bbb-78bc-4907-a0ba-330b9c7bfd39',
    contact: '18fc4b88-ee76-4463-b856-8406b97065e3',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '4cd369df-12ac-4a29-ae55-b48af077b8a5',
    contact: '3c0a5517-fe05-4fce-b8fd-b1a115c581c1',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: 'b4ade44f-0cdb-4c36-945f-7e8bfffa1246',
    contact: 'aa68b5a2-c7fb-4a56-91f8-7b84092bef9a',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '9cc63743-7708-4875-b8a4-8ce8412b4de2',
    contact: '4aef1949-2b92-4bad-bae8-54e335535ce3',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```
### Example Usage: updated

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.contact_default_set" method="patch" path="/companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}" example="updated" -->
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

$request = new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest(
    company: '74377088-758a-448c-8e84-12b4de2d4aef',
    contact: '9492b92b-adae-4854-8e33-5535ce3c5969',
    documentType: '<value>',
    purpose: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesContactDefaultSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet(
    request: $request
);

if ($response->pdfTemplateContactPreference !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest](../../Models/Operations/PublicApiV1PdfTemplatesContactDefaultSetRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1PdfTemplatesContactDefaultSetResponse](../../Models/Operations/PublicApiV1PdfTemplatesContactDefaultSetResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 412, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500                                         | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1PdfTemplatesDefaultsGet

Retrieve the company default template and brand, the per-type defaults and `render_activation` (`legacy` or `revisioned`), which every document creator needs. A company that has never configured defaults gets a virtual response at version 1 that is not stored. Any non-employee member of the company can read it with the `pdf_templates:read` scope, even when the templates section is restricted for that member; employees receive 403.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_get" method="get" path="/companies/{company}/pdf-templates/defaults" example="defaults" -->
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



$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsGet(
    company: '9081ba1e-0545-48ca-9e50-3b23728e3ea2',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesDefaultsGetResponse](../../Models/Operations/PublicApiV1PdfTemplatesDefaultsGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesDefaultsSet

Set the company default template and brand and the per-type defaults. Omitted fields are kept, `null` clears a value and `type_defaults`, when sent, replaces the whole list.
- `type_defaults` admits `sales-order` and `purchase-order` with `complete` and an active A4 commercial template, and `transport-document`, `logistic-sheet` or `self-billing` with `complete` and an active A4 template of that same kind.
- Send the current `expected_version` in the body or the strong `ETag` of the defaults in `If-Match`.
- Company administrators only, with `pdf_templates:write`; supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: '16cfb651-0f68-4d49-a8c3-8b5945cf02ab',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: 'e61bdab8-6fd2-428f-9ff9-094114bc2c18',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: 'c71324e9-437e-434f-8aff-7fdeec7d85e6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: '88682c06-77db-4126-a6a1-b73f408c1322',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: '0ed31414-3cd4-4e7d-8b93-f5cab0a2f0b9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: 'df13f20c-e760-40d7-9060-8ea3c796210a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: '5ee00bc6-42ae-4cb9-9506-03be00e92a56',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: 'df13f20c-e760-40d7-9060-8ea3c796210a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```
### Example Usage: updated

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.defaults_set" method="patch" path="/companies/{company}/pdf-templates/defaults" example="updated" -->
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

$request = new Operations\PublicApiV1PdfTemplatesDefaultsSetRequest(
    company: 'c71324e9-437e-434f-8aff-7fdeec7d85e6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesDefaultsSetRequestBody(),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet(
    request: $request
);

if ($response->pdfTemplateDefaults !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                    | Type                                                                                                                         | Required                                                                                                                     | Description                                                                                                                  |
| ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                   | [Operations\PublicApiV1PdfTemplatesDefaultsSetRequest](../../Models/Operations/PublicApiV1PdfTemplatesDefaultsSetRequest.md) | :heavy_check_mark:                                                                                                           | The request object to use for the request.                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesDefaultsSetResponse](../../Models/Operations/PublicApiV1PdfTemplatesDefaultsSetResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 412, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500                                         | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1PdfTemplatesImpact

Read-only preview of what publishing a new revision (`action=publish`) or archiving (`action=archive`) would affect: company and per-type defaults, series, recurring invoices and contact preferences.
- `action` is required; any other value returns 422.
- Each `contact_default` association names its contact (`contact_id`) and role (`contact_role`). A `self-billing` template can only appear as a `type_default`: it has no series or contact association.
- Publish and archive must echo the returned `impact_fingerprint` as `expected_impact_fingerprint`. Requires `pdf_templates:read`, not write.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.impact" method="get" path="/companies/{company}/pdf-templates/{template}/impact" example="archive_impact" -->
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



$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesImpact(
    company: 'd5d47be8-88d4-4922-9c78-605f5af4b2a3',
    template: '9e1fb17b-b4bf-4770-a615-8f579180a9b2',
    action: Operations\PublicApiV1PdfTemplatesImpactAction::Publish,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfLibraryImpact !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `template`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF template.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `action`                                                                                                                                                                                                                                                                                                                                                                     | [Operations\PublicApiV1PdfTemplatesImpactAction](../../Models/Operations/PublicApiV1PdfTemplatesImpactAction.md)                                                                                                                                                                                                                                                             | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Change to preview: `publish` (a new revision) or `archive`. Any other value, or none, returns 422.                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesImpactResponse](../../Models/Operations/PublicApiV1PdfTemplatesImpactResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesAssetGet

Retrieve a private image of your company. With `Accept: application/json` (the default) it returns the metadata of the asset; with an `image/*` Accept header it returns the stored bytes inline with `Cache-Control: private, no-store`. Requires `pdf_templates:read`. Accept application/json returns immutable metadata; an image MIME returns authorized private bytes with integrity verified. No storage path or binary content is exposed in JSON.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_get" method="get" path="/companies/{company}/pdf-templates/assets/{asset}" example="metadata" -->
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



$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetGet(
    company: '1330246d-a232-4055-8a71-836bf22108eb',
    asset: '9dc21157-800b-40e9-b384-15df678f9ca1',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `asset`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF template image.                                                                                                                                                                                                                                                                                                                       |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesAssetGetResponse](../../Models/Operations/PublicApiV1PdfTemplatesAssetGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesRevision

Retrieve one immutable revision of a template, with the compatibility and configuration that were published. Revisions never change after publication. Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.revision" method="get" path="/companies/{company}/pdf-templates/{template}/revisions/{revision}" example="found" -->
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



$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRevision(
    company: '303d0beb-20ea-4e44-8b37-6afef2b25068',
    template: '6926fbe4-6ebb-442c-a8f5-4f940ddeec6d',
    revision: '8c16aa16-c8e0-4706-8cb2-23b3db1718f8',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `template`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF template.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `revision`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF template revision.                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfTemplatesRevisionResponse](../../Models/Operations/PublicApiV1PdfTemplatesRevisionResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfTemplatesPublishRevision

Append an immutable revision with the new compatibility, base preset, brand or configuration. Returns 201 with the new revision.
- First read the impact with `action=publish`, then send its `expected_impact_fingerprint` and the `expected_version` of the template; a changed impact returns 409.
- Objects in `configuration` are merged deeply and lists replaced; the kind is fixed, so `document_kind` is rejected.
- Earlier revisions and the documents issued with them are not modified. Requires `pdf_templates:write`; supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '1a9ef8ef-52bf-49d3-9fa6-ba0a301a1754',
    template: 'b4fafc85-f5be-4144-b840-6d07481aa74e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '1bfc0ba8-8505-49db-8b99-88289360462c',
    template: '7db283c6-8571-4aa6-8ccd-8b4a587ca4ce',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '6fac8a5b-7247-401c-9110-9771327e623b',
    template: '5a0aa6e6-1170-4274-95f5-27c0ac2187c1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '73be83e6-62fd-4bed-bc5d-9d710e577c61',
    template: '103e8281-d7f9-4011-8e8f-5f01359c2da2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '2568f5c4-0e14-44ea-b48f-620caec27e85',
    template: '261b893a-26ab-4bba-ba1d-6fcac7c13047',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: 'c239793f-dc43-444b-bdb5-29babd0a4599',
    template: '721393e4-3fb2-4ea1-8875-52686753c727',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: published

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="published" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '5647da38-44b5-401b-bf26-501804fe0b80',
    template: '662d9aad-c084-4f04-ae05-369f951aa0ee',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: 'b8fe38c7-6eea-4b80-81f9-fba6f040adbe',
    template: 'ba29f023-fe34-4656-b222-2d2d686e8e67',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.publish_revision" method="post" path="/companies/{company}/pdf-templates/{template}/revisions" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesPublishRevisionRequest(
    company: '4597eff3-2717-4c5b-ae03-f53bc12bff6b',
    template: '506018fa-e579-4d6f-97fb-0e949b2ce1b3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesPublishRevisionRequestBody(
        expectedVersion: 723746,
        expectedImpactFingerprint: '<value>',
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision(
    request: $request
);

if ($response->pdfTemplateRevision !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1PdfTemplatesPublishRevisionRequest](../../Models/Operations/PublicApiV1PdfTemplatesPublishRevisionRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1PdfTemplatesPublishRevisionResponse](../../Models/Operations/PublicApiV1PdfTemplatesPublishRevisionResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfTemplatesRestore

Make an archived template active again. Send its current `expected_version` in the body; `If-Match` is not accepted on this action. Restoring only changes the state: it does not create a revision and does not re-establish the associations that were replaced when it was archived. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '86869d43-2d7b-439f-8b18-c8caa597062e',
    template: '3d6f1516-77b7-470b-a533-b2dca72e51e5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '3f5a5cbb-bfda-4252-acf1-5b8b22a29888',
    template: 'b6889a6e-a386-456c-8cc1-dda13e293fcc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: 'ed8a7fad-1f40-4024-a4f5-4ccca7d1eac8',
    template: '0e0ffd33-942e-426e-a883-dfa2ade917b9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '12ee5b30-fd61-4c68-bdd9-5d02b61ff706',
    template: '51d153bf-2e0b-432f-99ca-fc2334c9164c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '530fef77-2896-4bd2-8d0f-df4b6de005d0',
    template: '20ad0ae0-9afa-41aa-8554-077b75234c47',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '86ef9ef7-3ce2-4408-a44d-25de13fb3c63',
    template: '47303650-8c95-4417-a425-995455d96ff9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: restored

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="restored" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '5c4967ac-0f63-4a24-a52e-d3409bcbfbf7',
    template: '832805a2-2fdc-463e-9914-f4b8f065513f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '5993a00a-2e7d-4090-90d8-bce41749d1e8',
    template: 'fe3137aa-ce7d-4799-8f76-20a94ab5871c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.restore" method="post" path="/companies/{company}/pdf-templates/{template}/restore" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfTemplatesRestoreRequest(
    company: '3224f008-4a60-4b1b-8bba-edaa63869bb3',
    template: '26f58e44-aa31-4ef9-ba67-eb270f7d5765',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfTemplatesRestoreRequestBody(
        expectedVersion: 367394,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesRestore(
    request: $request
);

if ($response->tenantPdfTemplate !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\PublicApiV1PdfTemplatesRestoreRequest](../../Models/Operations/PublicApiV1PdfTemplatesRestoreRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\PublicApiV1PdfTemplatesRestoreResponse](../../Models/Operations/PublicApiV1PdfTemplatesRestoreResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfTemplatesAssetUpload

Upload a logo or brand image (`kind`: `logo` or `imago`) as `multipart/form-data` in the `file` field. Accepted formats are JPEG, PNG and WebP up to 2048 KiB, at most 6000 px per side and 24 megapixels. Metadata such as EXIF and GPS is stripped. The asset is private and immutable, and a repeated `id` returns 409 `pdf_template_asset_conflict`. Returns 201 with the asset identifier to use in a brand. Requires `pdf_templates:write` and `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="api_key_expired" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: '60041e95-d584-4ef1-a442-3e4681b1025b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="api_key_revoked" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: '0bb22c65-16da-4580-8027-b4207901b0e1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="factuarea_version_invalid_format" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: '6fcac183-ffa5-4c12-917c-2f9f2155676f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="invalid_api_key" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: '2a365f39-6f9d-40a7-902d-aeb08cd0096b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="ip_not_allowed" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: 'a5f16b06-af10-4bf3-b619-4bd8c1443fd3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="missing_api_key" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: 'fcac183f-fa5c-4121-87c2-f9f2155676f5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="retired_active_profile_header" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: 'da5dbc69-a9fc-44ed-84a8-db016d2475f4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="unsupported_api_version" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: '22a365f3-96f9-4d0a-a702-daeb08cd0096',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```
### Example Usage: uploaded

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_templates.asset_upload" method="post" path="/companies/{company}/pdf-templates/assets" example="uploaded" -->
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

$body = new Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody(
    kind: Operations\PublicApiV1PdfTemplatesAssetUploadKind::Imago,
    file: new Operations\File(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload(
    company: 'a5dbc69a-9fc4-4ed4-9a8d-b016d2475f40',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfTemplateAsset !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Operations\PublicApiV1PdfTemplatesAssetUploadRequestBody](../../Models/Operations/PublicApiV1PdfTemplatesAssetUploadRequestBody.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Internal reversible write: idempotency follows the current policy; a supplied key is replayed before CAS. Unknown fields are rejected. Until the company is prepared for revisioned templates (tenant initialization pending or revisioned rendering off) every library write returns 422 `pdf_presentation_not_ready` before any precondition or effect; reads stay available and no `Retry-After` applies.                                                                                                                                                                                                                                                                                                                                                                                            |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1PdfTemplatesAssetUploadResponse](../../Models/Operations/PublicApiV1PdfTemplatesAssetUploadResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
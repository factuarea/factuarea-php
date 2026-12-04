# PdfCommercialIdentities

## Overview

### Available Operations

* [publicApiV1PdfCommercialIdentitiesArchive](#publicapiv1pdfcommercialidentitiesarchive) - Archive a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesCreate](#publicapiv1pdfcommercialidentitiescreate) - Create a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesList](#publicapiv1pdfcommercialidentitieslist) - List PDF commercial identities
* [publicApiV1PdfCommercialIdentitiesFind](#publicapiv1pdfcommercialidentitiesfind) - Retrieve a PDF commercial identity
* [publicApiV1PdfCommercialIdentitiesUpdate](#publicapiv1pdfcommercialidentitiesupdate) - Update PDF commercial identity metadata
* [publicApiV1PdfCommercialIdentitiesImpact](#publicapiv1pdfcommercialidentitiesimpact) - Inspect the impact of a PDF commercial identity change
* [publicApiV1PdfCommercialIdentitiesRevision](#publicapiv1pdfcommercialidentitiesrevision) - Retrieve a PDF commercial identity revision
* [publicApiV1PdfCommercialIdentitiesPublishRevision](#publicapiv1pdfcommercialidentitiespublishrevision) - Publish a PDF commercial identity revision
* [publicApiV1PdfCommercialIdentitiesRestore](#publicapiv1pdfcommercialidentitiesrestore) - Restore a PDF commercial identity

## publicApiV1PdfCommercialIdentitiesArchive

Archive a brand identity and resolve in the same atomic step every template or default that points to it. Send the `expected_impact_fingerprint` read from the impact endpoint, the `expected_version` and one decision per association in `replacements` (`replace`, `clear` or `pause`; a template link also accepts `revision_id`). A changed impact returns 409 and nothing is modified. Retained images are not deleted. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: '18152cc2-f03f-4cf7-a65f-8dbce35623d3',
    identity: 'b76fb93a-2c2e-4611-bbbd-c8a6b9e016a0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: '997adac9-2733-4590-920a-1054e5f156a5',
    identity: 'bd7ffccd-f365-4229-a859-c5304235af2c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: archived

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="archived" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: 'c0a37132-59c7-4a29-a3c2-30c358e792a3',
    identity: '047f8886-691b-44a8-8535-e042af6c9896',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: 'fdccbf49-ca20-47be-b911-f0b622151666',
    identity: '39232e12-d655-43b4-9bde-21520eeb867c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: '2b75daf4-7230-49c5-9e4a-83634526587b',
    identity: 'fdc71eec-c82e-492c-8b68-c48ebf0709fd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: 'aabc6e74-c322-4d12-8f06-a21470773399',
    identity: '94cfa08b-3d9f-4042-b320-198fbaec5bac',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: 'f9cd816d-e482-4ac6-bb8e-30ca5bc82c59',
    identity: '6662501a-3cfe-4de6-aa90-4abad8ff1325',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: '45d6225c-a645-4e17-90e3-6c7258878f1c',
    identity: '48e31bc2-e9b9-49e4-9fa3-1f3c1dc609aa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.archive" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/archive" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest(
    company: '77fa1085-5c55-44cb-9def-bab135e546c0',
    identity: 'dd6a1040-d857-45f5-b1d9-113649d3d85b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequestBody(
        expectedVersion: 281963,
        expectedImpactFingerprint: '<value>',
        replacements: [],
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                  | Type                                                                                                                                       | Required                                                                                                                                   | Description                                                                                                                                |
| ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                 | [Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesArchiveRequest.md) | :heavy_check_mark:                                                                                                                         | The request object to use for the request.                                                                                                 |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesArchiveResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesArchiveResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfCommercialIdentitiesCreate

Create a brand identity with its first revision: `name` plus a `configuration` with the commercial name, logo and brand image asset identifiers, brand mode and contact email, phone and address. Assets must belong to your company and be of the right kind. Supply `id` and `revision_id` (UUID v7) to choose the identifiers yourself. Returns 201. Only company administrators can create it. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="api_key_expired" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: 'befa0948-d132-4d11-8f74-fc5ada8f729f',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="api_key_revoked" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '7375862f-e790-4521-bc55-73b94c5c6e12',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: created

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="created" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '49bf160a-63dc-4e1c-be79-e92e5873f1b4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="factuarea_version_invalid_format" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: 'f0f42487-03f4-483c-ae0d-bd5420e702a2',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="invalid_api_key" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '6ac93619-05e8-406a-b670-ff067b306c48',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="ip_not_allowed" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '50a671f5-dab4-4caa-86cd-cd9bded81751',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="missing_api_key" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '5a1ab58f-1ae7-4e64-8ad5-4c2c66d54da9',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="retired_active_profile_header" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: '416f72e8-c876-4aed-a4f9-95b75fb31fa1',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.create" method="post" path="/companies/{company}/pdf-commercial-identities" example="unsupported_api_version" -->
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

$body = new Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody(
    name: '<value>',
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate(
    company: 'b9ab61ed-86f1-4cd8-ae2d-939f536049e4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Operations\PublicApiV1PdfCommercialIdentitiesCreateRequestBody](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesCreateRequestBody.md)                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Internal reversible write: idempotency follows the current policy; a supplied key is replayed before CAS. Unknown fields are rejected. Until the company is prepared for revisioned templates (tenant initialization pending or revisioned rendering off) every library write returns 422 `pdf_presentation_not_ready` before any precondition or effect; reads stay available and no `Retry-After` applies.                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesCreateResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PdfCommercialIdentitiesList

List the brand identities (commercial name, logo, contact details) that your templates can use, with page-based pagination (`page`, `per_page` up to 100). Filters: `q` (name) and `state` (`active` by default, `archived` or `all`). A commercial identity never replaces the fiscal identity or the bank data printed on a document. Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.list" method="get" path="/companies/{company}/pdf-commercial-identities" example="list" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesListRequest(
    company: '9773a435-55b9-407f-866e-2af4125190a5',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesList(
    request: $request
);

if ($response->pdfCommercialIdentityList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1PdfCommercialIdentitiesListRequest](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesListRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesListResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1PdfCommercialIdentitiesFind

Retrieve one brand identity of your company with its current revision, availability and version. An unknown identifier and one that belongs to another company are indistinguishable (404). Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.find" method="get" path="/companies/{company}/pdf-commercial-identities/{identity}" example="found" -->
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



$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesFind(
    company: '7a8dfdc8-39e0-4d83-ad61-529cf1b8f74b',
    identity: 'b2a6caf5-d34b-4094-9a44-0ba2f1cc9efb',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `identity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF commercial identity.                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesFindResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesFindResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfCommercialIdentitiesUpdate

Change only the name and the description; the commercial content is published with a new revision. Send the current `expected_version` in the body or the strong `ETag` of this identity in `If-Match`: a wrong tag returns 412, an outdated version 409 and neither 428. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: '1a61e4d3-d567-4230-9d24-5a07ffa49bc5',
    identity: '1e755d63-ca0d-48e8-8d57-6adcddf2b39b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: 'dda4d006-358b-4563-a3e9-95e9332c50f0',
    identity: '0eafde3f-a999-4882-9f99-0f45c4690c7f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: '12ec8287-715f-4d42-b8d2-5eecf6910797',
    identity: '1be041e8-3e8d-44de-aa14-0875011e7528',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: 'b4302f5a-5274-4e96-a62a-7beed23382eb',
    identity: '1766665b-a965-48f0-874c-e785d4f927ff',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: 'fd4def9c-7102-4f71-9078-2013d1a36d41',
    identity: '78d04c3e-cf7f-4c7d-97e3-033de276b256',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: '9548245f-a652-4a96-adf1-e2d7e885cd92',
    identity: '4577d11a-885b-4105-838e-40add7ec077b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: 'c6fb87dd-4426-498e-bd13-c9a9da8845ff',
    identity: '4571497f-9cb3-47e3-82dd-cb73643d8cac',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: 'd107b116-8f3f-44d6-adbf-8b564941c39b',
    identity: '8f5f0c8d-c198-45e0-a441-821619b539c2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: updated

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.update" method="patch" path="/companies/{company}/pdf-commercial-identities/{identity}" example="updated" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest(
    company: '4d0a7fa2-d2f0-4a55-8028-eb6e0a10283f',
    identity: 'f14abb04-20d3-4d4d-ae1d-6c27dbf3e504',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequestBody(),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesUpdateRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesUpdateResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesUpdateResponse.md)**

### Errors

| Error Type                                  | Status Code                                 | Content Type                                |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| Errors\Error                                | 400, 401, 403, 404, 409, 412, 422, 428, 429 | application/json                            |
| Errors\Error                                | 500                                         | application/json                            |
| Errors\APIException                         | 4XX, 5XX                                    | \*/\*                                       |

## publicApiV1PdfCommercialIdentitiesImpact

Read-only preview of the templates and company defaults affected by publishing a revision (`action=publish`) or archiving the identity (`action=archive`). `action` is required. The response carries the `impact_fingerprint` that publish and archive must echo as `expected_impact_fingerprint`. It does not modify anything. Requires `pdf_templates:read`, not write.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.impact" method="get" path="/companies/{company}/pdf-commercial-identities/{identity}/impact" example="archive_impact" -->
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



$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesImpact(
    company: 'e866c68a-22c5-4d25-a893-be66e46eda4e',
    identity: '67703959-8f03-403d-85a3-c55123d2e0e4',
    action: Operations\PublicApiV1PdfCommercialIdentitiesImpactAction::Archive,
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
| `identity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF commercial identity.                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |
| `action`                                                                                                                                                                                                                                                                                                                                                                     | [Operations\PublicApiV1PdfCommercialIdentitiesImpactAction](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesImpactAction.md)                                                                                                                                                                                                                                       | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Change to preview: `publish` (a new revision) or `archive`. Any other value, or none, returns 422.                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesImpactResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesImpactResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfCommercialIdentitiesRevision

Retrieve one immutable revision of a brand identity as it was published. Requires `pdf_templates:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.revision" method="get" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions/{revision}" example="revision" -->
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



$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRevision(
    company: 'd5984a74-a9b3-4bb8-94d1-a0a3590f07c4',
    identity: '289b2bab-5cf3-4875-85da-ab6680e0cd6f',
    revision: '5cf27ad5-4fd2-4069-b4ed-780ef694017c',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `identity`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF commercial identity.                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |
| `revision`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the PDF commercial identity revision.                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesRevisionResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesRevisionResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1PdfCommercialIdentitiesPublishRevision

Append an immutable revision with a partial `configuration` (at least one commercial key). Read the impact of the identity with `action=publish` first and send its `expected_impact_fingerprint` with the `expected_version` of the identity; `If-Match` is not accepted on this action. Documents already issued keep the revision they used. Returns 201. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '9ce24604-332b-47f4-be29-84f9a0997b3c',
    identity: 'fff66c06-3e81-4d3c-b25a-e7c5361a1178',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: 'c57458e5-2850-4681-877a-79360906c402',
    identity: '4a196f92-0d20-439b-8e2d-9dde091f1e5c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '6f059425-bf9e-4b69-99b6-3c0ce3fc4101',
    identity: '621c3d2a-3bad-494e-9a9c-6d4aba6ead9f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '845b4b8f-a27e-4269-8f21-a9622dae2a72',
    identity: 'afc188c8-5f53-4a39-9981-1a4c716e8918',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '214148e9-0138-415b-a5df-decab07c8d8a',
    identity: '826ff595-5ead-4aa9-a428-92d66d419a57',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: 'ae99835c-be20-4be0-a078-288433af88d6',
    identity: '7d0ca29d-c95d-47d3-86e2-d317fc891e46',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: published

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="published" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '232d5620-ca59-415c-8d5a-1c2afa8e076a',
    identity: 'ca83897e-3ef1-4886-ac06-a92f3992a1fa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: 'ebcca7fa-013a-4f24-965e-51fb3ebb3a59',
    identity: 'e7f52742-d1c3-4f06-a055-4f1137d9bc4a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.publish_revision" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/revisions" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest(
    company: '03b3ee24-4aa3-486b-9528-7a88ceff7630',
    identity: 'dd2e418c-a870-4715-a712-c51e65182593',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequestBody(
        expectedVersion: 930280,
        expectedImpactFingerprint: '<value>',
        configuration: new Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionConfiguration(),
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision(
    request: $request
);

if ($response->pdfCommercialIdentityRevision !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                  | Type                                                                                                                                                       | Required                                                                                                                                                   | Description                                                                                                                                                |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                                 | [Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest.md) | :heavy_check_mark:                                                                                                                                         | The request object to use for the request.                                                                                                                 |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesPublishRevisionResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1PdfCommercialIdentitiesRestore

Make an archived brand identity active again. Send its current `expected_version` in the body; `If-Match` is not accepted on this action. It does not re-establish the associations that were replaced on archive. Requires `pdf_templates:write` and supports `Idempotency-Key`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '64a5e482-a8af-40fc-852a-6dac165296f4',
    identity: '8169362b-9795-4529-856b-f7a339dda75e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '4e9b9ceb-194e-42a4-929b-f501a90d9194',
    identity: '953af1d8-bef6-41c2-913e-4712cce6a796',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '518cf8d5-3b6c-4cc0-b525-1966e3d85acf',
    identity: '33fd9764-d452-4aba-afe2-c0f94e10d5b5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '2fd2b73d-457f-4ca7-98c0-926c5722f9c0',
    identity: '7caf1f8d-0d3a-43bc-87a0-6b389e5c2ae2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: 'cfe5bba0-e56d-47c7-b4cd-e78ef4cee435',
    identity: 'd5ca09e0-a75f-4d49-a520-d561aa27926c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: 'd8a83166-bab3-4fc1-bd6d-0814b30432d3',
    identity: '7df5d9c3-68db-4d0a-9154-1e5893f374a4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: restored

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="restored" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '8b720e3d-dd6a-4f30-87f9-68cbfd50c1e7',
    identity: '47546b33-6ba8-43f2-9c93-eb6ea2924a13',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '4b5ecaed-4c7c-435e-b90e-c404fdb4035c',
    identity: '267d4aa0-1510-435d-bdc6-1d88256a4a37',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.pdf_commercial_identities.restore" method="post" path="/companies/{company}/pdf-commercial-identities/{identity}/restore" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest(
    company: '873005ad-4918-44a3-8cbf-fa9d03a90047',
    identity: '26467891-a9ab-4569-9d92-29d22ed1f138',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequestBody(
        expectedVersion: 296804,
    ),
);

$response = $sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore(
    request: $request
);

if ($response->pdfCommercialIdentity !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                  | Type                                                                                                                                       | Required                                                                                                                                   | Description                                                                                                                                |
| ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                 | [Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesRestoreRequest.md) | :heavy_check_mark:                                                                                                                         | The request object to use for the request.                                                                                                 |

### Response

**[?Operations\PublicApiV1PdfCommercialIdentitiesRestoreResponse](../../Models/Operations/PublicApiV1PdfCommercialIdentitiesRestoreResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
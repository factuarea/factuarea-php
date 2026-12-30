# CrmDocuments

## Overview

### Available Operations

* [crmArchiveCommercialDocument](#crmarchivecommercialdocument) - Archive a private document
* [crmDownloadCommercialDocument](#crmdownloadcommercialdocument) - Download a private document
* [crmGetCommercialDocument](#crmgetcommercialdocument) - Retrieve a private document
* [crmGetInvoiceConversionOriginal](#crmgetinvoiceconversionoriginal) - Check the invoice created from a document
* [crmGetCommercialDocumentRestoreOriginal](#crmgetcommercialdocumentrestoreoriginal) - Check the result of restoring a document
* [crmLinkCommercialDocument](#crmlinkcommercialdocument) - Link a private document to a record
* [crmListCommercialDocuments](#crmlistcommercialdocuments) - List private documents
* [crmUploadCommercialDocument](#crmuploadcommercialdocument) - Upload a private document
* [crmRenameCommercialDocument](#crmrenamecommercialdocument) - Rename a private document
* [crmReplaceCommercialDocumentVersion](#crmreplacecommercialdocumentversion) - Upload a new version of a document
* [crmRestoreCommercialDocument](#crmrestorecommercialdocument) - Restore a private document
* [crmRevokeCommercialDocumentShare](#crmrevokecommercialdocumentshare) - Stop sharing a private document
* [crmShareCommercialDocument](#crmsharecommercialdocument) - Share a private document

## crmArchiveCommercialDocument

Archive a private document. You can restore it later.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The key also needs `crm_documents:read`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmArchiveCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/archive" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmArchiveCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '96f0b1fe-0482-4a03-b461-4709c17b95b7',
    document: 'abb3af6a-e8c3-4ab1-aefb-ceb695079e66',
    body: new Operations\CrmArchiveCommercialDocumentRequestBody(
        expectedVersion: 29570,
    ),
);

$response = $sdk->crmDocuments->crmArchiveCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmArchiveCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/archive" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmArchiveCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '3a42d07c-41da-40f8-8368-1647aea152ee',
    document: '20425656-d34c-4383-a732-85fe96552fe6',
    body: new Operations\CrmArchiveCommercialDocumentRequestBody(
        expectedVersion: 29570,
    ),
);

$response = $sdk->crmDocuments->crmArchiveCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmArchiveCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/archive" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmArchiveCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '381d8e07-c63e-4002-a966-3a83a6438cb0',
    document: 'c43c7713-3e11-4e4f-b345-f693c56ef27e',
    body: new Operations\CrmArchiveCommercialDocumentRequestBody(
        expectedVersion: 29570,
    ),
);

$response = $sdk->crmDocuments->crmArchiveCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmArchiveCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/archive" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmArchiveCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '52073d5b-7d77-44b6-bab4-739372bf5f44',
    document: '6b2d4edc-a7b2-439d-964e-3f0c2f7119be',
    body: new Operations\CrmArchiveCommercialDocumentRequestBody(
        expectedVersion: 29570,
    ),
);

$response = $sdk->crmDocuments->crmArchiveCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\CrmArchiveCommercialDocumentRequest](../../Models/Operations/CrmArchiveCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\CrmArchiveCommercialDocumentResponse](../../Models/Operations/CrmArchiveCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmDownloadCommercialDocument

Download the file of a private document. There is no public link.
- `document_version` chooses a version.
- `linked_entity_type` and `linked_entity_id` download the version linked to that record.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmDownloadCommercialDocument" method="get" path="/companies/{company}/crm/documents/{document}/download" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmDownloadCommercialDocumentRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '2217a86b-1c7e-4ea3-8519-5c4f5266df85',
    document: '81a30eea-646f-4ea0-b352-8972ca5ac78b',
);

$response = $sdk->crmDocuments->crmDownloadCommercialDocument(
    request: $request
);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\CrmDownloadCommercialDocumentRequest](../../Models/Operations/CrmDownloadCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\CrmDownloadCommercialDocumentResponse](../../Models/Operations/CrmDownloadCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCommercialDocument

Return a file of the private library with its versions, links and the people it is shared with.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetCommercialDocument" method="get" path="/companies/{company}/crm/documents/{document}" example="success" -->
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



$response = $sdk->crmDocuments->crmGetCommercialDocument(
    company: 'def848fa-7aa2-47e4-aa70-f6380a681600',
    document: 'a94944b9-e6b6-444b-b20c-9ed3cf8d502a',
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
| `document`                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the CRM document.                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetCommercialDocumentResponse](../../Models/Operations/CrmGetCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetInvoiceConversionOriginal

Find out whether converting a commercial document into an invoice was completed, and which invoice it created.
- `UNKNOWN` means there is no record of that conversion. It does not confirm that no invoice exists.
- It only reads: nothing is converted.

### Example Usage: confirmed

<!-- UsageSnippet language="php" operationID="crmGetInvoiceConversionOriginal" method="get" path="/companies/{company}/crm/documents/invoice-original/{sourceType}/{source}" example="confirmed" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmGetInvoiceConversionOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '3258f4b1-ac11-481d-861d-e6526d4c655e',
    sourceType: Operations\CrmGetInvoiceConversionOriginalSourceType::DeliveryNote,
    source: '5aac9bb8-3165-4663-9f8b-c9758a658769',
);

$response = $sdk->crmDocuments->crmGetInvoiceConversionOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unknown

<!-- UsageSnippet language="php" operationID="crmGetInvoiceConversionOriginal" method="get" path="/companies/{company}/crm/documents/invoice-original/{sourceType}/{source}" example="unknown" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmGetInvoiceConversionOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'c2d5b75a-3bbe-41cf-ad3c-a317fee570b3',
    sourceType: Operations\CrmGetInvoiceConversionOriginalSourceType::Quote,
    source: '216ae2de-360c-4c70-abaf-5f38be76c7a5',
);

$response = $sdk->crmDocuments->crmGetInvoiceConversionOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\CrmGetInvoiceConversionOriginalRequest](../../Models/Operations/CrmGetInvoiceConversionOriginalRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\CrmGetInvoiceConversionOriginalResponse](../../Models/Operations/CrmGetInvoiceConversionOriginalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetCommercialDocumentRestoreOriginal

Find out what happened with a request to restore a document whose answer you did not receive.
- Send the same `Idempotency-Key` and the same `expected_version`.
- It only reads: it never restores the document.

### Example Usage: confirmed

<!-- UsageSnippet language="php" operationID="crmGetCommercialDocumentRestoreOriginal" method="get" path="/companies/{company}/crm/documents/{document}/restore/original" example="confirmed" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmGetCommercialDocumentRestoreOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '52b48450-64fe-4e83-9205-4f8826b46ba1',
    document: '297e83ad-8292-4dac-b17c-f3e14e0c1063',
    expectedVersion: 438672,
    idempotencyKey: '<value>',
);

$response = $sdk->crmDocuments->crmGetCommercialDocumentRestoreOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unknown

<!-- UsageSnippet language="php" operationID="crmGetCommercialDocumentRestoreOriginal" method="get" path="/companies/{company}/crm/documents/{document}/restore/original" example="unknown" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmGetCommercialDocumentRestoreOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '04533e6a-0557-49cc-8f5b-1464f223d7f3',
    document: '1204472e-f971-484b-a63a-609f520f6cee',
    expectedVersion: 828656,
    idempotencyKey: '<value>',
);

$response = $sdk->crmDocuments->crmGetCommercialDocumentRestoreOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\CrmGetCommercialDocumentRestoreOriginalRequest](../../Models/Operations/CrmGetCommercialDocumentRestoreOriginalRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\CrmGetCommercialDocumentRestoreOriginalResponse](../../Models/Operations/CrmGetCommercialDocumentRestoreOriginalResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmLinkCommercialDocument

Link a version of a private document to a contact, person, opportunity, quote, invoice or task.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The key also needs `crm_documents:read` and to read the record, for example `contacts:read` for a contact.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmLinkCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/links" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'f7fcaaa3-c544-41c7-8926-45737a6427e5',
    document: '9f27a6b4-6e82-4f53-89bb-c97229385304',
    body: new Operations\CrmLinkCommercialDocumentRequestBody(
        expectedVersion: 489783,
        documentVersion: 487813,
        linkedEntityType: Operations\CrmLinkCommercialDocumentLinkedEntityType::Task,
        linkedEntityId: '82173a24-7da2-4235-a4e7-c0170335f876',
    ),
);

$response = $sdk->crmDocuments->crmLinkCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmLinkCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/links" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '21081b9b-d8c4-4824-816c-40efcb41c192',
    document: '2e99ddc5-4640-473f-b689-ec02731b1005',
    body: new Operations\CrmLinkCommercialDocumentRequestBody(
        expectedVersion: 489783,
        documentVersion: 487813,
        linkedEntityType: Operations\CrmLinkCommercialDocumentLinkedEntityType::Task,
        linkedEntityId: '82173a24-7da2-4235-a4e7-c0170335f876',
    ),
);

$response = $sdk->crmDocuments->crmLinkCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmLinkCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/links" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '1fc5446e-77b3-4017-9198-c8468ba6f0a9',
    document: '4f3f758f-94a6-4491-b778-197f9b5105b9',
    body: new Operations\CrmLinkCommercialDocumentRequestBody(
        expectedVersion: 489783,
        documentVersion: 487813,
        linkedEntityType: Operations\CrmLinkCommercialDocumentLinkedEntityType::Task,
        linkedEntityId: '82173a24-7da2-4235-a4e7-c0170335f876',
    ),
);

$response = $sdk->crmDocuments->crmLinkCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmLinkCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/links" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '1a359578-4f06-4a41-9dd6-f9058cd4e4a7',
    document: '673b80fe-144f-4442-b50a-8b8e7d58b70a',
    body: new Operations\CrmLinkCommercialDocumentRequestBody(
        expectedVersion: 489783,
        documentVersion: 487813,
        linkedEntityType: Operations\CrmLinkCommercialDocumentLinkedEntityType::Task,
        linkedEntityId: '82173a24-7da2-4235-a4e7-c0170335f876',
    ),
);

$response = $sdk->crmDocuments->crmLinkCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\CrmLinkCommercialDocumentRequest](../../Models/Operations/CrmLinkCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\CrmLinkCommercialDocumentResponse](../../Models/Operations/CrmLinkCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListCommercialDocuments

Return the files of the private library, with filters, search and page pagination.
- Use `linked_entity_type` and `linked_entity_id` to get the files of one record.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListCommercialDocuments" method="get" path="/companies/{company}/crm/documents" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmListCommercialDocumentsRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9940e90e-0efa-4e1b-90fa-fb6d4302d6f6',
);

$response = $sdk->crmDocuments->crmListCommercialDocuments(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\CrmListCommercialDocumentsRequest](../../Models/Operations/CrmListCommercialDocumentsRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\CrmListCommercialDocumentsResponse](../../Models/Operations/CrmListCommercialDocumentsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUploadCommercialDocument

Upload a file to the private library as `multipart/form-data` and, if you want, link it to a record.
- The library uses the storage of your plan.
- To link it, the key also needs `crm_documents:read` and to read the record, for example `contacts:read` for a contact.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUploadCommercialDocument" method="post" path="/companies/{company}/crm/documents" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Operations\CrmUploadCommercialDocumentRequestBody(
    title: '<value>',
    file: new Operations\CrmUploadCommercialDocumentFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->crmDocuments->crmUploadCommercialDocument(
    company: '851ec44e-db2a-4dc6-9aa8-4dce56859e24',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUploadCommercialDocument" method="post" path="/companies/{company}/crm/documents" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Operations\CrmUploadCommercialDocumentRequestBody(
    title: '<value>',
    file: new Operations\CrmUploadCommercialDocumentFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->crmDocuments->crmUploadCommercialDocument(
    company: '46829308-1dc7-4f57-bb16-f8a4b6cb18d6',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUploadCommercialDocument" method="post" path="/companies/{company}/crm/documents" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Operations\CrmUploadCommercialDocumentRequestBody(
    title: '<value>',
    file: new Operations\CrmUploadCommercialDocumentFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->crmDocuments->crmUploadCommercialDocument(
    company: '194ee88d-16ed-4082-8410-bf656c0b3db2',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUploadCommercialDocument" method="post" path="/companies/{company}/crm/documents" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$body = new Operations\CrmUploadCommercialDocumentRequestBody(
    title: '<value>',
    file: new Operations\CrmUploadCommercialDocumentFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
);

$response = $sdk->crmDocuments->crmUploadCommercialDocument(
    company: '5a3f93fd-68b6-478e-9d02-2cc228f5f9bf',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Operations\CrmUploadCommercialDocumentRequestBody](../../Models/Operations/CrmUploadCommercialDocumentRequestBody.md)                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmUploadCommercialDocumentResponse](../../Models/Operations/CrmUploadCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmRenameCommercialDocument

Change the title of a private document.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The key also needs `crm_documents:read`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRenameCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/title" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRenameCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'b0fc0160-b2fc-4b55-b7cf-8d51df85eb7f',
    document: 'fc0a979b-24ce-4cf8-8a81-ae543b646bcb',
    body: new Operations\CrmRenameCommercialDocumentRequestBody(
        expectedVersion: 895890,
        title: '<value>',
    ),
);

$response = $sdk->crmDocuments->crmRenameCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRenameCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/title" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRenameCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'd0f8852a-7fe5-466d-8874-e84eb9d8c3b6',
    document: 'e74fcce0-ab56-4cf8-b219-5ff46b5380d9',
    body: new Operations\CrmRenameCommercialDocumentRequestBody(
        expectedVersion: 895890,
        title: '<value>',
    ),
);

$response = $sdk->crmDocuments->crmRenameCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRenameCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/title" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRenameCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9dccda18-a94e-404c-ba9d-687ec6d4d65a',
    document: 'd93c68aa-ed21-407a-86bb-5f47632dd1d9',
    body: new Operations\CrmRenameCommercialDocumentRequestBody(
        expectedVersion: 895890,
        title: '<value>',
    ),
);

$response = $sdk->crmDocuments->crmRenameCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRenameCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/title" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRenameCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'cb718585-d9ff-41ad-a814-52decaeccda1',
    document: 'fda49b96-4e4d-41bf-bec7-3fbe2c127c7a',
    body: new Operations\CrmRenameCommercialDocumentRequestBody(
        expectedVersion: 895890,
        title: '<value>',
    ),
);

$response = $sdk->crmDocuments->crmRenameCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\CrmRenameCommercialDocumentRequest](../../Models/Operations/CrmRenameCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\CrmRenameCommercialDocumentResponse](../../Models/Operations/CrmRenameCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmReplaceCommercialDocumentVersion

Upload a new version of a private document as `multipart/form-data`. Earlier versions are kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The key also needs `crm_documents:read`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReplaceCommercialDocumentVersion" method="post" path="/companies/{company}/crm/documents/{document}/versions" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmReplaceCommercialDocumentVersionRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '13f55bd1-00ae-4a7e-bec8-5484133283d6',
    document: '193588fa-4046-4d37-a2f4-f27b12f29abb',
    body: new Operations\CrmReplaceCommercialDocumentVersionRequestBody(
        expectedVersion: 71039,
        file: new Operations\CrmReplaceCommercialDocumentVersionFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmDocuments->crmReplaceCommercialDocumentVersion(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReplaceCommercialDocumentVersion" method="post" path="/companies/{company}/crm/documents/{document}/versions" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmReplaceCommercialDocumentVersionRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'c22cb713-2ed6-4a2c-a49e-bd52d7444df9',
    document: '56e546d0-83e2-4d37-afe7-e556d029a0b3',
    body: new Operations\CrmReplaceCommercialDocumentVersionRequestBody(
        expectedVersion: 71039,
        file: new Operations\CrmReplaceCommercialDocumentVersionFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmDocuments->crmReplaceCommercialDocumentVersion(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReplaceCommercialDocumentVersion" method="post" path="/companies/{company}/crm/documents/{document}/versions" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmReplaceCommercialDocumentVersionRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'dc3561d8-21a8-49d7-a54f-78c5195481ef',
    document: '8b2796dd-7bdd-4608-abd0-9f4f6a85e5b0',
    body: new Operations\CrmReplaceCommercialDocumentVersionRequestBody(
        expectedVersion: 71039,
        file: new Operations\CrmReplaceCommercialDocumentVersionFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmDocuments->crmReplaceCommercialDocumentVersion(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReplaceCommercialDocumentVersion" method="post" path="/companies/{company}/crm/documents/{document}/versions" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmReplaceCommercialDocumentVersionRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'de1c0033-2d8f-4023-95ff-a959b7adbcfd',
    document: 'ed628f48-de04-4c1a-a021-91b882f1da99',
    body: new Operations\CrmReplaceCommercialDocumentVersionRequestBody(
        expectedVersion: 71039,
        file: new Operations\CrmReplaceCommercialDocumentVersionFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->crmDocuments->crmReplaceCommercialDocumentVersion(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\CrmReplaceCommercialDocumentVersionRequest](../../Models/Operations/CrmReplaceCommercialDocumentVersionRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\CrmReplaceCommercialDocumentVersionResponse](../../Models/Operations/CrmReplaceCommercialDocumentVersionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmRestoreCommercialDocument

Restore an archived private document.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- The key also needs `crm_documents:read`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRestoreCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/restore" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRestoreCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '98fcd519-54bb-433e-be9f-5a3afa78db7e',
    document: 'ac28db8e-6d81-44a8-8cc0-042369b59838',
    body: new Operations\CrmRestoreCommercialDocumentRequestBody(
        expectedVersion: 77338,
    ),
);

$response = $sdk->crmDocuments->crmRestoreCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRestoreCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/restore" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRestoreCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'e99abf1c-f523-4636-a375-b3102b43dfdb',
    document: 'b038cfa7-223d-4823-8d62-149e06cea9e7',
    body: new Operations\CrmRestoreCommercialDocumentRequestBody(
        expectedVersion: 77338,
    ),
);

$response = $sdk->crmDocuments->crmRestoreCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRestoreCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/restore" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRestoreCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '211f9201-4556-424c-8264-d3f479ce210f',
    document: '068fd597-02bf-4eee-b5d2-3ffa35f74170',
    body: new Operations\CrmRestoreCommercialDocumentRequestBody(
        expectedVersion: 77338,
    ),
);

$response = $sdk->crmDocuments->crmRestoreCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRestoreCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/restore" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRestoreCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '6eee0c9f-39cf-4f74-bc24-19eb18d931f4',
    document: 'e7bbbf80-b2fc-4dad-8b94-c4322962bc93',
    body: new Operations\CrmRestoreCommercialDocumentRequestBody(
        expectedVersion: 77338,
    ),
);

$response = $sdk->crmDocuments->crmRestoreCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\CrmRestoreCommercialDocumentRequest](../../Models/Operations/CrmRestoreCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\CrmRestoreCommercialDocumentResponse](../../Models/Operations/CrmRestoreCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmRevokeCommercialDocumentShare

Remove the access of a person or a team to a private document.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRevokeCommercialDocumentShare" method="post" path="/companies/{company}/crm/documents/{document}/shares/revoke" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRevokeCommercialDocumentShareRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '28aa8e22-7b9e-43a9-99c6-abcbf44c6560',
    document: 'c4c8484a-c3b6-428a-aa3c-1995510c4067',
    body: new Operations\CrmRevokeCommercialDocumentShareRequestBody(
        expectedVersion: 316753,
        shareId: '5798f152-ca9f-4d2b-b6a5-39417e847498',
    ),
);

$response = $sdk->crmDocuments->crmRevokeCommercialDocumentShare(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRevokeCommercialDocumentShare" method="post" path="/companies/{company}/crm/documents/{document}/shares/revoke" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRevokeCommercialDocumentShareRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'fe40a09d-bc4c-4b3d-a791-3eeb3087cd6c',
    document: '218b0d2e-05de-41a8-ad76-7c8eaf65a8bd',
    body: new Operations\CrmRevokeCommercialDocumentShareRequestBody(
        expectedVersion: 316753,
        shareId: '5798f152-ca9f-4d2b-b6a5-39417e847498',
    ),
);

$response = $sdk->crmDocuments->crmRevokeCommercialDocumentShare(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRevokeCommercialDocumentShare" method="post" path="/companies/{company}/crm/documents/{document}/shares/revoke" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRevokeCommercialDocumentShareRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'c9c2bff8-4880-4619-9bce-455e7dde7e43',
    document: 'e9b3e90d-ab81-410f-9d5d-6c826cc99ead',
    body: new Operations\CrmRevokeCommercialDocumentShareRequestBody(
        expectedVersion: 316753,
        shareId: '5798f152-ca9f-4d2b-b6a5-39417e847498',
    ),
);

$response = $sdk->crmDocuments->crmRevokeCommercialDocumentShare(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRevokeCommercialDocumentShare" method="post" path="/companies/{company}/crm/documents/{document}/shares/revoke" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmRevokeCommercialDocumentShareRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'd4b7c14a-40ea-4b99-a785-7d6897a5c293',
    document: '21818a48-b147-4971-be3f-32a0de0e66a9',
    body: new Operations\CrmRevokeCommercialDocumentShareRequestBody(
        expectedVersion: 316753,
        shareId: '5798f152-ca9f-4d2b-b6a5-39417e847498',
    ),
);

$response = $sdk->crmDocuments->crmRevokeCommercialDocumentShare(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\CrmRevokeCommercialDocumentShareRequest](../../Models/Operations/CrmRevokeCommercialDocumentShareRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\CrmRevokeCommercialDocumentShareResponse](../../Models/Operations/CrmRevokeCommercialDocumentShareResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmShareCommercialDocument

Give a person or a team of your company access to a private document, with an optional end date.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmShareCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/shares" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmShareCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '81beef57-cae8-47cd-b9e9-cd2301daf6e3',
    document: '1039f896-0d10-4d6f-ae89-e559f367901a',
    body: new Operations\CrmShareCommercialDocumentRequestBody(
        expectedVersion: 803988,
        grantType: Operations\GrantType::User,
        granteeId: '333f3052-8e1c-4fa2-ac45-f3154a36f1bf',
    ),
);

$response = $sdk->crmDocuments->crmShareCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmShareCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/shares" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmShareCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'e8914ec8-6914-45a1-a46e-1429ecc2d64b',
    document: '9b74510a-56f5-4900-ab4c-ef6a24e7d49c',
    body: new Operations\CrmShareCommercialDocumentRequestBody(
        expectedVersion: 803988,
        grantType: Operations\GrantType::User,
        granteeId: '333f3052-8e1c-4fa2-ac45-f3154a36f1bf',
    ),
);

$response = $sdk->crmDocuments->crmShareCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmShareCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/shares" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmShareCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9f65cae6-2fe5-4c5d-97bf-be7166cf67d9',
    document: '476821b0-2894-456a-b78f-851a2d740400',
    body: new Operations\CrmShareCommercialDocumentRequestBody(
        expectedVersion: 803988,
        grantType: Operations\GrantType::User,
        granteeId: '333f3052-8e1c-4fa2-ac45-f3154a36f1bf',
    ),
);

$response = $sdk->crmDocuments->crmShareCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmShareCommercialDocument" method="post" path="/companies/{company}/crm/documents/{document}/shares" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmShareCommercialDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '8f23b0bf-e559-473f-9eed-3cf1bd33a857',
    document: 'f829ef69-7a00-44a8-a94d-c3a0f95ba00a',
    body: new Operations\CrmShareCommercialDocumentRequestBody(
        expectedVersion: 803988,
        grantType: Operations\GrantType::User,
        granteeId: '333f3052-8e1c-4fa2-ac45-f3154a36f1bf',
    ),
);

$response = $sdk->crmDocuments->crmShareCommercialDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\CrmShareCommercialDocumentRequest](../../Models/Operations/CrmShareCommercialDocumentRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\CrmShareCommercialDocumentResponse](../../Models/Operations/CrmShareCommercialDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
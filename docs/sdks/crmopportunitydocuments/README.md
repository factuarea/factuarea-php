# CrmOpportunitydocuments

## Overview

### Available Operations

* [crmConvertOpportunityQuoteToInvoice](#crmconvertopportunityquotetoinvoice) - Convert the quote of an opportunity into an invoice
* [crmCreateOpportunityQuote](#crmcreateopportunityquote) - Create a quote from an opportunity
* [crmGetOpportunityFinancialSummary](#crmgetopportunityfinancialsummary) - Retrieve the financial summary of an opportunity
* [crmLinkOpportunityDocument](#crmlinkopportunitydocument) - Link a document to an opportunity
* [crmListOpportunityDocuments](#crmlistopportunitydocuments) - List the documents of an opportunity
* [crmListOpportunityDocumentCandidates](#crmlistopportunitydocumentcandidates) - Search documents to link
* [crmUnlinkOpportunityDocument](#crmunlinkopportunitydocument) - Unlink a document from an opportunity

## crmConvertOpportunityQuoteToInvoice

Create an invoice from a quote of the opportunity and link it.
- `fiscal_contact_id` is the contact that receives the invoice. It must have the tax data an invoice needs.
- `expected_quote_revision` prevents invoicing a quote that has changed.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConvertOpportunityQuoteToInvoice" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes/{quote}/convert-to-invoice" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmConvertOpportunityQuoteToInvoiceRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '71fa675c-dea3-423c-a49f-8781689c40f9',
    opportunity: '00d45a64-5593-4a1a-ab26-2634526c0da3',
    quote: 'e410145a-28f2-4dfb-bc4d-9385cf21dd12',
    body: new Components\CrmConvertOpportunityQuoteToInvoiceRequest(
        quoteId: 'c029b516-348b-4318-99ef-cfdfbcf64d2c',
        expectedQuoteRevision: 514526,
        fiscalContactId: '7f1a732d-1435-4edf-8be6-ed338f20ce72',
    ),
);

$response = $sdk->crmOpportunitydocuments->crmConvertOpportunityQuoteToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConvertOpportunityQuoteToInvoice" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes/{quote}/convert-to-invoice" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmConvertOpportunityQuoteToInvoiceRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '863b6790-9fe2-40f4-97d1-91259894302c',
    opportunity: '76dd4502-f36e-4258-8901-a85395b17738',
    quote: '214f97e0-7fcf-47b4-b529-10b07a54dd37',
    body: new Components\CrmConvertOpportunityQuoteToInvoiceRequest(
        quoteId: 'c029b516-348b-4318-99ef-cfdfbcf64d2c',
        expectedQuoteRevision: 514526,
        fiscalContactId: '7f1a732d-1435-4edf-8be6-ed338f20ce72',
    ),
);

$response = $sdk->crmOpportunitydocuments->crmConvertOpportunityQuoteToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConvertOpportunityQuoteToInvoice" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes/{quote}/convert-to-invoice" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmConvertOpportunityQuoteToInvoiceRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'acaf73c3-a493-4c34-9b1c-3bfcd560ca6e',
    opportunity: '00573521-5498-4360-beed-d12896825cca',
    quote: '3f39963c-20f9-46f5-a7b2-42036b83fbd3',
    body: new Components\CrmConvertOpportunityQuoteToInvoiceRequest(
        quoteId: 'c029b516-348b-4318-99ef-cfdfbcf64d2c',
        expectedQuoteRevision: 514526,
        fiscalContactId: '7f1a732d-1435-4edf-8be6-ed338f20ce72',
    ),
);

$response = $sdk->crmOpportunitydocuments->crmConvertOpportunityQuoteToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConvertOpportunityQuoteToInvoice" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes/{quote}/convert-to-invoice" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmConvertOpportunityQuoteToInvoiceRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9d4df862-7433-45a6-943d-88dc9e842234',
    opportunity: 'fe15c6dd-c864-4ad6-ad3c-f718eb701ce2',
    quote: 'faecd92e-007b-4c09-adee-19558e9c5b6a',
    body: new Components\CrmConvertOpportunityQuoteToInvoiceRequest(
        quoteId: 'c029b516-348b-4318-99ef-cfdfbcf64d2c',
        expectedQuoteRevision: 514526,
        fiscalContactId: '7f1a732d-1435-4edf-8be6-ed338f20ce72',
    ),
);

$response = $sdk->crmOpportunitydocuments->crmConvertOpportunityQuoteToInvoice(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\CrmConvertOpportunityQuoteToInvoiceRequest](../../Models/Operations/CrmConvertOpportunityQuoteToInvoiceRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\CrmConvertOpportunityQuoteToInvoiceResponse](../../Models/Operations/CrmConvertOpportunityQuoteToInvoiceResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCreateOpportunityQuote

Create a draft quote and link it to the opportunity.
- The quote is not sent. Continue with the quotes endpoints.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateOpportunityQuote" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmCreateOpportunityQuoteRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'b8647045-b7ad-4304-862b-1b1ad15aa413',
    opportunity: 'a5c9d53d-18fa-4bcc-bead-71a7f516fdcc',
    body: new Components\CrmCreateOpportunityQuoteRequest(
        quoteDraft: new Components\QuoteDraft(
            date: LocalDate::parse('2024-10-17'),
            recipient: new Components\CrmCreateOpportunityQuoteRequestRecipient1(
                kind: Components\CrmCreateOpportunityQuoteRequestKind1::Unassigned,
            ),
        ),
    ),
);

$response = $sdk->crmOpportunitydocuments->crmCreateOpportunityQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateOpportunityQuote" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmCreateOpportunityQuoteRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'a5a3f901-386e-47f3-9c6d-9b542b6f2a4f',
    opportunity: '9ce6c63c-8cb7-47b5-92f7-415503fe9add',
    body: new Components\CrmCreateOpportunityQuoteRequest(
        quoteDraft: new Components\QuoteDraft(
            date: LocalDate::parse('2024-10-17'),
            recipient: new Components\CrmCreateOpportunityQuoteRequestRecipient1(
                kind: Components\CrmCreateOpportunityQuoteRequestKind1::Unassigned,
            ),
        ),
    ),
);

$response = $sdk->crmOpportunitydocuments->crmCreateOpportunityQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateOpportunityQuote" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmCreateOpportunityQuoteRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'aeef679a-408f-4ac8-a6f3-c3f214fe9a73',
    opportunity: '094e25ba-86de-4ad1-a1d3-a458290ecaff',
    body: new Components\CrmCreateOpportunityQuoteRequest(
        quoteDraft: new Components\QuoteDraft(
            date: LocalDate::parse('2024-10-17'),
            recipient: new Components\CrmCreateOpportunityQuoteRequestRecipient1(
                kind: Components\CrmCreateOpportunityQuoteRequestKind1::Unassigned,
            ),
        ),
    ),
);

$response = $sdk->crmOpportunitydocuments->crmCreateOpportunityQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateOpportunityQuote" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/quotes" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmCreateOpportunityQuoteRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '5cef4909-57bd-49e6-8903-35cc50e936b1',
    opportunity: '1d82e45e-33cd-469a-b124-4286727f59a2',
    body: new Components\CrmCreateOpportunityQuoteRequest(
        quoteDraft: new Components\QuoteDraft(
            date: LocalDate::parse('2024-10-17'),
            recipient: new Components\CrmCreateOpportunityQuoteRequestRecipient1(
                kind: Components\CrmCreateOpportunityQuoteRequestKind1::Unassigned,
            ),
        ),
    ),
);

$response = $sdk->crmOpportunitydocuments->crmCreateOpportunityQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                  | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                 | [Operations\CrmCreateOpportunityQuoteRequest](../../Models/Operations/CrmCreateOpportunityQuoteRequest.md) | :heavy_check_mark:                                                                                         | The request object to use for the request.                                                                 |

### Response

**[?Operations\CrmCreateOpportunityQuoteResponse](../../Models/Operations/CrmCreateOpportunityQuoteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunityFinancialSummary

Return the expected, quoted, invoiced and collected amounts of an opportunity.
- Each figure is separate and per currency. An amount that cannot be read is `unavailable`, never zero.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityFinancialSummary" method="get" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/financial-summary" example="success" -->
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



$response = $sdk->crmOpportunitydocuments->crmGetOpportunityFinancialSummary(
    company: '2bfa5368-82ef-413c-a062-e1649515eac3',
    opportunity: '7c69e734-fba6-4294-994b-365c696c4555',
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
| `opportunity`                                                                                                                                                                                                                                                                                                                                                                | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the opportunity.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetOpportunityFinancialSummaryResponse](../../Models/Operations/CrmGetOpportunityFinancialSummaryResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmLinkOpportunityDocument

Link an existing document to an opportunity.
- Linking does not change the document: nothing is issued, sent or paid.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmLinkOpportunityDocument" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '5c74239c-5b17-439b-b394-5788d9056e40',
    opportunity: '864c99a7-8f41-47bd-bb0c-52bad5af90db',
    body: new Components\CrmLinkOpportunityDocumentRequest(
        documentType: Components\CrmLinkOpportunityDocumentRequestDocumentType::Contract,
        documentId: '75d59348-6ca4-4305-a7c5-7ed17367efa9',
        isPrimary: false,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmLinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmLinkOpportunityDocument" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '277ba1ba-0c25-4a30-ad37-64d185140f42',
    opportunity: 'f97f9508-7599-4a49-8069-5846c7f1ae33',
    body: new Components\CrmLinkOpportunityDocumentRequest(
        documentType: Components\CrmLinkOpportunityDocumentRequestDocumentType::Contract,
        documentId: '75d59348-6ca4-4305-a7c5-7ed17367efa9',
        isPrimary: false,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmLinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmLinkOpportunityDocument" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '0fdc570b-fffc-4652-bb3d-559b46c11fa6',
    opportunity: 'cf8105e1-d8a9-4eb0-8673-937806dc555a',
    body: new Components\CrmLinkOpportunityDocumentRequest(
        documentType: Components\CrmLinkOpportunityDocumentRequestDocumentType::Contract,
        documentId: '75d59348-6ca4-4305-a7c5-7ed17367efa9',
        isPrimary: false,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmLinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmLinkOpportunityDocument" method="post" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmLinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'a62f8165-fd88-413d-841a-d3391ff0d478',
    opportunity: '35ebeb35-95ad-435a-9617-f4044b828ba8',
    body: new Components\CrmLinkOpportunityDocumentRequest(
        documentType: Components\CrmLinkOpportunityDocumentRequestDocumentType::Contract,
        documentId: '75d59348-6ca4-4305-a7c5-7ed17367efa9',
        isPrimary: false,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmLinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\CrmLinkOpportunityDocumentRequest](../../Models/Operations/CrmLinkOpportunityDocumentRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\CrmLinkOpportunityDocumentResponse](../../Models/Operations/CrmLinkOpportunityDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListOpportunityDocuments

Return the quotes, invoices and recurring invoices linked to an opportunity.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListOpportunityDocuments" method="get" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmListOpportunityDocumentsRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '0ef531c2-1a9c-4ad8-beb0-f321758555e0',
    opportunity: 'fe61518f-f239-46c4-8e65-a919b5825c40',
);

$response = $sdk->crmOpportunitydocuments->crmListOpportunityDocuments(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\CrmListOpportunityDocumentsRequest](../../Models/Operations/CrmListOpportunityDocumentsRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\CrmListOpportunityDocumentsResponse](../../Models/Operations/CrmListOpportunityDocumentsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListOpportunityDocumentCandidates

Return the documents of one type that you can link to an opportunity.
- `search` looks in the number of the document and in the name of its contact. It also accepts the exact UUID of a document.
- `availability: false` explains why that type cannot be linked.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListOpportunityDocumentCandidates" method="get" path="/companies/{company}/crm/opportunities/{opportunity}/documents/candidates" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmListOpportunityDocumentCandidatesRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '13a77dc7-2715-4224-a02b-235032285f3c',
    opportunity: 'a7e345db-c0b9-4995-851f-06ba94b1beb0',
    documentType: Operations\CrmListOpportunityDocumentCandidatesQueryParamDocumentType::Invoice,
);

$response = $sdk->crmOpportunitydocuments->crmListOpportunityDocumentCandidates(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\CrmListOpportunityDocumentCandidatesRequest](../../Models/Operations/CrmListOpportunityDocumentCandidatesRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\CrmListOpportunityDocumentCandidatesResponse](../../Models/Operations/CrmListOpportunityDocumentCandidatesResponse.md)**

### Errors

| Error Type          | Status Code         | Content Type        |
| ------------------- | ------------------- | ------------------- |
| Errors\Error        | 401, 403, 404, 422  | application/json    |
| Errors\Error        | 400, 429            | application/json    |
| Errors\Error        | 500, 503            | application/json    |
| Errors\APIException | 4XX, 5XX            | \*/\*               |

## crmUnlinkOpportunityDocument

Remove the link between a document and an opportunity. The document is kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUnlinkOpportunityDocument" method="delete" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents/{link}" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmUnlinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '47aaed24-81e0-473a-a39e-c3f8be15ba86',
    opportunity: '6f505051-d3d4-4ad3-a26c-eb21db7d59a3',
    link: '3e14be2c-5c7e-4055-a901-4f5c98551493',
    body: new Components\CrmUnlinkOpportunityDocumentRequest(
        expectedVersion: 416165,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmUnlinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUnlinkOpportunityDocument" method="delete" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents/{link}" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmUnlinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '3daf32fe-0de9-42ec-bdda-9f61a4bd3d62',
    opportunity: '0127f04d-079e-496a-9abe-f9be1ef8ba96',
    link: '98193372-14aa-4f1d-87b8-99cf25ef8bfa',
    body: new Components\CrmUnlinkOpportunityDocumentRequest(
        expectedVersion: 416165,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmUnlinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUnlinkOpportunityDocument" method="delete" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents/{link}" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmUnlinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'fe42180e-dacc-4ee3-ba00-500e51a1ac22',
    opportunity: 'da86f1df-9167-4553-888f-1fc00c5458d9',
    link: '2cdf5476-7999-43e0-b5c2-9deb1f60ca73',
    body: new Components\CrmUnlinkOpportunityDocumentRequest(
        expectedVersion: 416165,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmUnlinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUnlinkOpportunityDocument" method="delete" path="/companies/{company}/crm/opportunitydocuments/{opportunity}/documents/{link}" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\CrmUnlinkOpportunityDocumentRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '2b796bff-937f-40d8-abeb-c2f418787853',
    opportunity: '1636a7d8-a6f2-4154-9dde-ed82e5641a40',
    link: '825a8b70-471d-462a-adde-f830452da48b',
    body: new Components\CrmUnlinkOpportunityDocumentRequest(
        expectedVersion: 416165,
    ),
);

$response = $sdk->crmOpportunitydocuments->crmUnlinkOpportunityDocument(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                        | Type                                                                                                             | Required                                                                                                         | Description                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                       | [Operations\CrmUnlinkOpportunityDocumentRequest](../../Models/Operations/CrmUnlinkOpportunityDocumentRequest.md) | :heavy_check_mark:                                                                                               | The request object to use for the request.                                                                       |

### Response

**[?Operations\CrmUnlinkOpportunityDocumentResponse](../../Models/Operations/CrmUnlinkOpportunityDocumentResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\Error                 | 503                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
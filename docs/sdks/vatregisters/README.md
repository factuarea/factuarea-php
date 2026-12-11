# VatRegisters

## Overview

### Available Operations

* [publicApiV1VatRegistersExport](#publicapiv1vatregistersexport) - Export the VAT registers
* [publicApiV1VatRegistersSummary](#publicapiv1vatregisterssummary) - Retrieve a VAT register summary

## publicApiV1VatRegistersExport

Export the VAT registers in the official AEAT format and stream the file back as an attachment.
- Always accumulated: from 1 January to the end of `quarter`, or the whole year without it.
- With `xlsx` (default) the workbook holds all three sheets (`EXPEDIDAS`, `RECIBIDAS`, `BIENES-INVERSIÓN`, omitted when empty) and `book` is only validated; `csv` exports just that book.
- The cap counts the rows of all sheets: 422 `export_limit_exceeded`; no rows at all: 422 `insufficient_data_for_report`.
- An issued invoice without recipient identification: 422 `vat_register_entry_incomplete`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.vat_registers.export" method="post" path="/companies/{company}/vat-registers/{book}/export" example="factuarea_version_invalid_format" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1VatRegistersExportRequest(
    company: '2ffae903-06da-42ac-ba4f-897263375cff',
    book: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ExportVatRegisterV1Request(
        year: 875421,
    ),
);

$response = $sdk->vatRegisters->publicApiV1VatRegistersExport(
    request: $request
);

if ($response->twoHundredApplicationVndOpenxmlformatsOfficedocumentSpreadsheetmlSheetBytes !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.vat_registers.export" method="post" path="/companies/{company}/vat-registers/{book}/export" example="missing_api_key" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1VatRegistersExportRequest(
    company: '283775ea-c9e0-479b-bc74-b674f6db6965',
    book: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ExportVatRegisterV1Request(
        year: 875421,
    ),
);

$response = $sdk->vatRegisters->publicApiV1VatRegistersExport(
    request: $request
);

if ($response->twoHundredApplicationVndOpenxmlformatsOfficedocumentSpreadsheetmlSheetBytes !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.vat_registers.export" method="post" path="/companies/{company}/vat-registers/{book}/export" example="retired_active_profile_header" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1VatRegistersExportRequest(
    company: '283775ea-c9e0-479b-bc74-b674f6db6965',
    book: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ExportVatRegisterV1Request(
        year: 875421,
    ),
);

$response = $sdk->vatRegisters->publicApiV1VatRegistersExport(
    request: $request
);

if ($response->twoHundredApplicationVndOpenxmlformatsOfficedocumentSpreadsheetmlSheetBytes !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.vat_registers.export" method="post" path="/companies/{company}/vat-registers/{book}/export" example="unsupported_api_version" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1VatRegistersExportRequest(
    company: '38cea14e-3f09-4371-b936-4c3d3d1203fa',
    book: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ExportVatRegisterV1Request(
        year: 875421,
    ),
);

$response = $sdk->vatRegisters->publicApiV1VatRegistersExport(
    request: $request
);

if ($response->twoHundredApplicationVndOpenxmlformatsOfficedocumentSpreadsheetmlSheetBytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\PublicApiV1VatRegistersExportRequest](../../Models/Operations/PublicApiV1VatRegistersExportRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\PublicApiV1VatRegistersExportResponse](../../Models/Operations/PublicApiV1VatRegistersExportResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1VatRegistersSummary

Summarise one VAT register book (`issued`, `received` or `investment_goods`) for a period: counts, base, tax and deductible totals, and the warnings of the book, without the rows.
- `year` is required; without `quarter` it covers the whole year, and `accumulated=true` runs from 1 January to the end of that quarter.
- The summary of a quarter is not the export file: the file is always accumulated from 1 January.
- A period without invoices is a 200 with zero totals. An unknown `book` is 422 `parameter_invalid_value` (`vat_register_book_invalid`).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.vat_registers.summary" method="get" path="/companies/{company}/vat-registers/{book}/summary" example="success" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1VatRegistersSummaryRequest(
    company: 'bfaa03bd-5549-43b5-b961-f5789b7b3c0e',
    book: '<value>',
    year: 801941,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->vatRegisters->publicApiV1VatRegistersSummary(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                            | Type                                                                                                                 | Required                                                                                                             | Description                                                                                                          |
| -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                           | [Operations\PublicApiV1VatRegistersSummaryRequest](../../Models/Operations/PublicApiV1VatRegistersSummaryRequest.md) | :heavy_check_mark:                                                                                                   | The request object to use for the request.                                                                           |

### Response

**[?Operations\PublicApiV1VatRegistersSummaryResponse](../../Models/Operations/PublicApiV1VatRegistersSummaryResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
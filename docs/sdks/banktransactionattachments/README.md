# BankTransactionAttachments

## Overview

### Available Operations

* [publicApiV1BankTransactionAttachmentsDelete](#publicapiv1banktransactionattachmentsdelete) - Delete an attachment of a bank movement
* [publicApiV1BankTransactionAttachmentsDownload](#publicapiv1banktransactionattachmentsdownload) - Download an attachment of a bank movement
* [publicApiV1BankTransactionAttachmentsList](#publicapiv1banktransactionattachmentslist) - List the attachments of a bank movement
* [publicApiV1BankTransactionAttachmentsUpload](#publicapiv1banktransactionattachmentsupload) - Upload an attachment to a bank movement

## publicApiV1BankTransactionAttachmentsDelete

Delete an attachment and its stored file. IRREVERSIBLE, so an `Idempotency-Key` is required; responds 204 without a body.
- An attachment or movement of another company answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.delete" method="delete" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments/{bank_transaction_attachment}" -->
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

$request = new Operations\PublicApiV1BankTransactionAttachmentsDeleteRequest(
    company: '592d19a1-0074-4ba5-92bc-d9cf8d501380',
    bankTransaction: '5e8bbcb9-f1b9-4921-b8ba-4b3822872f34',
    bankTransactionAttachment: '0e6affec-ec50-4708-a054-7d21d83f4389',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsDelete(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1BankTransactionAttachmentsDeleteRequest](../../Models/Operations/PublicApiV1BankTransactionAttachmentsDeleteRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1BankTransactionAttachmentsDeleteResponse](../../Models/Operations/PublicApiV1BankTransactionAttachmentsDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionAttachmentsDownload

Download the file of an attachment exactly as it was stored. The response is the file, with the content type decided when it was uploaded (`application/pdf`, `image/jpeg`, `image/png`, `image/webp` or `application/xml`) and `Content-Disposition: attachment`.
- An attachment or movement of another company answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.download" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments/{bank_transaction_attachment}" -->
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



$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsDownload(
    company: 'c51e6c18-4ce0-4a10-a21d-1a5361a25ab7',
    bankTransaction: '3abaf317-4e06-45b8-8cce-9fa4815d5235',
    bankTransactionAttachment: '545df8f0-056f-4b16-b0ea-8df4d81cc650',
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
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `bankTransactionAttachment`                                                                                                                                                                                                                                                                                                                                                  | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank movement attachment.                                                                                                                                                                                                                                                                                                                 |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankTransactionAttachmentsDownloadResponse](../../Models/Operations/PublicApiV1BankTransactionAttachmentsDownloadResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1BankTransactionAttachmentsList

List the receipts and supporting files of a movement, as a flat list under `{ "data": [ … ] }`. There is no pagination: `has_more` is always `false`.
- Only metadata comes back; download each file with its own operation.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.list" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments" example="success" -->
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



$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsList(
    company: 'de802193-8912-4793-b8b1-afd4fb2d8d55',
    bankTransaction: '8975d55d-7b38-4729-8c07-4d9a23525cd3',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankTransactionAttachmentsListResponse](../../Models/Operations/PublicApiV1BankTransactionAttachmentsListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1BankTransactionAttachmentsUpload

Attach a receipt or supporting file to a movement.
- Send `multipart/form-data` with `file`: PDF, JPEG, PNG, WebP or XML, up to 10 MB. The type is decided by the content of the file, never by its name or extension.
- Responds 201 with the attachment and no `Location` header: an attachment has no read of its own, only its download.
- The storage quota of the plan answers 402 `storage_quota_exceeded`; an invalid file, 422 `invalid_bank_attachment`.
- Returns 422 `malware_detected` if the security scan rejects the file.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.upload" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1BankTransactionAttachmentsUploadRequest(
    company: '646cfdb3-b6fa-4483-ad44-92596998b850',
    bankTransaction: '0bf1246b-49db-4cbf-ae73-5ad01ffbebe7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadBankTransactionAttachmentRequest(
        file: new Components\UploadBankTransactionAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.upload" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1BankTransactionAttachmentsUploadRequest(
    company: 'a39f66c2-c63a-4e30-82c5-76816e103f0a',
    bankTransaction: '39de4bc6-20d2-49a3-aeff-9a7421bb7bdc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadBankTransactionAttachmentRequest(
        file: new Components\UploadBankTransactionAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.upload" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionAttachmentsUploadRequest(
    company: 'b0310ebd-0cef-494a-b13c-5febb72c6866',
    bankTransaction: '27b6691a-4af0-44ad-9cc4-29617bfc87d0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadBankTransactionAttachmentRequest(
        file: new Components\UploadBankTransactionAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transaction_attachments.upload" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/attachments" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1BankTransactionAttachmentsUploadRequest(
    company: '39d5ca8c-9b31-42bb-ab37-6c9d73339a88',
    bankTransaction: '296a2859-01fd-4448-9318-d9d7ada9361e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UploadBankTransactionAttachmentRequest(
        file: new Components\UploadBankTransactionAttachmentRequestFile(
            fileName: 'example.file',
            content: file_get_contents('example.file');,
        ),
    ),
);

$response = $sdk->bankTransactionAttachments->publicApiV1BankTransactionAttachmentsUpload(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1BankTransactionAttachmentsUploadRequest](../../Models/Operations/PublicApiV1BankTransactionAttachmentsUploadRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1BankTransactionAttachmentsUploadResponse](../../Models/Operations/PublicApiV1BankTransactionAttachmentsUploadResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 402, 403, 404, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
# BankReconciliations

## Overview

### Available Operations

* [publicApiV1BankReconciliationsPreview](#publicapiv1bankreconciliationspreview) - Preview a bank reconciliation

## publicApiV1BankReconciliationsPreview

Preview what a reconciliation would write, WITHOUT writing anything. It is a POST because the allocations do not fit in a URL: it only reads and needs the read scope.
- The body is the one of reconciling plus `bank_transaction_id`, and it rejects with the same codes.
- Responds 200 with the plan per allocation, what is left to allocate, the resulting status and, with the commission option, the expense that would be created. It has no `id`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_reconciliations.preview" method="post" path="/companies/{company}/bank-reconciliations/preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\PreviewBankReconciliationRequest(
    bankTransactionId: 'e68ddd42-3a56-4b20-b141-1022c2a662f3',
    allocations: [
        new Components\PreviewBankReconciliationRequestAllocation(
            destination: new Components\PreviewBankReconciliationRequestDestination(
                type: Components\PreviewBankReconciliationRequestType::PaymentReturn,
                id: 'b7a0dd46-bbc7-4923-8c79-5bd779134e36',
            ),
            amount: '101.38',
        ),
    ],
    paymentDate: LocalDate::parse('2025-02-17'),
);

$response = $sdk->bankReconciliations->publicApiV1BankReconciliationsPreview(
    company: 'b446b0b0-eec5-471b-92d4-992d384c58f6',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_reconciliations.preview" method="post" path="/companies/{company}/bank-reconciliations/preview" example="retired_active_profile_header" -->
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

$body = new Components\PreviewBankReconciliationRequest(
    bankTransactionId: 'e68ddd42-3a56-4b20-b141-1022c2a662f3',
    allocations: [
        new Components\PreviewBankReconciliationRequestAllocation(
            destination: new Components\PreviewBankReconciliationRequestDestination(
                type: Components\PreviewBankReconciliationRequestType::PaymentReturn,
                id: 'b7a0dd46-bbc7-4923-8c79-5bd779134e36',
            ),
            amount: '101.38',
        ),
    ],
    paymentDate: LocalDate::parse('2025-02-17'),
);

$response = $sdk->bankReconciliations->publicApiV1BankReconciliationsPreview(
    company: '2ffdeeb6-fd05-4d7a-bdbe-3cd164b74ee8',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_reconciliations.preview" method="post" path="/companies/{company}/bank-reconciliations/preview" example="success" -->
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

$body = new Components\PreviewBankReconciliationRequest(
    bankTransactionId: 'e68ddd42-3a56-4b20-b141-1022c2a662f3',
    allocations: [
        new Components\PreviewBankReconciliationRequestAllocation(
            destination: new Components\PreviewBankReconciliationRequestDestination(
                type: Components\PreviewBankReconciliationRequestType::PaymentReturn,
                id: 'b7a0dd46-bbc7-4923-8c79-5bd779134e36',
            ),
            amount: '101.38',
        ),
    ],
    paymentDate: LocalDate::parse('2025-02-17'),
);

$response = $sdk->bankReconciliations->publicApiV1BankReconciliationsPreview(
    company: '274f55cf-99a1-4ca8-a4bc-6e747b1a4423',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_reconciliations.preview" method="post" path="/companies/{company}/bank-reconciliations/preview" example="unsupported_api_version" -->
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

$body = new Components\PreviewBankReconciliationRequest(
    bankTransactionId: 'e68ddd42-3a56-4b20-b141-1022c2a662f3',
    allocations: [
        new Components\PreviewBankReconciliationRequestAllocation(
            destination: new Components\PreviewBankReconciliationRequestDestination(
                type: Components\PreviewBankReconciliationRequestType::PaymentReturn,
                id: 'b7a0dd46-bbc7-4923-8c79-5bd779134e36',
            ),
            amount: '101.38',
        ),
    ],
    paymentDate: LocalDate::parse('2025-02-17'),
);

$response = $sdk->bankReconciliations->publicApiV1BankReconciliationsPreview(
    company: '19c405d2-cfa8-4b5d-8b18-1e6e9940de49',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\PreviewBankReconciliationRequest](../../Models/Components/PreviewBankReconciliationRequest.md)                                                                                                                                                                                                                                                                   | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankReconciliationsPreviewResponse](../../Models/Operations/PublicApiV1BankReconciliationsPreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
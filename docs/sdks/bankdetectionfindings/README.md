# BankDetectionFindings

## Overview

### Available Operations

* [publicApiV1BankDetectionFindingsConfirm](#publicapiv1bankdetectionfindingsconfirm) - Confirm a bank detection finding
* [publicApiV1BankDetectionFindingsDismiss](#publicapiv1bankdetectionfindingsdismiss) - Dismiss a bank detection finding
* [publicApiV1BankDetectionFindingsList](#publicapiv1bankdetectionfindingslist) - List bank detection findings
* [publicApiV1BankDetectionFindingsShow](#publicapiv1bankdetectionfindingsshow) - Retrieve a bank detection finding

## publicApiV1BankDetectionFindingsConfirm

Confirm a finding: run its proposed action (link the transfer, group the settlement, create the expense, record the tax payment…). IRREVERSIBLE (`Idempotency-Key`). The body only carries the confirmations and the `overrides`.
- Some actions need a second scope (403 `insufficient_scope`): `purchase_invoices:write` for an expense, a POS settlement or a loan installment, `tax_reports:write` for a tax payment.
- That section must be in the plan and open to the person who created the key (403).
- Responds 200 with the finding. Requires the `bank_transactions:write` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.confirm" method="post" path="/companies/{company}/bank-detection-findings/{finding}/confirm" example="success" -->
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

$request = new Operations\PublicApiV1BankDetectionFindingsConfirmRequest(
    company: 'bde2a86f-1596-4654-96a8-c628515b7762',
    finding: '05270ef3-5737-4185-9a7d-1337c1e4c9c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsConfirm(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\PublicApiV1BankDetectionFindingsConfirmRequest](../../Models/Operations/PublicApiV1BankDetectionFindingsConfirmRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\PublicApiV1BankDetectionFindingsConfirmResponse](../../Models/Operations/PublicApiV1BankDetectionFindingsConfirmResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1BankDetectionFindingsDismiss

Dismiss a finding: the detector will not propose it again and nothing is created. Dismissing the twin finding of a transfer dismisses both. Nothing irreversible is written, so no `Idempotency-Key` is required.
- A finding already dismissed answers 200 and changes nothing; a confirmed or informational one answers 422 `bank_detection_finding_not_confirmable`.
- Responds 200 with the finding. Requires the `bank_transactions:write` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.dismiss" method="post" path="/companies/{company}/bank-detection-findings/{finding}/dismiss" example="success" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsDismiss(
    company: '28ec9fb2-2849-4562-bb11-afa7a1a060c7',
    finding: '003d6902-6b7d-42e1-9d6f-1abdfd563c6a',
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
| `finding`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the bank detection finding.                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1BankDetectionFindingsDismissResponse](../../Models/Operations/PublicApiV1BankDetectionFindingsDismissResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankDetectionFindingsList

List what the detectors recognized in the bank movements of the company (own-account transfers, card and POS settlements, tax charges, payroll, loan installments, bank fees…), the most recent first, with `limit` (1 to 100, default 25) and `starting_after`.
- Filter by `kind`, `status`, `account_id`, `transaction_id`, `transaction_ids`, `anchor` and `min_confidence`; `include_summary=true` adds `summary` with the open findings and their breakdown by kind.
- Requires the `bank_transactions:read` scope.

### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.list" method="get" path="/companies/{company}/bank-detection-findings" example="success" -->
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

$request = new Operations\PublicApiV1BankDetectionFindingsListRequest(
    company: '4e0be42e-7f4f-4d85-9456-1bd9d87fcc10',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsList(
    request: $request
);

if ($response->bankDetectionFindingList !== null) {
    // handle response
}
```
### Example Usage: with_summary

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.list" method="get" path="/companies/{company}/bank-detection-findings" example="with_summary" -->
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

$request = new Operations\PublicApiV1BankDetectionFindingsListRequest(
    company: '908eec2a-67e8-4e9e-8441-db5657acdfe3',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsList(
    request: $request
);

if ($response->bankDetectionFindingList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1BankDetectionFindingsListRequest](../../Models/Operations/PublicApiV1BankDetectionFindingsListRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1BankDetectionFindingsListResponse](../../Models/Operations/PublicApiV1BankDetectionFindingsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankDetectionFindingsShow

Retrieve one finding by its `id`: its kind, status, detector, confidence, explanation, the action a confirmation would run, the evidence that supports it (amounts as decimal strings, never a full IBAN or phone) and the warnings.
- A finding of another company answers 404 `bank_detection_finding_not_found`.
- Requires the `bank_transactions:read` scope.

### Example Usage: bank_fee

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="bank_fee" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: 'e8f4703d-7941-427c-aaab-2e0cf62e25b0',
    finding: 'ae843e7f-e5bf-4036-9fe7-0f7b87bec50d',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: historical

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="historical" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '1dd6f8d8-af9c-46eb-9425-67b0f9a8aad8',
    finding: 'cfd1fa6e-50fa-4965-97f6-debcff8fdbd3',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: loan_installment

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="loan_installment" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '14086994-f753-40a7-b860-c180e4c49b4a',
    finding: '6f715d27-b31c-48bc-84f4-42ba88b8951e',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: payroll

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="payroll" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '0aa18d12-a021-4a7f-a1ce-6287c2d5daa4',
    finding: 'adadc894-bba0-42ce-823c-a733e357f50b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: pos_settlement

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="pos_settlement" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: 'ce580ec9-5cc9-4602-be2b-182db8f23f86',
    finding: '72d07d1f-79ad-4adb-9ea6-11d17a517d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: social_security

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="social_security" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '29fca3e4-5874-46e6-96fb-431d0dc2eb3d',
    finding: '3badb068-0e58-4c9c-be51-da69370ae64e',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="success" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '2a7c29ea-da86-4c4b-a036-2e4c4d85d66b',
    finding: '9912948d-8b3b-4275-be25-9c3ed373fa15',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: tax_charge

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_detection_findings.show" method="get" path="/companies/{company}/bank-detection-findings/{finding}" example="tax_charge" -->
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



$response = $sdk->bankDetectionFindings->publicApiV1BankDetectionFindingsShow(
    company: '780eedd4-096b-4ea3-bdc1-f6fb39c43068',
    finding: 'a8a266ef-2c67-472c-b8ab-a9fad0b304b6',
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
| `finding`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank detection finding.                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankDetectionFindingsShowResponse](../../Models/Operations/PublicApiV1BankDetectionFindingsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
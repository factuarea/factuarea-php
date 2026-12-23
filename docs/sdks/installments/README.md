# BankLoans.Installments

## Overview

### Available Operations

* [publicApiV1BankLoansInstallmentsList](#publicapiv1bankloansinstallmentslist) - List the installments of a bank loan
* [publicApiV1BankLoansInstallmentsUpdate](#publicapiv1bankloansinstallmentsupdate) - Update an installment of a bank loan

## publicApiV1BankLoansInstallmentsList

List the installments of a loan in order. `limit` goes from 1 to 600 and defaults to 600, so a whole schedule comes in one page; `starting_after` pages forward. Filter by `status`, `kind` and `number_from`.
- The response carries `counts` at its root (installments by status).
- Requires the `bank_transactions:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_loans.installments.list" method="get" path="/companies/{company}/bank-loans/{loan}/installments" example="success" -->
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

$request = new Operations\PublicApiV1BankLoansInstallmentsListRequest(
    company: 'ea639c67-6ba4-4cd7-97d3-0bc48236217a',
    loan: 'd6a748bf-871e-462f-8de6-e47ccd1f71c5',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankLoans->installments->publicApiV1BankLoansInstallmentsList(
    request: $request
);

if ($response->bankLoanInstallmentList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1BankLoansInstallmentsListRequest](../../Models/Operations/PublicApiV1BankLoansInstallmentsListRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1BankLoansInstallmentsListResponse](../../Models/Operations/PublicApiV1BankLoansInstallmentsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankLoansInstallmentsUpdate

Edit one pending installment: `kind` (`regular`, `atypical` or `grace`), the `amount` of an atypical one and its parts, or its `due_date` between the neighbouring due dates. An installment already matched answers 422 `bank_loan_installment_locked`.
- An installment of another loan answers 404 `bank_loan_installment_not_found`.
- Responds 200 with the installment. Requires the `bank_transactions:write` scope.

### Example Usage: regular

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_loans.installments.update" method="patch" path="/companies/{company}/bank-loans/{loan}/installments/{installment}" example="regular" -->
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

$request = new Operations\PublicApiV1BankLoansInstallmentsUpdateRequest(
    company: 'dce39f2e-de9d-478b-ac2d-5e8e20ec9067',
    loan: 'f27e264e-7d7c-45d4-8c39-c37d3df515fc',
    installment: '7e9e65f6-141d-443b-bd58-f5c2fbaf5225',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankLoans->installments->publicApiV1BankLoansInstallmentsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_loans.installments.update" method="patch" path="/companies/{company}/bank-loans/{loan}/installments/{installment}" example="success" -->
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

$request = new Operations\PublicApiV1BankLoansInstallmentsUpdateRequest(
    company: '26a4fc6d-c056-45cf-ab09-72972a71e944',
    loan: '305cb2d7-5720-4f91-be40-b581a42aa4c0',
    installment: 'e5809b19-3771-41ad-868a-3e4386cc80f1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankLoans->installments->publicApiV1BankLoansInstallmentsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1BankLoansInstallmentsUpdateRequest](../../Models/Operations/PublicApiV1BankLoansInstallmentsUpdateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1BankLoansInstallmentsUpdateResponse](../../Models/Operations/PublicApiV1BankLoansInstallmentsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
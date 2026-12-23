# BankTransactions

## Overview

### Available Operations

* [publicApiV1BankTransactionsCategorize](#publicapiv1banktransactionscategorize) - Categorize a bank movement
* [publicApiV1BankTransactionsCreateExpense](#publicapiv1banktransactionscreateexpense) - Create the expense of a bank movement
* [publicApiV1BankTransactionsCreateManual](#publicapiv1banktransactionscreatemanual) - Create a manual bank movement
* [publicApiV1BankTransactionsList](#publicapiv1banktransactionslist) - List bank movements
* [publicApiV1BankTransactionsDeleteManual](#publicapiv1banktransactionsdeletemanual) - Delete a manual bank movement
* [publicApiV1BankTransactionsShow](#publicapiv1banktransactionsshow) - Retrieve a bank movement
* [publicApiV1BankTransactionsUpdate](#publicapiv1banktransactionsupdate) - Update a bank movement
* [publicApiV1BankTransactionsReconciliationSuggestionsDismiss](#publicapiv1banktransactionsreconciliationsuggestionsdismiss) - Dismiss a reconciliation suggestion
* [publicApiV1BankTransactionsExport](#publicapiv1banktransactionsexport) - Export bank movements
* [publicApiV1BankTransactionsSuggestions](#publicapiv1banktransactionssuggestions) - List the suggestions of a bank movement
* [publicApiV1BankTransactionsIgnore](#publicapiv1banktransactionsignore) - Ignore a bank movement
* [publicApiV1BankTransactionsReconciliationSuggestions](#publicapiv1banktransactionsreconciliationsuggestions) - List the reconciliation suggestions of a bank movement
* [publicApiV1BankTransactionsAllocations](#publicapiv1banktransactionsallocations) - List the allocations of a bank movement
* [publicApiV1BankTransactionsReconcile](#publicapiv1banktransactionsreconcile) - Reconcile a bank movement
* [publicApiV1BankTransactionsRestore](#publicapiv1banktransactionsrestore) - Restore an ignored bank movement
* [publicApiV1BankTransactionsSplit](#publicapiv1banktransactionssplit) - Split a bank movement
* [publicApiV1BankTransactionsSuggestCategories](#publicapiv1banktransactionssuggestcategories) - Suggest categories for bank movements with AI
* [publicApiV1BankTransactionsUnreconcile](#publicapiv1banktransactionsunreconcile) - Undo the reconciliation of a bank movement

## publicApiV1BankTransactionsCategorize

Set the expense category of a movement by hand (`category_id`). It is classified by `user`, overriding what a rule or the AI did, and `bank_transaction.categorized` is emitted.
- An archived, unknown or foreign category answers the same 422 `bank_category_not_allowed` on `category_id`.
- Responds 200 with the movement. Requires the `bank_transactions:write` scope.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.categorize" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/categorize" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1BankTransactionsCategorizeRequest(
    company: '9ca25fa1-853c-4311-8442-65d48d99c331',
    bankTransaction: 'ee952d19-2e24-4f6c-b075-b391afe12be4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CategorizeBankTransactionRequest(
        categoryId: '242e2cfa-a86d-41dd-963f-e490fc83d408',
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCategorize(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.categorize" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/categorize" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1BankTransactionsCategorizeRequest(
    company: 'b4f5d822-3bb6-46c8-b6ea-8ec72db616fa',
    bankTransaction: '96583306-1d94-4734-a9ce-4a0bc3f2f723',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CategorizeBankTransactionRequest(
        categoryId: '242e2cfa-a86d-41dd-963f-e490fc83d408',
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCategorize(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.categorize" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/categorize" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsCategorizeRequest(
    company: '51d66eb1-53d5-4472-ad9e-da73211838c7',
    bankTransaction: 'e87971a9-d3c4-4e06-a726-0bbeeab427fe',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CategorizeBankTransactionRequest(
        categoryId: '242e2cfa-a86d-41dd-963f-e490fc83d408',
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCategorize(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.categorize" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/categorize" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1BankTransactionsCategorizeRequest(
    company: 'ae16f85e-ee73-44d0-b728-c2710253e625',
    bankTransaction: '3b3836f8-d857-40ce-9ec1-a53868e66139',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CategorizeBankTransactionRequest(
        categoryId: '242e2cfa-a86d-41dd-963f-e490fc83d408',
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCategorize(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\PublicApiV1BankTransactionsCategorizeRequest](../../Models/Operations/PublicApiV1BankTransactionsCategorizeRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\PublicApiV1BankTransactionsCategorizeResponse](../../Models/Operations/PublicApiV1BankTransactionsCategorizeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsCreateExpense

Create, pay and reconcile the expense of a debit movement. IRREVERSIBLE (`Idempotency-Key`). Scopes `bank_transactions:write` and `purchase_invoices:write`.
- `tax_treatment` is required; send `supplier_id`, or `create_supplier` with `counterparty_tax_id` and `counterparty_name` (needs `contacts:write`).
- Filed quarter or probable duplicate: 422; resend with `confirm_filed_period` or `confirm_probable_expense`, same key.
- 422 `bank_movement_not_booked` until the bank books it; `bank_expense_not_reconciled` if its expense exists but was unreconciled.
- Responds 201 with a `Location` header.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: 'ec97b23f-fbb9-4c69-8fa1-1a329cfdfc36',
    bankTransaction: '3a8ed184-8ba2-43b6-b1f3-e09a0559fd6c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::Exempt,
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: new_supplier

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="new_supplier" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: '021c301d-bf52-4274-a5af-c8eac81adc77',
    bankTransaction: '684e6664-f4b4-44ff-aae7-dd1f4a77fd7d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::WithVat,
        base: '350.00',
        vatRate: '21',
        vatAmount: '73.50',
        expenseCategoryId: '0193f1a0-b801-7b41-8d06-9a1e2f3c5101',
        createSupplier: true,
        counterpartyName: 'Reformas y Obras Delta SL',
        counterpartyTaxId: 'B12345678',
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: 'a25fe7be-bb7c-4580-b940-b3ba6d8b562a',
    bankTransaction: '3cf484fa-1083-4af5-9fdf-8145660a39a3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::Exempt,
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: 'c412f125-5c39-48ad-87ba-8ff93de1726a',
    bankTransaction: '8b02424e-e852-4f24-9c02-332e846b7f46',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::Exempt,
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: '5615059f-5af6-4166-957b-9be89e4c868b',
    bankTransaction: '6c64a89b-3e7c-4fe3-89f7-05776e2bd5e3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::Exempt,
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: with_vat_and_confirmations

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_expense" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/create-expense" example="with_vat_and_confirmations" -->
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

$request = new Operations\PublicApiV1BankTransactionsCreateExpenseRequest(
    company: 'a1a27da4-2cf9-4349-b210-853cb9ded320',
    bankTransaction: 'bd6081f8-e9cf-4f3e-b334-0120a7f362fd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateExpenseFromBankTransactionRequest(
        taxTreatment: Components\CreateExpenseFromBankTransactionRequestTaxTreatment::WithVat,
        base: '100.00',
        vatRate: '21',
        vatAmount: '21.00',
        expenseCategoryId: '0193f1a0-b801-7b41-8d06-9a1e2f3c5101',
        supplierId: '0193f1a0-f501-7b41-8d06-9a1e2f3c6501',
        description: 'Material de oficina',
        confirmProbableExpense: true,
        confirmFiledPeriod: true,
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateExpense(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1BankTransactionsCreateExpenseRequest](../../Models/Operations/PublicApiV1BankTransactionsCreateExpenseRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1BankTransactionsCreateExpenseResponse](../../Models/Operations/PublicApiV1BankTransactionsCreateExpenseResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1BankTransactionsCreateManual

Enter a movement by hand in a cash account.
- Required: `bank_account_id` (an active cash account), `operation_date`, `amount` (a signed decimal string, never zero) and `description`. The value date is always the operation date: a `value_date` in the body is ignored.
- `category_id` is an ACTIVE expense category of the company and is only accepted with a negative amount.
- A movement that does not meet those rules answers 422 `manual_movement_not_allowed`. Responds 201 with the movement and a `Location` header.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_manual" method="post" path="/companies/{company}/bank-transactions" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateManualBankTransactionRequest(
    bankAccountId: 'eac9faee-79ab-424a-aa69-99d421f825df',
    operationDate: LocalDate::parse('2026-01-11'),
    amount: '760.40',
    description: 'microblog captain now broadly starch times extra-large',
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateManual(
    company: 'd6b53a54-8d6b-47a5-b26a-50edf362d5cf',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_manual" method="post" path="/companies/{company}/bank-transactions" example="retired_active_profile_header" -->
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

$body = new Components\CreateManualBankTransactionRequest(
    bankAccountId: 'eac9faee-79ab-424a-aa69-99d421f825df',
    operationDate: LocalDate::parse('2026-01-11'),
    amount: '760.40',
    description: 'microblog captain now broadly starch times extra-large',
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateManual(
    company: '40372c29-40a8-4a5f-bda4-517b2ba53264',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_manual" method="post" path="/companies/{company}/bank-transactions" example="success" -->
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

$body = new Components\CreateManualBankTransactionRequest(
    bankAccountId: 'eac9faee-79ab-424a-aa69-99d421f825df',
    operationDate: LocalDate::parse('2026-01-11'),
    amount: '760.40',
    description: 'microblog captain now broadly starch times extra-large',
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateManual(
    company: '438df1dd-7159-4edc-a1c3-a1c8f91546f8',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.create_manual" method="post" path="/companies/{company}/bank-transactions" example="unsupported_api_version" -->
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

$body = new Components\CreateManualBankTransactionRequest(
    bankAccountId: 'eac9faee-79ab-424a-aa69-99d421f825df',
    operationDate: LocalDate::parse('2026-01-11'),
    amount: '760.40',
    description: 'microblog captain now broadly starch times extra-large',
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsCreateManual(
    company: 'd970eedd-5bc2-4fc5-accc-d692d94dcc3c',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateManualBankTransactionRequest](../../Models/Components/CreateManualBankTransactionRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                              | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1BankTransactionsCreateManualResponse](../../Models/Operations/PublicApiV1BankTransactionsCreateManualResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsList

List the movements of the bank ledger of the company with cursor-based pagination, newest first by default.
- Filters: `bank_account_id`, `bank_statement_id`, `status` (comma-separated), `booking_status`, `source`, `direction` (`credit` or `debit`), `amount_min` and `amount_max` (signed decimal strings), `date_from`, `date_to`, `q` (free text) and `tag`.
- `sort`: `-operation_date` (default), `operation_date`, `-amount` or `amount`. Forward pagination only: `limit` and `starting_after`.
- Rows carry no `notes`, `splits` (retrieve one movement for them) or balance after the movement.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.list" method="get" path="/companies/{company}/bank-transactions" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsListRequest(
    company: '1200a6f1-fceb-49d5-a1e8-d650a06be102',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                              | Type                                                                                                                   | Required                                                                                                               | Description                                                                                                            |
| ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                             | [Operations\PublicApiV1BankTransactionsListRequest](../../Models/Operations/PublicApiV1BankTransactionsListRequest.md) | :heavy_check_mark:                                                                                                     | The request object to use for the request.                                                                             |

### Response

**[?Operations\PublicApiV1BankTransactionsListResponse](../../Models/Operations/PublicApiV1BankTransactionsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsDeleteManual

Delete a movement entered by hand, with its parts and the files of its attachments. IRREVERSIBLE, so an `Idempotency-Key` is required; responds 204 without a body.
- Only a manual movement that is still pending can be deleted: one that comes from a statement or from a bank connection, or that is already reconciled or ignored, answers 422 `manual_movement_not_allowed`.
- A movement of another company answers 404 `bank_transaction_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.delete_manual" method="delete" path="/companies/{company}/bank-transactions/{bank_transaction}" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsDeleteManual(
    company: '750572d5-fed5-490e-bf89-4263e8da7703',
    bankTransaction: '36ee5b9e-c986-4aab-984a-999fa1b70c82',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1BankTransactionsDeleteManualResponse](../../Models/Operations/PublicApiV1BankTransactionsDeleteManualResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsShow

Retrieve a movement of the bank ledger by its `id`, with its notes and the parts it is split into.
- The counterparty is minimised: its name and its IBAN masked (`****` and its last four characters). The IBANs written in the description are masked too.
- A movement of another company answers 404 `bank_transaction_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.show" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsShow(
    company: '80061905-eb85-4cbc-bf0f-c7db3f55b8bc',
    bankTransaction: '29953a9f-99ea-44f5-bb8c-d5ada1979043',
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
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankTransactionsShowResponse](../../Models/Operations/PublicApiV1BankTransactionsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1BankTransactionsUpdate

Partially update the notes and the tags of a movement; only the fields sent change, and a body with neither changes nothing.
- `notes`: free text up to 2,000 characters; `null` or empty clears it. `tags`: up to 30 tags of up to 40 characters; an empty list clears them.
- Responds 200 with the movement.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.update" method="patch" path="/companies/{company}/bank-transactions/{bank_transaction}" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsUpdateRequest(
    company: '903bb2b8-8638-447d-8873-8fd084aca1f5',
    bankTransaction: '5824309b-3ae0-45c8-87f9-89e1842a8a3d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                  | Type                                                                                                                       | Required                                                                                                                   | Description                                                                                                                |
| -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                 | [Operations\PublicApiV1BankTransactionsUpdateRequest](../../Models/Operations/PublicApiV1BankTransactionsUpdateRequest.md) | :heavy_check_mark:                                                                                                         | The request object to use for the request.                                                                                 |

### Response

**[?Operations\PublicApiV1BankTransactionsUpdateResponse](../../Models/Operations/PublicApiV1BankTransactionsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsReconciliationSuggestionsDismiss

Dismiss a suggestion so it is not proposed again. It takes no body and reconciles nothing: the suggestion only becomes `dismissed`.
- Responds 200 with its `id`, `object` and `status`. Dismissing one already dismissed answers the same.
- A suggestion of another company answers 404; one already accepted, 422.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconciliation_suggestions_dismiss" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/reconciliation-suggestions/{suggestion}/dismiss" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsReconciliationSuggestionsDismissRequest(
    company: 'f697665e-869e-414d-ad5f-328753d777fb',
    bankTransaction: '8a59d829-fcea-4d96-824e-36a359a88978',
    suggestion: '93bc033c-ca1e-462b-abd6-11d70684c544',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconciliationSuggestionsDismiss(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                      | Type                                                                                                                                                                           | Required                                                                                                                                                                       | Description                                                                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                                                     | [Operations\PublicApiV1BankTransactionsReconciliationSuggestionsDismissRequest](../../Models/Operations/PublicApiV1BankTransactionsReconciliationSuggestionsDismissRequest.md) | :heavy_check_mark:                                                                                                                                                             | The request object to use for the request.                                                                                                                                     |

### Response

**[?Operations\PublicApiV1BankTransactionsReconciliationSuggestionsDismissResponse](../../Models/Operations/PublicApiV1BankTransactionsReconciliationSuggestionsDismissResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsExport

Export the movements that match the filters as a file, synchronously: the response IS the file (an Excel workbook by default or CSV), not a JSON body.
- The filters are the ones of the list, except `proposal`, sent in the JSON body, plus `format` (`xlsx` by default or `csv`). Without filters it exports every movement.
- The file carries no balance column. The IBANs written in the description are masked.
- It exports up to 5,000 movements: a selection with more answers 422 `export_limit_exceeded`. Needs the scope `bank_transactions:export`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.export" method="post" path="/companies/{company}/bank-transactions/export" -->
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

$body = new Components\ExportBankTransactionsRequest(
    format: Components\ExportBankTransactionsRequestFormat::Xlsx,
    bankAccountId: '0193f1a0-b101-7b41-8d06-9a1e2f3c4a01',
    status: [
        Components\ExportBankTransactionsRequestStatus::Pending,
        Components\ExportBankTransactionsRequestStatus::Ignored,
    ],
    dateFrom: LocalDate::parse('2026-10-01'),
    dateTo: LocalDate::parse('2026-10-31'),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsExport(
    company: 'bfc4fd6c-faa8-4d76-93ee-8cca7e1703d6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: $body

);

if ($response->twoHundredApplicationVndOpenxmlformatsOfficedocumentSpreadsheetmlSheetBytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [?Components\ExportBankTransactionsRequest](../../Models/Components/ExportBankTransactionsRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |

### Response

**[?Operations\PublicApiV1BankTransactionsExportResponse](../../Models/Operations/PublicApiV1BankTransactionsExportResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsSuggestions

List what the rules of the company and the AI did or proposed for one movement: who wrote each suggestion, the action, its outcome and why. There is no pagination.
- A movement of another company answers 404 `bank_transaction_not_found`.
- Requires the `bank_transactions:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggestions" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}/suggestions" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestions(
    company: '154546dd-7491-4011-bcb6-6ca6f7215754',
    bankTransaction: '4630d293-db7d-4e5a-92da-451ec4805b5a',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bankTransactionSuggestionList !== null) {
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

**[?Operations\PublicApiV1BankTransactionsSuggestionsResponse](../../Models/Operations/PublicApiV1BankTransactionsSuggestionsResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1BankTransactionsIgnore

Mark a movement as ignored so it is left out of the reconciliation. Reversible with `POST …/restore`. It takes no body.
- A movement whose status does not allow it answers 422 `invalid_bank_transaction_transition`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.ignore" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/ignore" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsIgnore(
    company: '3f9dfc75-8d12-4034-94ba-df395bb4d556',
    bankTransaction: '9524c249-7553-4172-a0a7-e93b5233b3f4',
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
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1BankTransactionsIgnoreResponse](../../Models/Operations/PublicApiV1BankTransactionsIgnoreResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsReconciliationSuggestions

List the OPEN reconciliation suggestions of a movement, best first, under `{ "data": [ … ] }`. It only reads what the matcher already computed.
- Each row has `confidence` (1 to 99) and `confidence_level` (`high`, `medium` or `low`), the destination document, its `group_id`, the `reasons`, what remains of the movement and the candidate commission.
- `limit` (1 to 50, default 10) caps the rows; there is no cursor.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconciliation_suggestions" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}/reconciliation-suggestions" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconciliationSuggestions(
    company: 'bbee9877-ad7d-475d-8e06-1cf28edc1c05',
    bankTransaction: 'a3c067b0-ee36-4d71-9a05-37cbbb6073e0',
    limit: 10,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bankReconciliationSuggestionList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `limit`                                                                                                                                                                                                                                                                                                                                                                      | *?int*                                                                                                                                                                                                                                                                                                                                                                       | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Number of suggestions to return, an integer between 1 and 50. Defaults to 10. There is no cursor: the matcher keeps a few suggestions per movement.                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankTransactionsReconciliationSuggestionsResponse](../../Models/Operations/PublicApiV1BankTransactionsReconciliationSuggestionsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsAllocations

List how the amount of a movement was applied: one `bank_allocation` per document, under `{ "data": [ … ] }` (no pagination).
- Each carries the document (`type`, `id`, `number`, `contact_name`), the `amount` applied, the `ledger_amount` written, the commission `difference_amount` and who confirmed it.
- Only active allocations come back; `include_voided=true` adds the voided ones, which keep their history.
- A movement of another company answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.allocations" method="get" path="/companies/{company}/bank-transactions/{bank_transaction}/allocations" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsAllocations(
    company: 'f3d2285c-e37e-4cc7-b743-fadbb9e6e56a',
    bankTransaction: '0ecfe905-9fe6-459e-bbbb-9179ee6a1169',
    includeVoided: false,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bankAllocationList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                            | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `includeVoided`                                                                                                                                                                                                                                                                                                                                                              | *?bool*                                                                                                                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Set it to `true` to also list the voided allocations, which keep their history (`status: voided` and `void_reason`). Omitted or `false`, only the active ones come back.                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankTransactionsAllocationsResponse](../../Models/Operations/PublicApiV1BankTransactionsAllocationsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsReconcile

Reconcile ONE movement with its documents. IRREVERSIBLE except via `POST …/unreconcile`: send an `Idempotency-Key`.
- `allocations` (1 to 50: `destination` `{type, id}`, decimal-string `amount`, `mode`) and `payment_date`; `wrote` (default) pays, `matched_only` only links.
- Paying an expense with another bank payment in progress is 422 `business_rule_violation` (`expense_payment_in_progress`).
- `register_difference_as_commission` (see `confirm_filed_period`, `supplier_contact_id`) books a short payment as a bank fee.
- 200 with the active allocations; 503 during reconciliation maintenance.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconcile" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/reconcile" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1BankTransactionsReconcileRequest(
    company: 'e5e3a874-1d79-4b5c-94b2-525671e04272',
    bankTransaction: '7f28c94f-f392-407d-a3bd-261560529584',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReconcileBankTransactionRequest(
        allocations: [
            new Components\ReconcileBankTransactionRequestAllocation(
                destination: new Components\ReconcileBankTransactionRequestDestination(
                    type: Components\ReconcileBankTransactionRequestType::SettlementGroup,
                    id: '315b25d9-ca19-494b-bc11-6392fbc2acae',
                ),
                amount: '780.05',
            ),
        ],
        paymentDate: LocalDate::parse('2025-02-04'),
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconcile(
    request: $request
);

if ($response->bankAllocationList !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconcile" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/reconcile" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1BankTransactionsReconcileRequest(
    company: 'bc46ce29-cb01-4d51-83d0-acfa75cdd98d',
    bankTransaction: 'a6eefff9-15c8-4fa1-8c87-6449b3856392',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReconcileBankTransactionRequest(
        allocations: [
            new Components\ReconcileBankTransactionRequestAllocation(
                destination: new Components\ReconcileBankTransactionRequestDestination(
                    type: Components\ReconcileBankTransactionRequestType::SettlementGroup,
                    id: '315b25d9-ca19-494b-bc11-6392fbc2acae',
                ),
                amount: '780.05',
            ),
        ],
        paymentDate: LocalDate::parse('2025-02-04'),
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconcile(
    request: $request
);

if ($response->bankAllocationList !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconcile" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/reconcile" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsReconcileRequest(
    company: '7bf8a97b-ccf4-4a72-a04c-fa290e628939',
    bankTransaction: 'a80baed6-7da9-496d-8b77-153be8d5cce4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReconcileBankTransactionRequest(
        allocations: [
            new Components\ReconcileBankTransactionRequestAllocation(
                destination: new Components\ReconcileBankTransactionRequestDestination(
                    type: Components\ReconcileBankTransactionRequestType::SettlementGroup,
                    id: '315b25d9-ca19-494b-bc11-6392fbc2acae',
                ),
                amount: '780.05',
            ),
        ],
        paymentDate: LocalDate::parse('2025-02-04'),
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconcile(
    request: $request
);

if ($response->bankAllocationList !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.reconcile" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/reconcile" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1BankTransactionsReconcileRequest(
    company: 'f23e942e-db32-43cf-a35c-4cc45e96b5cc',
    bankTransaction: '4f38eadc-de8e-46a9-997a-8cc6b8c8cf17',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ReconcileBankTransactionRequest(
        allocations: [
            new Components\ReconcileBankTransactionRequestAllocation(
                destination: new Components\ReconcileBankTransactionRequestDestination(
                    type: Components\ReconcileBankTransactionRequestType::SettlementGroup,
                    id: '315b25d9-ca19-494b-bc11-6392fbc2acae',
                ),
                amount: '780.05',
            ),
        ],
        paymentDate: LocalDate::parse('2025-02-04'),
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsReconcile(
    request: $request
);

if ($response->bankAllocationList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1BankTransactionsReconcileRequest](../../Models/Operations/PublicApiV1BankTransactionsReconcileRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1BankTransactionsReconcileResponse](../../Models/Operations/PublicApiV1BankTransactionsReconcileResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500, 503                          | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1BankTransactionsRestore

Bring an ignored movement back to pending. It takes no body.
- A movement that is not ignored answers 422 `invalid_bank_transaction_transition`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.restore" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/restore" example="success" -->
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



$response = $sdk->bankTransactions->publicApiV1BankTransactionsRestore(
    company: 'a5979a5f-8d77-4b81-a957-fcab7d578983',
    bankTransaction: 'f270f3ba-bc40-430e-8345-65f2f95e2bce',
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
| `bankTransaction`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the bank ledger movement.                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1BankTransactionsRestoreResponse](../../Models/Operations/PublicApiV1BankTransactionsRestoreResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsSplit

Split a movement into 2 to 50 parts, each with an `amount` (a signed decimal string with the sign of the movement, never zero), a `category` and an optional `note`. The parts must add up exactly to the amount of the movement.
- Splitting again replaces the previous parts entirely; repeating the same split leaves the same parts.
- Only a booked movement that is still pending can be split: 422 `invalid_transaction_split` otherwise, and 422 `invalid_bank_amount` for an amount that is not valid.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.split" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/split" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1BankTransactionsSplitRequest(
    company: 'c8b4424f-3af0-4fac-8c02-350046b68357',
    bankTransaction: 'e5db67d2-145a-4002-b124-25c8f45cc484',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SplitBankTransactionRequest(
        parts: [],
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSplit(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.split" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/split" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1BankTransactionsSplitRequest(
    company: '0c6f2e46-99af-446f-bb68-d2795298490f',
    bankTransaction: '7baccc52-f199-44d9-8edc-8b15337093c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SplitBankTransactionRequest(
        parts: [],
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSplit(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.split" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/split" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsSplitRequest(
    company: '82ec114d-e93d-403f-b1f8-b17ba3d92d7c',
    bankTransaction: '87f9d6aa-7030-43fa-81dd-ffe42d1f580e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SplitBankTransactionRequest(
        parts: [],
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSplit(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.split" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/split" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1BankTransactionsSplitRequest(
    company: 'aacf8e89-6cb3-411e-867a-3a836a21fa7f',
    bankTransaction: '5531deca-badf-42ea-bdec-b26013718017',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\SplitBankTransactionRequest(
        parts: [],
    ),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSplit(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\PublicApiV1BankTransactionsSplitRequest](../../Models/Operations/PublicApiV1BankTransactionsSplitRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\PublicApiV1BankTransactionsSplitResponse](../../Models/Operations/PublicApiV1BankTransactionsSplitResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsSuggestCategories

Ask the AI to suggest the expense category of 1 to 20 movements (`transaction_ids`). It consumes the monthly AI quota of the plan, so send an `Idempotency-Key`. No IBAN is sent to the provider.
- It always answers 200: when the provider was not called, `skipped` says why (`quota_exhausted`, `ai_disabled`…) and `suggestions` is empty. A movement of another company answers 404 and nothing is consumed.
- Requires the `bank_transactions:write` scope.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggest_categories" method="post" path="/companies/{company}/bank-transactions/suggest-categories" example="factuarea_version_invalid_format" -->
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

$body = new Components\SuggestBankTransactionCategoriesRequest(
    transactionIds: [
        '2e542aa1-00e1-4ff8-95e2-0a7dde19db58',
        '8428bd5e-c751-40b6-85dc-b2771106915f',
    ],
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestCategories(
    company: '733b2a04-a622-476e-bc4a-9e316421cb2f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: quota_exhausted

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggest_categories" method="post" path="/companies/{company}/bank-transactions/suggest-categories" example="quota_exhausted" -->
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

$body = new Components\SuggestBankTransactionCategoriesRequest(
    transactionIds: [
        '2e542aa1-00e1-4ff8-95e2-0a7dde19db58',
        '8428bd5e-c751-40b6-85dc-b2771106915f',
    ],
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestCategories(
    company: '617fe226-c425-4999-9f7e-2750fad5469d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggest_categories" method="post" path="/companies/{company}/bank-transactions/suggest-categories" example="retired_active_profile_header" -->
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

$body = new Components\SuggestBankTransactionCategoriesRequest(
    transactionIds: [
        '2e542aa1-00e1-4ff8-95e2-0a7dde19db58',
        '8428bd5e-c751-40b6-85dc-b2771106915f',
    ],
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestCategories(
    company: '5e54837a-e830-430f-a381-69ee7fc15b2c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggest_categories" method="post" path="/companies/{company}/bank-transactions/suggest-categories" example="success" -->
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

$body = new Components\SuggestBankTransactionCategoriesRequest(
    transactionIds: [
        '2e542aa1-00e1-4ff8-95e2-0a7dde19db58',
        '8428bd5e-c751-40b6-85dc-b2771106915f',
    ],
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestCategories(
    company: 'c34e47c8-7819-4db8-b967-e720fcaaa6be',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.suggest_categories" method="post" path="/companies/{company}/bank-transactions/suggest-categories" example="unsupported_api_version" -->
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

$body = new Components\SuggestBankTransactionCategoriesRequest(
    transactionIds: [
        '2e542aa1-00e1-4ff8-95e2-0a7dde19db58',
        '8428bd5e-c751-40b6-85dc-b2771106915f',
    ],
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsSuggestCategories(
    company: 'bad597f5-b901-4b62-b691-62e284e1f3f1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\SuggestBankTransactionCategoriesRequest](../../Models/Components/SuggestBankTransactionCategoriesRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1BankTransactionsSuggestCategoriesResponse](../../Models/Operations/PublicApiV1BankTransactionsSuggestCategoriesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankTransactionsUnreconcile

Undo the reconciliation of ONE movement: it reverts what was written in the ledger, voids the allocations and returns the movement to pending. IRREVERSIBLE, so an `Idempotency-Key` is required.
- Optional body: `allocation_id` undoes one allocation (omitted, all the active ones, newest first) and `reason` is `misapplied_payment` (default) or `recording_error`.
- Responds 200 with a report of what each allocation undid and the warnings; one already voided is counted, not an error.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_transactions.unreconcile" method="post" path="/companies/{company}/bank-transactions/{bank_transaction}/unreconcile" example="success" -->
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

$request = new Operations\PublicApiV1BankTransactionsUnreconcileRequest(
    company: '6b3b4aaa-91f9-4383-b117-b683e5906717',
    bankTransaction: 'a9aaa79c-d2a4-4dce-b68e-d93c90d360a2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankTransactions->publicApiV1BankTransactionsUnreconcile(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1BankTransactionsUnreconcileRequest](../../Models/Operations/PublicApiV1BankTransactionsUnreconcileRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1BankTransactionsUnreconcileResponse](../../Models/Operations/PublicApiV1BankTransactionsUnreconcileResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
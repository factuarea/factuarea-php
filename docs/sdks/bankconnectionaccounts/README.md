# BankConnectionAccounts

## Overview

### Available Operations

* [publicApiV1BankConnectionAccountsLink](#publicapiv1bankconnectionaccountslink) - Link a bank account
* [publicApiV1BankConnectionAccountsUnlink](#publicapiv1bankconnectionaccountsunlink) - Unlink a bank account
* [publicApiV1BankConnectionAccountsList](#publicapiv1bankconnectionaccountslist) - List the accounts of a bank connection

## publicApiV1BankConnectionAccountsLink

Link an account of a connection with a treasury account: an EXISTING one (`treasury_account_id`) or one created from the bank account (`create_treasury_account: true`, optional `treasury_account_name`). Send exactly one of the two forms; nothing links by itself.
- Responds 200 with the account; its `iban` is `null` without `bank_connections:read`. It is reversible (the `DELETE` of the same resource), so no `Idempotency-Key` is required.
- A connection that needs a new authorization answers 409; the plan limit, 422.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_connection_accounts.link" method="post" path="/companies/{company}/bank-connections/{connection}/accounts/{account}/link" example="success" -->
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

$request = new Operations\PublicApiV1BankConnectionAccountsLinkRequest(
    company: 'c5f0c5e4-8058-49af-9cc0-997b875d6ffd',
    connection: '879be69c-24d3-4030-b1c5-ddb32a97ac3f',
    account: '2dc4b4c5-321a-479b-a93d-1335d0fa1caa',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankConnectionAccounts->publicApiV1BankConnectionAccountsLink(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\PublicApiV1BankConnectionAccountsLinkRequest](../../Models/Operations/PublicApiV1BankConnectionAccountsLinkRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\PublicApiV1BankConnectionAccountsLinkResponse](../../Models/Operations/PublicApiV1BankConnectionAccountsLinkResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1BankConnectionAccountsUnlink

Unlink an account of a connection from its treasury account: the link is released and the treasury account, its movements and statements are KEPT. Responds 204 without a body.
- Unlinking an account that is not linked changes nothing. It is reversible (link it again with `POST`), so no `Idempotency-Key` is required.
- An account of another company or connection answers 404.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_connection_accounts.unlink" method="delete" path="/companies/{company}/bank-connections/{connection}/accounts/{account}/link" -->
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

$request = new Operations\PublicApiV1BankConnectionAccountsUnlinkRequest(
    company: 'bc5a8fa4-e245-49f2-8e06-aabc880307f6',
    connection: '44e8e6b9-2896-41ce-9c79-b40ec72397d8',
    account: '9b3bfa8c-8140-4cd4-913a-c88159ca8750',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->bankConnectionAccounts->publicApiV1BankConnectionAccountsUnlink(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                              | Type                                                                                                                                   | Required                                                                                                                               | Description                                                                                                                            |
| -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                             | [Operations\PublicApiV1BankConnectionAccountsUnlinkRequest](../../Models/Operations/PublicApiV1BankConnectionAccountsUnlinkRequest.md) | :heavy_check_mark:                                                                                                                     | The request object to use for the request.                                                                                             |

### Response

**[?Operations\PublicApiV1BankConnectionAccountsUnlinkResponse](../../Models/Operations/PublicApiV1BankConnectionAccountsUnlinkResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1BankConnectionAccountsList

List the accounts the session of a connection exposes, with their link to a treasury account, the link suggestion, the account mask and the progress of the first history download. They come whole in ONE response (`has_more` is always `false`); `meta.link_quota` is the plan quota of linked accounts.
- `iban` is the IBAN of the account itself; no IBAN of a third party comes out.
- A connection of another company answers 404.

### Example Usage: quota_reached

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_connection_accounts.list" method="get" path="/companies/{company}/bank-connections/{connection}/accounts" example="quota_reached" -->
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



$response = $sdk->bankConnectionAccounts->publicApiV1BankConnectionAccountsList(
    company: '8389c540-d8c4-4259-88d5-65b638e26fb1',
    connection: '0b75f3d5-8cca-4f9f-91d4-3038fa60b607',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bankConnectionAccountList !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.bank_connection_accounts.list" method="get" path="/companies/{company}/bank-connections/{connection}/accounts" example="success" -->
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



$response = $sdk->bankConnectionAccounts->publicApiV1BankConnectionAccountsList(
    company: '931a970e-a8af-4cc2-abe2-332a31dbcb5f',
    connection: 'd168b526-2128-483e-823e-599f5d08b314',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bankConnectionAccountList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `connection`                                                                                                                                                                                                                                                                                                                                                                 | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the bank connection.                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1BankConnectionAccountsListResponse](../../Models/Operations/PublicApiV1BankConnectionAccountsListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
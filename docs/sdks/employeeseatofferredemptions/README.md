# EmployeeSeatOfferRedemptions

## Overview

### Available Operations

* [publicApiV1EmployeeSeatOfferRedemptionsCancel](#publicapiv1employeeseatofferredemptionscancel) - Cancel an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsConfirm](#publicapiv1employeeseatofferredemptionsconfirm) - Confirm an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsList](#publicapiv1employeeseatofferredemptionslist) - List an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsPrepare](#publicapiv1employeeseatofferredemptionsprepare) - Prepare an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote](#publicapiv1employeeseatofferredemptionsrefreshquote) - Refresh the quote for an employee-seat offer redemption
* [publicApiV1EmployeeSeatOfferRedemptionsShow](#publicapiv1employeeseatofferredemptionsshow) - Retrieve an employee-seat offer redemption

## publicApiV1EmployeeSeatOfferRedemptionsCancel

Cancel an employee-seat offer redemption before it is confirmed.
- Cancelling never charges; the offer is not consumed.
- Use a stable Idempotency-Key and GET the same UUID to read the final state.
- Unavailable or other-company codes get the same controlled rejection.

### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/cancel" example="current_operation" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest(
    company: '44dc0826-3acd-4250-90ab-89db9fec8f60',
    id: 'cf78aae3-1f3e-4963-b949-a109fd079763',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/cancel" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest(
    company: '8709991d-c707-4d05-8a4c-34a28ed20052',
    id: 'a7f7af99-54ca-410f-a8c8-c15a4d396d7a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/cancel" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest(
    company: 'd82b4cb4-9628-4cdb-81d0-f88ca81be02e',
    id: '569078fa-3aff-457f-84d8-b8a66f127c5d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/cancel" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest(
    company: 'ba399ab5-e989-4822-bcd5-494be6a1ecfa',
    id: 'db4bbe17-1c2e-4ebd-be7a-084609a0920d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/cancel" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest(
    company: 'b3c00a70-8225-4c2f-bb18-6aa19f2513db',
    id: '8ac48380-f58d-461c-a276-230c26467c2e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                          | Type                                                                                                                                               | Required                                                                                                                                           | Description                                                                                                                                        |
| -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                         | [Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsCancelRequest.md) | :heavy_check_mark:                                                                                                                                 | The request object to use for the request.                                                                                                         |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsCancelResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsCancelResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1EmployeeSeatOfferRedemptionsConfirm

Confirm an employee-seat offer redemption, charging the reviewed quote.
- Send exactly the reviewed `quote_version` with a stable Idempotency-Key.
- After a 202, failure or replay, GET the same UUID until terminal; never create a second purchase.
- Existing discounts are never silently stacked or replaced.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="catalog_price_not_configured" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: '92ea47a6-ab14-4114-b29c-febc4d0c36e4',
    id: '10bbcd02-bee9-4e38-a02f-12f7de99fb7e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="catalog_price_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: 'ec59e648-3d40-47f8-b447-56b98b149961',
    id: '97e29c3f-e654-4d9c-8113-f5d19f67cde4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="catalog_product_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: '38ca1296-ea62-4d37-b60a-b28ac5659540',
    id: '90a08b89-8e38-4c7a-9fd2-8cd83789808c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="catalog_provider_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: 'c9e93646-5547-4323-afb6-0e27ef424492',
    id: 'fda2087d-7633-4cb2-92df-f56d13f29bb3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="current_operation" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: 'caf93049-ef23-4ca7-9625-0bf31014766e',
    id: 'eb600d0a-76b7-4fd5-bc5a-ca3a59dc10c0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="customer_offer_quote_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: '452f6efe-3edf-4a6d-844b-1b54bd435998',
    id: 'a2d7b875-fb92-476c-ba64-a3ef40c1c462',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: '155664a8-11d3-457b-97a4-480f2548061f',
    id: '38ae220b-dca4-49b2-914a-10b183ac84a2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: '04faaab9-b2ec-4098-a88f-760315022186',
    id: '79774bf6-25b1-423a-a59b-21d044169557',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/confirm" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest(
    company: 'c6dc03a1-636d-43e0-bd9b-42bbd076a849',
    id: '51175449-254a-4cf4-af6f-17bedaf4832d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 28428,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                            | Type                                                                                                                                                 | Required                                                                                                                                             | Description                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                           | [Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsConfirmRequest.md) | :heavy_check_mark:                                                                                                                                   | The request object to use for the request.                                                                                                           |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsConfirmResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsConfirmResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 402, 403, 404, 409, 422, 429 | application/json                       |
| Errors\Error                           | 500                                    | application/json                       |
| Errors\Error                           | 503                                    | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |

## publicApiV1EmployeeSeatOfferRedemptionsList

List an employee-seat offer redemptions of the company.
- Financial history exposes no private code, profile or Stripe identifiers.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.list" method="get" path="/companies/{company}/employee-seat-offer-redemptions" example="current_operation" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsListRequest(
    company: '9357f044-c219-4ba1-9294-f07abacbc49c',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsList(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1EmployeeSeatOfferRedemptionsListRequest](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsListRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsListResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1EmployeeSeatOfferRedemptionsPrepare

Prepare an employee-seat offer redemption and its quote without charging.
- Preparing never charges or consumes the offer; confirm later with a stable Idempotency-Key.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.
- Existing discounts are never silently stacked or replaced.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="catalog_price_not_configured" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '8b549543-f467-42ed-9253-8e3fed21a851',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="catalog_price_unavailable" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '24b62c48-15d5-4177-8a0a-e3c1c54b573e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="catalog_product_unavailable" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '168b3634-a328-4006-bd4f-c128c7791a68',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="catalog_provider_unavailable" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '0aa0793f-e821-4931-900a-e0c89e383076',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="current_operation" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '3bec8386-56ac-4331-acc0-fdc49ae35460',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="customer_offer_quote_unavailable" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '337e1f8f-065c-4729-b2f7-71114f38acbc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="factuarea_version_invalid_format" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: 'b217d364-1757-4e5b-91f4-5c92574dd22c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="retired_active_profile_header" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '21e94bf5-d178-400b-a111-f837f742aa48',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/employee-seat-offer-redemptions" example="unsupported_api_version" -->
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

$body = new Components\PrepareEmployeeSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseEmployeeIndividualCreate(
        profile: new Components\EmployeeBatchProfile(
            firstName: 'Ana',
            lastName: 'Acceptance',
            email: 'Skyla_Gleichner@gmail.com',
            employmentType: Components\EmployeeBatchProfileEmploymentType::PartTime,
            contractHours: 792.91,
            ccaa: Components\EmployeeBatchProfileCcaa::Vc,
            hireDate: LocalDate::parse('2025-08-05'),
        ),
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsPrepare(
    company: '327e442d-a003-4057-a82a-10fbf6bb6b65',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\PrepareEmployeeSeatOfferBody](../../Models/Components/PrepareEmployeeSeatOfferBody.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsPrepareResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsPrepareResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\Error                      | 503                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote

Refresh the quote of an employee-seat offer redemption.
- Refreshing never charges or consumes the offer; confirm exactly the new `quote_version`.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="catalog_price_not_configured" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '22591e84-279b-4bc6-be51-6eff6c98fdc8',
    id: '0732fae0-0c9d-418b-ab60-a69fc76bd544',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="catalog_price_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '5fd67496-ece1-4608-a92d-07b409a14bbc',
    id: 'cb9aad1b-0417-4567-a240-20cbb6231b4e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="catalog_product_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: 'deef0283-364d-4bb0-9d4c-89e7ff146ffa',
    id: 'c99a42db-bd54-40cf-9077-93b1d50801d7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="catalog_provider_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '0b38767e-d271-4a01-9d03-7ffa5b210c8a',
    id: 'f2892b0d-61dc-449b-a302-054999cd02a5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="current_operation" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '1da6d5f1-a243-4008-9e4f-0404c61e5ef0',
    id: '0c7c33ca-aa62-439c-af87-b74826705506',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="customer_offer_quote_unavailable" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: 'd7b54b04-dc56-49f0-abc4-5a951d273fea',
    id: '4a147c9a-c47c-435a-af88-675393c28efd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: 'a0345c5f-b5c1-402b-a040-0c8f4440fad2',
    id: 'd5988110-e0fe-4b93-a51a-42c37fe2e3cc',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '8de49f54-85e7-4527-a432-0c9e8ed8d127',
    id: '9f6bac61-ebef-4aa2-bfbe-1f692883b0bd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/employee-seat-offer-redemptions/{id}/quote" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest(
    company: '1832a238-cde8-4bab-a820-c12333e5d7b5',
    id: '72b9081d-b43e-4578-8dbb-5c009ba3af4e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 518880,
    ),
);

$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                      | Type                                                                                                                                                           | Required                                                                                                                                                       | Description                                                                                                                                                    |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                                     | [Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteRequest.md) | :heavy_check_mark:                                                                                                                                             | The request object to use for the request.                                                                                                                     |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsRefreshQuoteResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\Error                      | 503                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1EmployeeSeatOfferRedemptionsShow

Retrieve an employee-seat offer redemption.
- GET the same UUID after a 202 or failure until a verified terminal state.
- Unknown totals never mean free; no private code or Stripe identifiers are exposed.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.employee-seat-offer-redemptions.show" method="get" path="/companies/{company}/employee-seat-offer-redemptions/{id}" example="current_operation" -->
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



$response = $sdk->employeeSeatOfferRedemptions->publicApiV1EmployeeSeatOfferRedemptionsShow(
    company: '9158b991-d24f-4eba-b64c-967a71941fea',
    id: 'e0cef1ce-8ea5-4818-b364-cb853b922e23',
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
| `id`                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the employee seat offer redemption.                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1EmployeeSeatOfferRedemptionsShowResponse](../../Models/Operations/PublicApiV1EmployeeSeatOfferRedemptionsShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
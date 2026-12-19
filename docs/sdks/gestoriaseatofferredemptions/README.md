# GestoriaSeatOfferRedemptions

## Overview

### Available Operations

* [publicApiV1GestoriaSeatOfferRedemptionsCancel](#publicapiv1gestoriaseatofferredemptionscancel) - Cancel a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsConfirm](#publicapiv1gestoriaseatofferredemptionsconfirm) - Confirm a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsList](#publicapiv1gestoriaseatofferredemptionslist) - List a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsPrepare](#publicapiv1gestoriaseatofferredemptionsprepare) - Prepare a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote](#publicapiv1gestoriaseatofferredemptionsrefreshquote) - Refresh the quote for a managed-company-seat offer redemption
* [publicApiV1GestoriaSeatOfferRedemptionsShow](#publicapiv1gestoriaseatofferredemptionsshow) - Retrieve a managed-company-seat offer redemption

## publicApiV1GestoriaSeatOfferRedemptionsCancel

Cancel a managed-company-seat offer redemption before it is confirmed.
- Cancelling never charges; the offer is not consumed.
- Use a stable Idempotency-Key and GET the same UUID to read the final state.
- Unavailable or other-company codes get the same controlled rejection.

### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/cancel" example="current_operation" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest(
    company: 'd283d3fb-5a28-48a2-950b-87929f983f45',
    id: 'cd860474-6b2f-4152-847e-6393504b23e5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/cancel" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest(
    company: 'ae830639-7120-4d06-bd37-a46063ef21df',
    id: '96d9da29-6d5c-49e4-b5e8-4e4081385a68',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/cancel" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest(
    company: '10fd7548-96dc-4b2c-b379-e3e25be7e9dd',
    id: 'ef7b4833-f481-4525-b621-cfdfdba753f3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/cancel" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest(
    company: '6bd57324-a7a5-415d-9e66-b1c39e2e087d',
    id: '69f7fc67-5ce3-4ae2-80c7-08412932aa8c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.cancel" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/cancel" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest(
    company: 'd85299c3-90b1-432a-937c-8ed68afabcd5',
    id: '40594a27-e2a7-42dd-88d0-5eea6cabe2a1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CancelDurableOperationBody(),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsCancel(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                          | Type                                                                                                                                               | Required                                                                                                                                           | Description                                                                                                                                        |
| -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                         | [Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsCancelRequest.md) | :heavy_check_mark:                                                                                                                                 | The request object to use for the request.                                                                                                         |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsCancelResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsCancelResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1GestoriaSeatOfferRedemptionsConfirm

Confirm a managed-company-seat offer redemption, charging the reviewed quote.
- Send exactly the reviewed `quote_version` with a stable Idempotency-Key.
- After a 202, failure or replay, GET the same UUID until terminal; never create a second purchase.
- Existing discounts are never silently stacked or replaced.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="catalog_price_not_configured" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: 'e3531c28-afa0-4e8b-adf8-fe2944be8178',
    id: 'ba6db0dd-bd60-4414-a7ce-79c5b18e8da0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="catalog_price_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '62ac9c5c-eb8a-4083-bb37-0ba771c37783',
    id: 'ecaba1f5-66a1-4fe8-91ff-b8af041e578a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="catalog_product_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '66a5d39e-9568-4c89-a934-b37e9c8a277d',
    id: 'efd4f46c-eb6f-4909-ba87-95e1775200f9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="catalog_provider_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: 'aa3cabcf-eb1b-4514-9c2f-55b0562da421',
    id: 'c63806d5-4e2d-4bf6-986d-6bc002246bf8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="current_operation" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '34c08fd3-e0c0-44d8-9cde-ac883ae4dca6',
    id: '6f64555d-a90e-48e3-bb2a-fe776a7eace1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="customer_offer_quote_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '3353d7d7-6eb5-4d66-a4c5-71289a65971c',
    id: '48e4e5a2-be06-4399-ab2b-beb5a7fc08b8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: 'cc28533f-5925-4e4c-8397-145b3cfc264b',
    id: '7b0106b7-3724-4998-a1a0-c9baceba1efb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '9160916a-23b8-49f4-aeea-94b4fc7bdcb4',
    id: '342e0eed-236d-4175-a454-0dd9e6ee0c49',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.confirm" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/confirm" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest(
    company: '6dff2ca9-c399-4524-8d0f-5f144a0ba561',
    id: 'c8f882e0-0ef6-405e-9fc5-b6d8d1b9c3da',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 619519,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsConfirm(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                            | Type                                                                                                                                                 | Required                                                                                                                                             | Description                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                           | [Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsConfirmRequest.md) | :heavy_check_mark:                                                                                                                                   | The request object to use for the request.                                                                                                           |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsConfirmResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsConfirmResponse.md)**

### Errors

| Error Type                             | Status Code                            | Content Type                           |
| -------------------------------------- | -------------------------------------- | -------------------------------------- |
| Errors\Error                           | 400, 401, 402, 403, 404, 409, 422, 429 | application/json                       |
| Errors\Error                           | 500                                    | application/json                       |
| Errors\Error                           | 503                                    | application/json                       |
| Errors\APIException                    | 4XX, 5XX                               | \*/\*                                  |

## publicApiV1GestoriaSeatOfferRedemptionsList

List a managed-company-seat offer redemptions of the company.
- Financial history exposes no private code, profile or Stripe identifiers.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.list" method="get" path="/companies/{company}/gestoria-seat-offer-redemptions" example="current_operation" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsListRequest(
    company: 'afa0144b-520f-4b4e-a463-60a11347ddf4',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsList(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1GestoriaSeatOfferRedemptionsListRequest](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsListRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsListResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1GestoriaSeatOfferRedemptionsPrepare

Prepare a managed-company-seat offer redemption and its quote without charging.
- Preparing never charges or consumes the offer; confirm later with a stable Idempotency-Key.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.
- Existing discounts are never silently stacked or replaced.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="catalog_price_not_configured" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: 'd7ac97eb-0306-4070-a5fd-6bd02a1e47c2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="catalog_price_unavailable" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: 'a7891683-5eeb-4305-821d-7b199b5aa0c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="catalog_product_unavailable" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: 'eb9ab93d-3108-4227-ac9c-0afee2ccc4dd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="catalog_provider_unavailable" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: 'd03fbc55-ecc2-4638-a466-5a01fffd87c8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="current_operation" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: '4c2f9741-cd0a-44b7-aab0-220e145f4d27',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="customer_offer_quote_unavailable" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: '70e353f0-c031-4fe6-bb92-73bbd695e9f6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="factuarea_version_invalid_format" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: '558cc261-23bf-409d-b5d3-ebf416f80359',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="retired_active_profile_header" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: '622a2a23-f375-4793-aa51-4904bee58322',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.prepare" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions" example="unsupported_api_version" -->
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

$body = new Components\PrepareGestoriaSeatOfferBody(
    code: '<value>',
    purchase: new Components\PurchaseActivate(
        companyId: '22a2a23f-3757-493a-9514-904bee583229',
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsPrepare(
    company: '28c07af9-f198-441a-82ba-5772b28371df',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\PrepareGestoriaSeatOfferBody](../../Models/Components/PrepareGestoriaSeatOfferBody.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsPrepareResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsPrepareResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\Error                      | 503                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote

Refresh the quote of a managed-company-seat offer redemption.
- Refreshing never charges or consumes the offer; confirm exactly the new `quote_version`.
- The private offer belongs to the paying company; unavailable or other-company codes get the same rejection.

### Example Usage: catalog_price_not_configured

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="catalog_price_not_configured" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '26fccfc8-acf3-4cad-bfa8-35548455dc24',
    id: '93d6599c-8f47-4b87-af01-ddfa299b5874',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_price_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="catalog_price_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '0e33e019-12ef-4f71-b56f-74d3b80556cc',
    id: '6047f62b-e036-4fb6-98ea-e7f18abf5d9b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_product_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="catalog_product_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '1addbb8f-da4d-459c-8d3d-1af0b9806f1d',
    id: '3a1e47a7-afc1-4282-b2ac-30ba65782424',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: catalog_provider_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="catalog_provider_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '2fa14593-e65a-4c99-8a58-6f14c1a76a6e',
    id: '45523139-6935-4b99-9dd0-257890ca0d7b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: current_operation

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="current_operation" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '7bdd52be-3fb7-4ac4-8e42-cecff158691e',
    id: 'b6777843-6106-4446-9292-9e6cb657bbb0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: customer_offer_quote_unavailable

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="customer_offer_quote_unavailable" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '4870b074-9c7b-46fd-b276-322c2f3470ae',
    id: '0800891b-d236-41b1-972d-6d13ed3a7c8b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: 'b3ef3715-eaf4-40e6-a0a9-88d952a6e0a4',
    id: '946bda62-0c8f-42cc-8712-07570cf8e17f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '37f24982-93b7-428e-8082-f0a68ea7e4b3',
    id: '1f6759bf-9085-46d2-8ec1-ef21c991ab72',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.refresh_quote" method="post" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}/quote" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest(
    company: '8fe4e935-303e-47de-a348-597e95899802',
    id: '95ae4fe8-991f-47cb-b90a-c52c9f0abc8c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\VersionedDurableOperationBody(
        quoteVersion: 246897,
    ),
);

$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsRefreshQuote(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                      | Type                                                                                                                                                           | Required                                                                                                                                                       | Description                                                                                                                                                    |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                                     | [Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteRequest.md) | :heavy_check_mark:                                                                                                                                             | The request object to use for the request.                                                                                                                     |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsRefreshQuoteResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\Error                      | 503                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1GestoriaSeatOfferRedemptionsShow

Retrieve a managed-company-seat offer redemption.
- GET the same UUID after a 202 or failure until a verified terminal state.
- Unknown totals never mean free; no private code or Stripe identifiers are exposed.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.gestoria-seat-offer-redemptions.show" method="get" path="/companies/{company}/gestoria-seat-offer-redemptions/{id}" example="current_operation" -->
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



$response = $sdk->gestoriaSeatOfferRedemptions->publicApiV1GestoriaSeatOfferRedemptionsShow(
    company: '6f3de54d-a44b-4b95-b6d1-f8ace64e0881',
    id: '3b76d135-dc32-4942-b66d-f7bc9e2185ee',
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
| `id`                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the additional NIF seat offer redemption.                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1GestoriaSeatOfferRedemptionsShowResponse](../../Models/Operations/PublicApiV1GestoriaSeatOfferRedemptionsShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
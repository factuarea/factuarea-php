# SelfBillingAgreements

## Overview

### Available Operations

* [publicApiV1SelfBillingAgreementsCreate](#publicapiv1selfbillingagreementscreate) - Create a self-billing agreement
* [publicApiV1SelfBillingAgreementsList](#publicapiv1selfbillingagreementslist) - List self-billing agreements
* [publicApiV1SelfBillingAgreementsPdf](#publicapiv1selfbillingagreementspdf) - Download self-billing agreement PDF
* [publicApiV1SelfBillingAgreementsRevoke](#publicapiv1selfbillingagreementsrevoke) - Revoke a self-billing agreement
* [publicApiV1SelfBillingAgreementsShow](#publicapiv1selfbillingagreementsshow) - Retrieve a self-billing agreement
* [publicApiV1SelfBillingAgreementsUpdate](#publicapiv1selfbillingagreementsupdate) - Update a self-billing agreement

## publicApiV1SelfBillingAgreementsCreate

Create the prior written agreement (article 5 of the invoicing regulation) that lets your company issue invoices in the name and on behalf of a supplier.
- Required: `supplier_id`, `signed_on`, `valid_from`, `operations_scope` and `acceptance_procedure` (`in_person_signature`, `email` or `other`, the last with `acceptance_procedure_detail`).
- It starts `active` and creates the dedicated series `FD{n}` of the supplier. A supplier that already has an active agreement returns 409 `resource_already_exists` (subcode `self_billing_agreement_already_active`). Returns 201 with a `Location` header.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.create" method="post" path="/companies/{company}/self-billing-agreements" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateSelfBillingAgreementRequest(
    supplierId: '70d0c493-e275-4e3e-b29c-3925344d107c',
    signedOn: LocalDate::parse('2026-09-02'),
    validFrom: LocalDate::parse('2025-08-19'),
    operationsScope: '<value>',
    acceptanceProcedure: Components\CreateSelfBillingAgreementRequestAcceptanceProcedure::Other,
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsCreate(
    company: '7e68def8-e74e-4d12-80c6-62033fd5e261',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.create" method="post" path="/companies/{company}/self-billing-agreements" example="retired_active_profile_header" -->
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

$body = new Components\CreateSelfBillingAgreementRequest(
    supplierId: '70d0c493-e275-4e3e-b29c-3925344d107c',
    signedOn: LocalDate::parse('2026-09-02'),
    validFrom: LocalDate::parse('2025-08-19'),
    operationsScope: '<value>',
    acceptanceProcedure: Components\CreateSelfBillingAgreementRequestAcceptanceProcedure::Other,
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsCreate(
    company: '287ab580-970e-44c7-a522-f449ff3991e9',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.create" method="post" path="/companies/{company}/self-billing-agreements" example="success" -->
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

$body = new Components\CreateSelfBillingAgreementRequest(
    supplierId: '70d0c493-e275-4e3e-b29c-3925344d107c',
    signedOn: LocalDate::parse('2026-09-02'),
    validFrom: LocalDate::parse('2025-08-19'),
    operationsScope: '<value>',
    acceptanceProcedure: Components\CreateSelfBillingAgreementRequestAcceptanceProcedure::Other,
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsCreate(
    company: '9daee6af-71c2-446e-9d60-ebcabd4aa625',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.create" method="post" path="/companies/{company}/self-billing-agreements" example="unsupported_api_version" -->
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

$body = new Components\CreateSelfBillingAgreementRequest(
    supplierId: '70d0c493-e275-4e3e-b29c-3925344d107c',
    signedOn: LocalDate::parse('2026-09-02'),
    validFrom: LocalDate::parse('2025-08-19'),
    operationsScope: '<value>',
    acceptanceProcedure: Components\CreateSelfBillingAgreementRequestAcceptanceProcedure::Other,
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsCreate(
    company: '8b16dfa4-7ea1-4be4-a305-e1ceb0356c3d',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateSelfBillingAgreementRequest](../../Models/Components/CreateSelfBillingAgreementRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsCreateResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1SelfBillingAgreementsList

Return the self-billing agreements of your company, cursor-paginated (`limit`, `starting_after`, `ending_before`).
- Filter by `status` (`active`, `revoked`), `supplier_id` and `effective_on` (`YYYY-MM-DD`: the agreements in force that day); `search` and `sort` (`signed_on`) are also accepted.
- Each item is the complete agreement, with its supplier, its dedicated series and the signed copy if there is one.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.list" method="get" path="/companies/{company}/self-billing-agreements" example="success" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsListRequest(
    company: '361626ab-c3ea-40a9-8fe0-18968cd26cc7',
    sort: Operations\PublicApiV1SelfBillingAgreementsListSort::MinusSignedOn,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1SelfBillingAgreementsListRequest](../../Models/Operations/PublicApiV1SelfBillingAgreementsListRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsListResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBillingAgreementsPdf

Download the draft of the agreement as a binary PDF stream (`application/pdf`), in any status, to be signed on paper. Pass `?download=1` for `Content-Disposition: attachment`; otherwise it is served `inline`.
- It names both parties, the operations covered, the validity, the acceptance procedure and the series of the supplier, with the four clauses of article 5 of the invoicing regulation and two blank signature boxes. Requires the `pdfs:read` scope.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.pdf" method="get" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/pdf" -->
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



$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsPdf(
    company: 'f60ef98d-72b6-46d7-962f-6e7945701bc9',
    selfBillingAgreement: 'f457934b-7d93-4a6a-bd57-c5ba265e8950',
    download: false,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `selfBillingAgreement`                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billing agreement.                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `download`                                                                                                                                                                                                                                                                                                                                                                   | *?bool*                                                                                                                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `1` to get the PDF as an attachment (`Content-Disposition: attachment`) instead of inline.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsPdfResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsPdfResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBillingAgreementsRevoke

Revoke an active self-billing agreement. IRREVERSIBLE: it requires an `Idempotency-Key`.
- A `reason` is required (up to 500 characters). There is no way back: no new invoice can be issued under the agreement, the invoices already issued do not change, and the supplier can then be given a new agreement.
- A revoked agreement returns 422 `invalid_status_transition`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.revoke" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/revoke" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsRevokeRequest(
    company: 'c7258605-6b05-4b2b-b61d-049948d74032',
    selfBillingAgreement: '85fea69b-65f1-4151-bd8c-efb04ad85a33',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RevokeSelfBillingAgreementRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsRevoke(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.revoke" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/revoke" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsRevokeRequest(
    company: '20523015-1cce-4276-8164-ec9b96dbb39d',
    selfBillingAgreement: '075dddaf-1cae-496e-a8b3-2a96323a75d5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RevokeSelfBillingAgreementRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsRevoke(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.revoke" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/revoke" example="success" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsRevokeRequest(
    company: 'f63a0d9b-4c4e-4c07-a98e-bdc4d8b9598c',
    selfBillingAgreement: '45940770-506a-4314-847a-fa0fc8a78045',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RevokeSelfBillingAgreementRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsRevoke(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.revoke" method="post" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}/revoke" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsRevokeRequest(
    company: '793aa3ec-439d-4ec4-bb50-1e50c691f42c',
    selfBillingAgreement: 'da7977a9-245f-47be-b4d5-f9ec4d5e535f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\RevokeSelfBillingAgreementRequest(
        reason: '<value>',
    ),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsRevoke(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1SelfBillingAgreementsRevokeRequest](../../Models/Operations/PublicApiV1SelfBillingAgreementsRevokeRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsRevokeResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsRevokeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1SelfBillingAgreementsShow

Retrieve one self-billing agreement by its `id`: the supplier, the dedicated series, the validity, the agreed acceptance procedure, the regime key, the VERI*FACTU power and the signed copy (its name and type, never the file).
- An agreement of another company answers 404 `resource_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.show" method="get" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}" example="success" -->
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



$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsShow(
    company: '62720378-799b-45f6-9e8e-25b930ae20dc',
    selfBillingAgreement: '46466ea6-f567-4b1c-af3e-bf1db2ea20a3',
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
| `selfBillingAgreement`                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the self-billing agreement.                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsShowResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1SelfBillingAgreementsUpdate

Partially update an active self-billing agreement: only the keys you send change, with the same rules as the creation. The operations covered, the signing and validity dates, the acceptance procedure, the regime key and the VERI*FACTU power can change.
- The supplier and the series cannot be changed: a `supplier_id` returns 400 `parameter_unknown`.
- A revoked agreement returns 422 `invalid_status_transition`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing_agreements.update" method="patch" path="/companies/{company}/self-billing-agreements/{self_billing_agreement}" example="success" -->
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

$request = new Operations\PublicApiV1SelfBillingAgreementsUpdateRequest(
    company: '86b7e361-9d73-45cd-b649-4fd498cac303',
    selfBillingAgreement: '3cdd8c0b-3d1d-4240-a67d-6aba3b253674',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBillingAgreements->publicApiV1SelfBillingAgreementsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1SelfBillingAgreementsUpdateRequest](../../Models/Operations/PublicApiV1SelfBillingAgreementsUpdateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1SelfBillingAgreementsUpdateResponse](../../Models/Operations/PublicApiV1SelfBillingAgreementsUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
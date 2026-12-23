# CollectionAccountAssignments

## Overview

### Available Operations

* [publicApiV1CollectionAccountAssignmentsInvoiceAssign](#publicapiv1collectionaccountassignmentsinvoiceassign) - Assign a collection account to an invoice
* [publicApiV1CollectionAccountAssignmentsInvoiceRemove](#publicapiv1collectionaccountassignmentsinvoiceremove) - Remove the collection account of an invoice
* [publicApiV1CollectionAccountAssignmentsSeriesAssign](#publicapiv1collectionaccountassignmentsseriesassign) - Assign a collection account to a series
* [publicApiV1CollectionAccountAssignmentsSeriesRemove](#publicapiv1collectionaccountassignmentsseriesremove) - Remove the collection account of a series
* [publicApiV1CollectionAccountAssignmentsList](#publicapiv1collectionaccountassignmentslist) - List collection account assignments

## publicApiV1CollectionAccountAssignmentsInvoiceAssign

Assign a bank account as the collection account of one invoice, over the one of its series and the default one.
- The account must be active, a bank and have an IBAN. An invoice that is already issued cannot change it: 422 `invalid_collection_assignment`.
- Responds 200 with the assignment. An invoice or account of another company answers 404 `bank_account_assignment_not_found`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.invoice_assign" method="patch" path="/companies/{company}/invoices/{invoice}/collection-account" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest(
    company: 'd2b291a1-1162-4697-9862-0a54f942cec6',
    invoice: '5f5108d3-bba3-4fd1-83c5-bb9fa21db876',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: '20bd10aa-7adc-4cd1-bdef-7e13f9203202',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsInvoiceAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.invoice_assign" method="patch" path="/companies/{company}/invoices/{invoice}/collection-account" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest(
    company: '80f9b364-9fc7-432b-83d6-a3ebc27492b5',
    invoice: 'a0134c33-9268-4de2-96b2-efa1f6ecb4f7',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: '20bd10aa-7adc-4cd1-bdef-7e13f9203202',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsInvoiceAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.invoice_assign" method="patch" path="/companies/{company}/invoices/{invoice}/collection-account" example="success" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest(
    company: '1dc3aecd-e811-4fe7-b061-76dc433347a1',
    invoice: 'e610e604-bb29-4a1e-9cea-76c52633709a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: '20bd10aa-7adc-4cd1-bdef-7e13f9203202',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsInvoiceAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.invoice_assign" method="patch" path="/companies/{company}/invoices/{invoice}/collection-account" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest(
    company: '445642b3-5aed-447d-8814-643689deb3cd',
    invoice: 'bf790f4b-07e2-4ce0-b8e6-1359fd54ad3a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: '20bd10aa-7adc-4cd1-bdef-7e13f9203202',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsInvoiceAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                        | Type                                                                                                                                                             | Required                                                                                                                                                         | Description                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                                       | [Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsInvoiceAssignRequest.md) | :heavy_check_mark:                                                                                                                                               | The request object to use for the request.                                                                                                                       |

### Response

**[?Operations\PublicApiV1CollectionAccountAssignmentsInvoiceAssignResponse](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsInvoiceAssignResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CollectionAccountAssignmentsInvoiceRemove

Remove the collection account assigned to one invoice, which falls back to the one of its series or the default one. Responds 204 without a body.
- An invoice that is already issued cannot change it: 422 `invalid_collection_assignment`. An invoice with no assignment answers 404 `bank_account_assignment_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.invoice_remove" method="delete" path="/companies/{company}/invoices/{invoice}/collection-account" -->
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



$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsInvoiceRemove(
    company: '56b4f379-c8f5-43d8-add5-35ca30265ac6',
    invoice: '0c9453ac-093c-491a-a8b4-8ee1fdac3db9',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `invoice`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the invoice.                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1CollectionAccountAssignmentsInvoiceRemoveResponse](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsInvoiceRemoveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CollectionAccountAssignmentsSeriesAssign

Assign a bank account as the collection account of an invoice series; the invoices issued from it print that account. Assigning again replaces the previous assignment.
- The account must be active, a bank and have an IBAN, and the series must be an invoice series: otherwise 422 `invalid_collection_assignment` (its `subcode` says which rule failed).
- Responds 200 with the assignment. A series or account of another company answers 404 `bank_account_assignment_not_found`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.series_assign" method="patch" path="/companies/{company}/series/{series}/collection-account" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest(
    company: 'ba8cc4f7-ffab-4af5-8931-bc5b36cef5fe',
    series: '363ed215-05eb-41c1-98fb-452b4e4bc9ad',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: 'd996cf56-9aa5-4edb-98ee-decf95b90616',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsSeriesAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.series_assign" method="patch" path="/companies/{company}/series/{series}/collection-account" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest(
    company: 'c81dc345-f443-4ad8-858d-134c3e83ef34',
    series: 'b1ab521d-1291-40eb-8dc3-0594d2ed7257',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: 'd996cf56-9aa5-4edb-98ee-decf95b90616',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsSeriesAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.series_assign" method="patch" path="/companies/{company}/series/{series}/collection-account" example="success" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest(
    company: '3497701f-d6cb-4178-b2b3-5124d743e9d3',
    series: '3978376a-ba74-4c82-891c-2c4c1f2be4d0',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: 'd996cf56-9aa5-4edb-98ee-decf95b90616',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsSeriesAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.series_assign" method="patch" path="/companies/{company}/series/{series}/collection-account" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest(
    company: '8d188c11-a872-47b8-9c52-6855edf2e651',
    series: 'e6b1581e-b8ee-45b1-8afb-19132248e68c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AssignCollectionAccountRequest(
        bankAccountId: 'd996cf56-9aa5-4edb-98ee-decf95b90616',
    ),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsSeriesAssign(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                      | Type                                                                                                                                                           | Required                                                                                                                                                       | Description                                                                                                                                                    |
| -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                                     | [Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsSeriesAssignRequest.md) | :heavy_check_mark:                                                                                                                                             | The request object to use for the request.                                                                                                                     |

### Response

**[?Operations\PublicApiV1CollectionAccountAssignmentsSeriesAssignResponse](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsSeriesAssignResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CollectionAccountAssignmentsSeriesRemove

Remove the collection account assigned to an invoice series; its invoices fall back to the default account of the company. Responds 204 without a body.
- A series with no assignment answers 404 `bank_account_assignment_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.series_remove" method="delete" path="/companies/{company}/series/{series}/collection-account" -->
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



$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsSeriesRemove(
    company: '0e328c84-a211-4564-8c31-dc6d171d5031',
    series: '0411c31d-fb3a-4fc5-bb54-0c0f1ba97791',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `series`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the document series.                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1CollectionAccountAssignmentsSeriesRemoveResponse](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsSeriesRemoveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1CollectionAccountAssignmentsList

List the collection accounts (the bank account an invoice asks to be paid into) assigned to invoice series and to individual invoices, with cursor-based pagination.
- Filters: `scope` (`series` or `document`), `series_id` and `bank_account_id`.
- The cursor is opaque: pass the `next_cursor` of the previous page unchanged.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.collection_account_assignments.list" method="get" path="/companies/{company}/collection-account-assignments" example="success" -->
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

$request = new Operations\PublicApiV1CollectionAccountAssignmentsListRequest(
    company: '8d14c8be-9485-45a9-b0d6-c5521781b1fb',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->collectionAccountAssignments->publicApiV1CollectionAccountAssignmentsList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                      | Type                                                                                                                                           | Required                                                                                                                                       | Description                                                                                                                                    |
| ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                     | [Operations\PublicApiV1CollectionAccountAssignmentsListRequest](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsListRequest.md) | :heavy_check_mark:                                                                                                                             | The request object to use for the request.                                                                                                     |

### Response

**[?Operations\PublicApiV1CollectionAccountAssignmentsListResponse](../../Models/Operations/PublicApiV1CollectionAccountAssignmentsListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
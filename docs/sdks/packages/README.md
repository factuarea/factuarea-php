# DeliveryNotes.Packages

## Overview

### Available Operations

* [publicApiV1DeliveryNotesPackagesCreate](#publicapiv1deliverynotespackagescreate) - Add a package to a delivery note
* [publicApiV1DeliveryNotesPackagesList](#publicapiv1deliverynotespackageslist) - List the packages of a delivery note
* [publicApiV1DeliveryNotesPackagesDelete](#publicapiv1deliverynotespackagesdelete) - Delete a package of a delivery note
* [publicApiV1DeliveryNotesPackagesUpdate](#publicapiv1deliverynotespackagesupdate) - Update a package of a delivery note

## publicApiV1DeliveryNotesPackagesCreate

Declare one package on the shipment of a delivery note; reference, weight, dimensions, notes, `fragile` (false when omitted) and `contents` are all optional.
- Weight (kg) and dimensions (cm) are decimal strings with two decimals; a value above the column ceiling is rejected with 422.
- `contents` distributes PICKED units of the picking lines of the note: going above what was picked is 422 with `param` `contents`.
- Once the shipment is handed over to the carrier it is 422 `fulfilment_already_handed_over`. Returns the package and `Location`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.packages.create" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/packages" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPackagesCreateRequest(
    company: '5c191ce8-40ea-4642-8dbd-5a9d0eb7a98b',
    deliveryNote: 'e55bdd23-8f0f-4df1-ba1b-0d6a3e0cc4d4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\AddShipmentPackageRequest(
        reference: 'BULTO-1/2',
        weightKg: 10.5,
        lengthCm: 120,
        widthCm: 80,
        heightCm: 45,
        notes: 'Palé retractilado; no apilar.',
        contents: [
            new Components\AddShipmentPackageRequestContent(
                pickingLineId: '0199b2c4-b101-7f60-9172-a0b1c2d3e411',
                quantity: 12,
            ),
        ],
    ),
);

$response = $sdk->deliveryNotes->packages->publicApiV1DeliveryNotesPackagesCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1DeliveryNotesPackagesCreateRequest](../../Models/Operations/PublicApiV1DeliveryNotesPackagesCreateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1DeliveryNotesPackagesCreateResponse](../../Models/Operations/PublicApiV1DeliveryNotesPackagesCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1DeliveryNotesPackagesList

List the packages declared on the shipment of a delivery note, with their count, total weight and how many have no weight.
- Each package has its public id, position, reference, weight in kg, dimensions in cm, notes, the `fragile` flag and `contents` (picking line, position, description and quantity).
- The total weight is the SUM computed on each read, or `null` when there are no packages or any of them has no weight.
- A note of another company answers as not found.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.packages.list" method="get" path="/companies/{company}/delivery-notes/{delivery_note}/packages" -->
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



$response = $sdk->deliveryNotes->packages->publicApiV1DeliveryNotesPackagesList(
    company: 'fc197407-4a84-496d-8303-519325a75f33',
    deliveryNote: 'd3695970-35ed-4109-90d2-7f9e95258019',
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
| `deliveryNote`                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the delivery note.                                                                                                                                                                                                                                                                                                                            |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1DeliveryNotesPackagesListResponse](../../Models/Operations/PublicApiV1DeliveryNotesPackagesListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1DeliveryNotesPackagesDelete

Delete one package from the shipment of a delivery note, with its contents; returns no content.
- Remaining packages are NOT renumbered, so gaps in positions are expected.
- Once the shipment is handed over to the carrier it is 422 `fulfilment_already_handed_over`; a package of another company or note answers as not found.
- Irreversible: declaring it again creates a new package with a new id; requires an `Idempotency-Key` when your credential's policy demands it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.packages.delete" method="delete" path="/companies/{company}/delivery-notes/{delivery_note}/packages/{package}" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPackagesDeleteRequest(
    company: '28575952-ea8d-47d5-bfbb-f28c5869fdba',
    deliveryNote: '57e0cb7a-8681-4aed-8d6b-eb62b56194c2',
    package: '5d18fab5-9f14-45af-8efd-89f23e1f754f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->deliveryNotes->packages->publicApiV1DeliveryNotesPackagesDelete(
    request: $request
);

if ($response->statusCode === 200) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1DeliveryNotesPackagesDeleteRequest](../../Models/Operations/PublicApiV1DeliveryNotesPackagesDeleteRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1DeliveryNotesPackagesDeleteResponse](../../Models/Operations/PublicApiV1DeliveryNotesPackagesDeleteResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1DeliveryNotesPackagesUpdate

Partially update one package of a delivery note: only the fields present change, and a field sent as null is cleared.
- Reference, weight, dimensions, notes, `fragile` (true or false, never null) and `contents` are editable; the position is not. `contents` replaces the whole distribution.
- Going above the column ceiling, or distributing more than was picked, is rejected with 422.
- Once the shipment is handed over to the carrier it is 422 `fulfilment_already_handed_over`; a package of another company or note answers as not found.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.packages.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/packages/{package}" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPackagesUpdateRequest(
    company: 'c0c1054b-cb9e-4a1d-94ed-a4110ea19010',
    deliveryNote: '9f6d70f1-74c2-419f-889a-b4ecfe6dc980',
    package: 'c9014ebb-e429-428a-b982-212307a1c9f1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateShipmentPackageRequest(
        weightKg: 3.25,
    ),
);

$response = $sdk->deliveryNotes->packages->publicApiV1DeliveryNotesPackagesUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1DeliveryNotesPackagesUpdateRequest](../../Models/Operations/PublicApiV1DeliveryNotesPackagesUpdateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1DeliveryNotesPackagesUpdateResponse](../../Models/Operations/PublicApiV1DeliveryNotesPackagesUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
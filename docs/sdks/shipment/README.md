# DeliveryNotes.Shipment

## Overview

### Available Operations

* [publicApiV1DeliveryNotesShipmentShow](#publicapiv1deliverynotesshipmentshow) - Retrieve the shipment of a delivery note
* [publicApiV1DeliveryNotesShipmentUpdate](#publicapiv1deliverynotesshipmentupdate) - Update the shipment of a delivery note

## publicApiV1DeliveryNotesShipmentShow

Retrieve the shipment of a delivery note: fulfilment status, carrier (id and name), free-text carrier, tracking number and URL, expected delivery date, delivery instructions and packages with their contents.
- The tracking URL is derived on every read from the carrier template and the tracking number; the field is absent when either is missing.
- The total weight is the sum of the packages, computed on each read: it is `null` when there are no packages or any package has no weight, and `packages_without_weight` says how many lack it.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.shipment.show" method="get" path="/companies/{company}/delivery-notes/{delivery_note}/shipment" -->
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



$response = $sdk->deliveryNotes->shipment->publicApiV1DeliveryNotesShipmentShow(
    company: 'd56b7dc2-0e2f-4b2a-9d22-2a8f715617b5',
    deliveryNote: '2ca0ea8f-f682-442f-ac1e-9fe364ca2743',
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

**[?Operations\PublicApiV1DeliveryNotesShipmentShowResponse](../../Models/Operations/PublicApiV1DeliveryNotesShipmentShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1DeliveryNotesShipmentUpdate

Partially update the shipment of a delivery note: only the fields present change, and a field sent as null is cleared.
- Accepts the carrier (public id; inactive is 422, another company's is not found), the expected delivery date, the packages reference, the tracking number and `delivery_instructions` (plain text, up to 300 characters).
- The tracking number is 422 only when the note is cancelled or the shipment has no carrier.
- Once handed over to the carrier, changing or removing the carrier is 422 `fulfilment_already_handed_over`.
- Not irreversible: every field can be set again.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.shipment.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/shipment" -->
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

$request = new Operations\PublicApiV1DeliveryNotesShipmentUpdateRequest(
    company: 'dbb144db-58e0-4129-9e1b-4dcbca0318af',
    deliveryNote: '96dcef0d-79de-427b-84f7-8c1152226aeb',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNoteShipmentRequest(
        carrierId: '01934c8d-2e5f-7a1b-8c9d-4e5f6a7b8d01',
        expectedDeliveryDate: LocalDate::parse('2026-01-22'),
        packagesReference: 'PAL-2026-0031',
    ),
);

$response = $sdk->deliveryNotes->shipment->publicApiV1DeliveryNotesShipmentUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\PublicApiV1DeliveryNotesShipmentUpdateRequest](../../Models/Operations/PublicApiV1DeliveryNotesShipmentUpdateRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\PublicApiV1DeliveryNotesShipmentUpdateResponse](../../Models/Operations/PublicApiV1DeliveryNotesShipmentUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
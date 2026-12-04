# DeliveryNotes.FulfilmentStatus

## Overview

### Available Operations

* [publicApiV1DeliveryNotesFulfilmentStatusTransition](#publicapiv1deliverynotesfulfilmentstatustransition) - Transition the fulfilment status of a delivery note

## publicApiV1DeliveryNotesFulfilmentStatusTransition

Move a delivery note along its PHYSICAL fulfilment axis, naming the target status in the body; a target not reachable from the current status is rejected with 422.
- `delivered` is terminal; moving to prepared needs a complete, non-stale picking list; the failed delivery accepts an optional reason; a cancelled note cannot advance.
- This axis is not the commercial status of the document and never changes it.
- Irreversible as an operation (handing to the carrier, delivery): requires an `Idempotency-Key` when your credential's policy demands it.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: 'e281823d-58f4-42f9-ab58-18166ce50cbc',
    deliveryNote: '8b9c432d-067a-44e0-8b95-58aa8cdd4496',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: 'ff81eef6-a86b-4953-9d8f-0e6ab3e3ebc7',
    deliveryNote: 'e4c171c2-4ef4-497f-92d9-8a44e5030e44',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: entrega_al_transportista

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="entrega_al_transportista" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: 'f7310db0-0bf2-4747-97b5-192530feca43',
    deliveryNote: '67ab9459-c6b6-4348-818c-26d7527ae860',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: entrega_fallida

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="entrega_fallida" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '30e46296-564f-4629-baa0-bd5c464acaa9',
    deliveryNote: 'e177f74f-dd61-4a57-929b-98d59468e458',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::Failed,
        failureReason: 'Nadie en el domicilio; se reintenta mañana.',
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: entrega_fallida_sin_motivo

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="entrega_fallida_sin_motivo" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '15d4b906-d9cd-48b3-ab67-41cf0a44cc5c',
    deliveryNote: '4c5bf341-80b7-4e4b-ab1c-b1086f558fe6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::Failed,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '68bd1e3d-2ad6-4410-9862-30e46296564f',
    deliveryNote: '29aa0bd5-c464-4aca-aa9d-e177f74fdd61',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '9b28770a-3ea4-4160-b6e3-66ddda17d1a4',
    deliveryNote: '88ce45a8-f26b-4286-ab6f-79681e047676',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: 'cfd6b875-a266-4bc0-8b6e-e456260bea5a',
    deliveryNote: 'ea2c17cf-3ab8-44fe-b20b-ee52804c6b65',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '7d2b27f8-124e-4357-ba16-4b0342115655',
    deliveryNote: 'b75d3d8e-2f79-4a28-b824-c4bf29eccb5a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: 'f7310db0-0bf2-4747-97b5-192530feca43',
    deliveryNote: '67ab9459-c6b6-4348-818c-26d7527ae860',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="success" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '1b09f34f-ceb2-4bb7-b18d-7d18ccdd6eae',
    deliveryNote: '64d73791-134c-47fe-8340-2fb932215436',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.fulfilment_status.transition" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/fulfilment-status" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest(
    company: '5729b98d-5946-48e4-8587-573e945dbf77',
    deliveryNote: 'fc71aa93-ec48-447c-83b5-4cec866fdbb6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\TransitionFulfilmentStatusRequest(
        targetStatus: Components\TargetStatus::HandedOver,
    ),
);

$response = $sdk->deliveryNotes->fulfilmentStatus->publicApiV1DeliveryNotesFulfilmentStatusTransition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                    | Type                                                                                                                                                         | Required                                                                                                                                                     | Description                                                                                                                                                  |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                                   | [Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest](../../Models/Operations/PublicApiV1DeliveryNotesFulfilmentStatusTransitionRequest.md) | :heavy_check_mark:                                                                                                                                           | The request object to use for the request.                                                                                                                   |

### Response

**[?Operations\PublicApiV1DeliveryNotesFulfilmentStatusTransitionResponse](../../Models/Operations/PublicApiV1DeliveryNotesFulfilmentStatusTransitionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
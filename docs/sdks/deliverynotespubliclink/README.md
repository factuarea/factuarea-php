# DeliveryNotes.PublicLink

## Overview

### Available Operations

* [publicApiV1DeliveryNotesPublicLinkGet](#publicapiv1deliverynotespubliclinkget) - Retrieve a delivery note public link
* [publicApiV1DeliveryNotesPublicLinkUpdate](#publicapiv1deliverynotespubliclinkupdate) - Update a delivery note public link

## publicApiV1DeliveryNotesPublicLinkGet

Return the public share link state of a delivery note: `state`, `url` (absolute, ready to send to the client), `enabled`, `expires_at` and `max_days` (plan-enforced maximum when extending the link). `state` is `never_activated` (the link was never shared and does not open), `active` or `revoked` (switched off by the owner and not reopened by sharing); `enabled` is `true` only when `state` is `active`, and `url` is `null` unless it is. The expiry is always set by the server and bounded by the plan (`max_days`); there is no link without expiry.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.get" method="get" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="success" -->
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



$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkGet(
    company: 'Reichel - Ledner',
    deliveryNote: '<value>',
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

**[?Operations\PublicApiV1DeliveryNotesPublicLinkGetResponse](../../Models/Operations/PublicApiV1DeliveryNotesPublicLinkGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1DeliveryNotesPublicLinkUpdate

Enable/disable the public share link of a delivery note or change its expiry. Returns 422 `expiry_exceeds_max_days` if the requested expiry exceeds the plan-enforced `max_days`. Supports `Idempotency-Key` for safe retries.
- The resulting `state` is `active` or `revoked`; the expiry is set by the server and bounded by the plan, never unlimited.

### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: '943a1537-2346-4372-a8a3-854334ff4aa3',
    deliveryNote: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: '5ab38a1a-7575-43f5-bfd7-255e40232a3e',
    deliveryNote: '6790f818-df31-41a8-b3da-738b997f203a',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: '7236d4e7-fc65-45dd-8374-8e2c98b94110',
    deliveryNote: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: 'Krajcik - Considine',
    deliveryNote: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: '943a1537-2346-4372-a8a3-854334ff4aa3',
    deliveryNote: '7236d4e7-fc65-45dd-8374-8e2c98b94110',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="success" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: 'Buckridge Inc',
    deliveryNote: '<value>',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.public_link.update" method="patch" path="/companies/{company}/delivery-notes/{delivery_note}/public-link" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest(
    company: '9348ebe8-c7c4-40a6-a0c3-2b08371a76f0',
    deliveryNote: '58dc25e9-01e4-4685-b7ee-8afe36ea3568',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateDeliveryNotePublicLinkRequest(
        action: Components\UpdateDeliveryNotePublicLinkRequestAction::Extend,
    ),
);

$response = $sdk->deliveryNotes->publicLink->publicApiV1DeliveryNotesPublicLinkUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1DeliveryNotesPublicLinkUpdateRequest](../../Models/Operations/PublicApiV1DeliveryNotesPublicLinkUpdateRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1DeliveryNotesPublicLinkUpdateResponse](../../Models/Operations/PublicApiV1DeliveryNotesPublicLinkUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
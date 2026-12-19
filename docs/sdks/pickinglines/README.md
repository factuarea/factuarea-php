# DeliveryNotes.PickingLines

## Overview

### Available Operations

* [publicApiV1DeliveryNotesPickingLinesPick](#publicapiv1deliverynotespickinglinespick) - Mark a picking line

## publicApiV1DeliveryNotesPickingLinesPick

Record how much of one picking line has been picked, naming the delivery note and the line in the path.
- The quantity is a decimal string with four decimals and cannot exceed what the line asks for (422, nothing recorded).
- Marking again OVERWRITES the value and zero undoes it, so it is not irreversible.
- A line of another delivery note, or a stale list, is rejected with 422: open the list again.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="api_key_expired" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: '35c0428e-ec59-486e-877d-96d7e7e1536b',
    deliveryNote: 'cedff77b-7265-4e99-af00-3ff217ec0828',
    pickingLine: 'defe9436-2787-47c1-b9fe-e9010996a182',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="api_key_revoked" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: 'a72205dd-42b8-48d5-b71f-51f928fb6423',
    deliveryNote: 'f14c0cfe-20fd-4ebc-b4de-4f32d6838610',
    pickingLine: '4984a81b-cbe9-4958-89b7-6db1e2807500',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="factuarea_version_invalid_format" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: '7fd0c986-106a-45ef-b0f1-734feec4612d',
    deliveryNote: 'b95f5cdf-a9b6-4fe9-918c-0f135543d34d',
    pickingLine: '6aeca882-aee2-4ad4-a42c-40017db86473',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="invalid_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: '6c98f8a9-1d03-4990-a13b-102b86a92072',
    deliveryNote: '50966442-3980-4d50-aef4-be19521273f3',
    pickingLine: 'd27ce4e2-2635-42b1-9453-e8ddd9108fc4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="ip_not_allowed" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: '7f4c39e5-ae3d-4ff0-a5a9-cb403cb8b0b1',
    deliveryNote: 'b5d1b0d1-8edb-4b91-88bd-446aa6748784',
    pickingLine: '8ff22085-fa64-4ba1-ad63-f45bd822b7a1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: 'd0c98610-6a5e-4f0f-a173-4feec4612ddb',
    deliveryNote: '5f5cdfa9-b6fe-4918-ac0f-135543d34d56',
    pickingLine: 'eca882ae-e2ad-4442-8c40-017db8647388',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="retired_active_profile_header" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: 'ecadda3e-ccbd-4e8c-8193-937388c191e6',
    deliveryNote: '060c4a90-1783-476f-877d-378505af4ced',
    pickingLine: '2f05e0ae-f64c-4fa2-8d08-52f9556bb204',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_lines.pick" method="post" path="/companies/{company}/delivery-notes/{delivery_note}/picking-lines/{picking_line}/pick" example="unsupported_api_version" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest(
    company: '836c98f8-a91d-4039-9901-3b102b86a920',
    deliveryNote: '29509664-4239-480d-b50e-f4be19521273',
    pickingLine: '39d27ce4-e226-4352-bb14-53e8ddd9108f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\MarkPickingLineRequest(
        pickedQuantity: 9288.68,
    ),
);

$response = $sdk->deliveryNotes->pickingLines->publicApiV1DeliveryNotesPickingLinesPick(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1DeliveryNotesPickingLinesPickRequest](../../Models/Operations/PublicApiV1DeliveryNotesPickingLinesPickRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1DeliveryNotesPickingLinesPickResponse](../../Models/Operations/PublicApiV1DeliveryNotesPickingLinesPickResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
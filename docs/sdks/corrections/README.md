# Ticketbai.Records.Corrections

## Overview

### Available Operations

* [publicApiV1TicketbaiRecordsCorrectionsCreate](#publicapiv1ticketbairecordscorrectionscreate) - Correct a TicketBAI record
* [publicApiV1TicketbaiRecordsCorrectionsList](#publicapiv1ticketbairecordscorrectionslist) - List the corrections of a TicketBAI record

## publicApiV1TicketbaiRecordsCorrectionsCreate

Create a correction of a rejected or accepted-with-warnings record: `kind` (`subsanacion`, `modificacion` or `subsanacion_anulacion`) and the `changes` the file admits.
- Irreversible: a new signed file is added to the chain; send an `Idempotency-Key`. Returns 202 with the correction `pending`.
- 422 `business_rule_violation` with a subcode (`record_state_not_correctable`, `correction_in_progress`, `requires_corrective_invoice`, `invalid_correction_value`…).

### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.ticketbai.records.corrections.create" method="post" path="/companies/{company}/ticketbai/records/{record}/corrections" example="missing_api_key" -->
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

$request = new Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateRequest(
    company: '1e47c546-fb31-4367-a2c8-869fd322e756',
    record: '7a49edc2-9742-4581-9ef1-2863f3095b60',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateTicketBaiCorrectionV1Request(
        kind: '<value>',
    ),
);

$response = $sdk->ticketbai->records->corrections->publicApiV1TicketbaiRecordsCorrectionsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="public-api.v1.ticketbai.records.corrections.create" method="post" path="/companies/{company}/ticketbai/records/{record}/corrections" example="success" -->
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

$request = new Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateRequest(
    company: '4b5d7316-6cf9-4318-9f7e-03866b852457',
    record: '13824b58-6731-4f8f-a9d8-6070930b29e5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\CreateTicketBaiCorrectionV1Request(
        kind: '<value>',
    ),
);

$response = $sdk->ticketbai->records->corrections->publicApiV1TicketbaiRecordsCorrectionsCreate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                        | Type                                                                                                                                             | Required                                                                                                                                         | Description                                                                                                                                      |
| ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                       | [Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateRequest](../../Models/Operations/PublicApiV1TicketbaiRecordsCorrectionsCreateRequest.md) | :heavy_check_mark:                                                                                                                               | The request object to use for the request.                                                                                                       |

### Response

**[?Operations\PublicApiV1TicketbaiRecordsCorrectionsCreateResponse](../../Models/Operations/PublicApiV1TicketbaiRecordsCorrectionsCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1TicketbaiRecordsCorrectionsList

List the corrections of one record, from the oldest to the newest: `kind`, `status`, `submitted_at` and the answer of the tax authority (`response.code` and `response.messages`).

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.ticketbai.records.corrections.list" method="get" path="/companies/{company}/ticketbai/records/{record}/corrections" example="success" -->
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



$response = $sdk->ticketbai->records->corrections->publicApiV1TicketbaiRecordsCorrectionsList(
    company: 'bfc4caae-75b7-4a29-a44d-7b74f433fde1',
    record: 'c65c3eae-6932-4434-bf57-dbefc431a5eb',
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
| `record`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the TicketBAI record.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1TicketbaiRecordsCorrectionsListResponse](../../Models/Operations/PublicApiV1TicketbaiRecordsCorrectionsListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 400, 401, 403, 404, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
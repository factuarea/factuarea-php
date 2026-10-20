# DeliveryNotes.PickingQueue

## Overview

### Available Operations

* [publicApiV1DeliveryNotesPickingQueueList](#publicapiv1deliverynotespickingqueuelist) - List the delivery note picking queue

## publicApiV1DeliveryNotesPickingQueueList

List the warehouse work queue with cursor-based pagination: by default the delivery notes with a picking list open.
- `list_state=not_started` lists the notes still to start (physical status `pending`, no list and not cancelled), and `list_state=all` both groups.
- Filter by fulfilment status, carrier, origin warehouse and source sales order; ids of another company return an empty page.
- Items carry only the note id and number, fulfilment status with label, and the warehouse and sales order ids.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.delivery_notes.picking_queue.list" method="get" path="/companies/{company}/delivery-notes/picking-queue" -->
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

$request = new Operations\PublicApiV1DeliveryNotesPickingQueueListRequest(
    company: 'f7c30dfb-4465-4d4e-abe9-ba9e78189c02',
    sort: Operations\PublicApiV1DeliveryNotesPickingQueueListSort::MinusDeliveryDate,
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->deliveryNotes->pickingQueue->publicApiV1DeliveryNotesPickingQueueList(
    request: $request
);

if ($response->paginatedList !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                | Type                                                                                                                                     | Required                                                                                                                                 | Description                                                                                                                              |
| ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                               | [Operations\PublicApiV1DeliveryNotesPickingQueueListRequest](../../Models/Operations/PublicApiV1DeliveryNotesPickingQueueListRequest.md) | :heavy_check_mark:                                                                                                                       | The request object to use for the request.                                                                                               |

### Response

**[?Operations\PublicApiV1DeliveryNotesPickingQueueListResponse](../../Models/Operations/PublicApiV1DeliveryNotesPickingQueueListResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
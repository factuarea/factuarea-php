# ReorderSuggestionStock

Detailed stock of the target, in BASE units, from the same reader as the public stock availability; `null` without `include=stock` or for a variant target.


## Fields

| Field                                                                   | Type                                                                    | Required                                                                | Description                                                             |
| ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| `physical`                                                              | *string*                                                                | :heavy_check_mark:                                                      | Physical stock on hand.                                                 |
| `reserved`                                                              | *string*                                                                | :heavy_check_mark:                                                      | Committed by live reservations.                                         |
| `inDeliveryNotes`                                                       | *string*                                                                | :heavy_check_mark:                                                      | Committed in delivery notes of sales orders not delivered yet.          |
| `committed`                                                             | *string*                                                                | :heavy_check_mark:                                                      | Total committed: reserved plus in delivery notes.                       |
| `available`                                                             | *string*                                                                | :heavy_check_mark:                                                      | Physical minus committed; it can be negative.                           |
| `inTransit`                                                             | *string*                                                                | :heavy_check_mark:                                                      | Shipped by a transfer between warehouses and not received yet.          |
| `byWarehouse`                                                           | array<[Components\ByWarehouse](../../Models/Components/ByWarehouse.md)> | :heavy_check_mark:                                                      | The same figures per warehouse.                                         |
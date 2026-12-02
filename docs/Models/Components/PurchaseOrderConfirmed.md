# PurchaseOrderConfirmed

Confirmation of the order by the supplier. The delivery date the supplier gave, when it was sent, is `expected_date` of the order. `null` while it has not happened.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `at`                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                 | :heavy_check_mark:                                                                            | When it happened (ISO 8601).                                                                  |
| `by`                                                                                          | [Components\PurchaseOrderConfirmedBy](../../Models/Components/PurchaseOrderConfirmedBy.md)    | :heavy_check_mark:                                                                            | User who did it, or `null` when it was a credential without a user or no author was recorded. |
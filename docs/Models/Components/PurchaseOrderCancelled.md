# PurchaseOrderCancelled

Cancellation of the order, with the reason given, if any. `null` while it has not happened.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `at`                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                 | :heavy_check_mark:                                                                            | When it happened (ISO 8601).                                                                  |
| `by`                                                                                          | [Components\PurchaseOrderCancelledBy](../../Models/Components/PurchaseOrderCancelledBy.md)    | :heavy_check_mark:                                                                            | User who did it, or `null` when it was a credential without a user or no author was recorded. |
| `reason`                                                                                      | *string*                                                                                      | :heavy_check_mark:                                                                            | Reason given when cancelling, or `null` when none was given.                                  |
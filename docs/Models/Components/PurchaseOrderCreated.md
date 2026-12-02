# PurchaseOrderCreated

Creation of the order. `null` when neither the moment nor the user who created it is recorded (orders created before the trace existed). `null` while it has not happened.


## Fields

| Field                                                                                                    | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `at`                                                                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                            | :heavy_check_mark:                                                                                       | When it happened (ISO 8601).                                                                             |
| `by`                                                                                                     | [Components\PurchaseOrderLifecycleCreatedBy](../../Models/Components/PurchaseOrderLifecycleCreatedBy.md) | :heavy_check_mark:                                                                                       | User who did it, or `null` when it was a credential without a user or no author was recorded.            |
# PurchaseOrderCancelBlockedReason

Why the order cannot be cancelled, with the same guards and in the same order as the cancellation itself: `billed` (the supplier invoice already closed it), `posted_receipts` (goods were already posted into the warehouse) or `terminal` (it is already cancelled). `null` when it can be cancelled.


## Values

| Name             | Value            |
| ---------------- | ---------------- |
| `Billed`         | billed           |
| `PostedReceipts` | posted_receipts  |
| `Terminal`       | terminal         |
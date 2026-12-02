# GoodsReceiptCancelBlockedReason

Why the receipt cannot be cancelled, when `can_cancel` is `false`: the order is billed, it was closed short, or what this receipt brought is already invoiced. `null` when it can be cancelled or outside the detail.


## Values

| Name                           | Value                          |
| ------------------------------ | ------------------------------ |
| `PurchaseOrderAlreadyBilled`   | purchase_order_already_billed  |
| `PurchaseOrderClosedShort`     | purchase_order_closed_short    |
| `GoodsReceiptAlreadyInvoiced`  | goods_receipt_already_invoiced |
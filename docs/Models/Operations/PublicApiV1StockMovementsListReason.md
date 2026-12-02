# PublicApiV1StockMovementsListReason

Reason of the movement, from the closed catalog published on each movement as `reason`. A value outside the catalog returns 400. Exact match on `reason`.


## Values

| Name                        | Value                       |
| --------------------------- | --------------------------- |
| `InvoiceSent`               | invoice_sent                |
| `InvoiceAnnulled`           | invoice_annulled            |
| `InvoiceUnsent`             | invoice_unsent              |
| `CorrectiveCreated`         | corrective_created          |
| `DeliveryNoteDelivered`     | delivery_note_delivered     |
| `DeliveryNoteCancelled`     | delivery_note_cancelled     |
| `PurchaseInvoiceRegistered` | purchase_invoice_registered |
| `PurchaseInvoiceReverted`   | purchase_invoice_reverted   |
| `ManualAdjustment`          | manual_adjustment           |
| `Initial`                   | initial                     |
| `BaseUnitReplacementOut`    | base_unit_replacement_out   |
| `BaseUnitReplacementIn`     | base_unit_replacement_in    |
| `GoodsReceiptPosted`        | goods_receipt_posted        |
| `GoodsReceiptReverted`      | goods_receipt_reverted      |
| `StockTransferDispatched`   | stock_transfer_dispatched   |
| `StockTransferReceived`     | stock_transfer_received     |
| `ReturnReceived`            | return_received             |
| `ReturnReverted`            | return_reverted             |
| `StockTransferCancelled`    | stock_transfer_cancelled    |
| `CustomerReturnAdjustment`  | customer_return_adjustment  |
| `InitialSplit`              | initial_split               |
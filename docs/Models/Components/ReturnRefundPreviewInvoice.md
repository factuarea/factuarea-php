# ReturnRefundPreviewInvoice

Invoice the refund would correct: the declared one, otherwise the one saved on the return while it is still a candidate, otherwise the only candidate.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `id`                                                                                          | *string*                                                                                      | :heavy_check_mark:                                                                            | Opaque identifier (UUID v7) of the invoice; it is the `target_invoice_id` the refund expects. |
| `number`                                                                                      | *string*                                                                                      | :heavy_check_mark:                                                                            | Readable number of the invoice.                                                               |
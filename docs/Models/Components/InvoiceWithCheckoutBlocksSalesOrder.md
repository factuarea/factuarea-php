# InvoiceWithCheckoutBlocksSalesOrder

Sales order this invoice comes from, as `{id, number}`, or `null` when it does not come from one. Informational: it is not part of the VERI*FACTU fingerprint nor of the record sent to the tax agency.


## Fields

| Field                                                     | Type                                                      | Required                                                  | Description                                               |
| --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- |
| `id`                                                      | *string*                                                  | :heavy_check_mark:                                        | Opaque identifier (UUID v7) of the sales order.           |
| `number`                                                  | *string*                                                  | :heavy_check_mark:                                        | Number of the sales order, or `null` while it is a draft. |
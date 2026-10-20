# QuoteSalesOrder

Sales order this quote was converted into, as `{id, number}`, or `null` when it was not converted into one. A quote converted into a sales order is in the `converted` status.


## Fields

| Field                                                     | Type                                                      | Required                                                  | Description                                               |
| --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- |
| `id`                                                      | *string*                                                  | :heavy_check_mark:                                        | Opaque identifier (UUID v7) of the sales order.           |
| `number`                                                  | *string*                                                  | :heavy_check_mark:                                        | Number of the sales order, or `null` while it is a draft. |
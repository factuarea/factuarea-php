# DeliveryNoteSalesOrder

Sales order this delivery note serves, as `{id, number}`, or `null` for a delivery note entered by hand or when the reference does not resolve in the company. The internal key is never published.


## Fields

| Field                                                     | Type                                                      | Required                                                  | Description                                               |
| --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- |
| `id`                                                      | *string*                                                  | :heavy_check_mark:                                        | Opaque identifier (UUID v7) of the sales order.           |
| `number`                                                  | *string*                                                  | :heavy_check_mark:                                        | Number of the sales order, or `null` while it is a draft. |
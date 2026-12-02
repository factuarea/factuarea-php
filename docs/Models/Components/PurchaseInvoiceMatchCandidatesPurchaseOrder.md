# PurchaseInvoiceMatchCandidatesPurchaseOrder

The candidate purchase order.


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `id`                                                             | *string*                                                         | :heavy_check_mark:                                               | Opaque identifier (UUID v7) of the purchase order.               |
| `number`                                                         | *string*                                                         | :heavy_check_mark:                                               | Number of the purchase order.                                    |
| `supplierOrderReference`                                         | *string*                                                         | :heavy_check_mark:                                               | Reference the supplier gave to the order, or `null`.             |
| `status`                                                         | *string*                                                         | :heavy_check_mark:                                               | Current status of the order.                                     |
| `statusLabel`                                                    | *string*                                                         | :heavy_check_mark:                                               | Human-readable label of that status.                             |
| `orderDate`                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)    | :heavy_check_mark:                                               | Date of the order (`Y-m-d`).                                     |
| `total`                                                          | *string*                                                         | :heavy_check_mark:                                               | Total of the order, as a decimal string with two decimal places. |
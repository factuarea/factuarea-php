# PurchaseInvoiceMatchCandidatesLastReceipt

The most recent posted goods receipt of the order, or `null` when it has none.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `id`                                                          | *string*                                                      | :heavy_check_mark:                                            | Opaque identifier (UUID v7) of the goods receipt.             |
| `number`                                                      | *string*                                                      | :heavy_check_mark:                                            | Number of the goods receipt.                                  |
| `receivedOn`                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Day the goods were received (`Y-m-d`).                        |
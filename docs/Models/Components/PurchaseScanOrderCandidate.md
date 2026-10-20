# PurchaseScanOrderCandidate


## Fields

| Field                                                          | Type                                                           | Required                                                       | Description                                                    |
| -------------------------------------------------------------- | -------------------------------------------------------------- | -------------------------------------------------------------- | -------------------------------------------------------------- |
| `id`                                                           | *string*                                                       | :heavy_check_mark:                                             | N/A                                                            |
| `number`                                                       | *string*                                                       | :heavy_check_mark:                                             | N/A                                                            |
| `supplierOrderReference`                                       | *string*                                                       | :heavy_check_mark:                                             | N/A                                                            |
| `status`                                                       | *string*                                                       | :heavy_check_mark:                                             | N/A                                                            |
| `orderDate`                                                    | [\DateTime](https://www.php.net/manual/en/class.datetime.php)  | :heavy_check_mark:                                             | N/A                                                            |
| `total`                                                        | *string*                                                       | :heavy_check_mark:                                             | Decimal amount as a string.                                    |
| `postedReceipts`                                               | *int*                                                          | :heavy_check_mark:                                             | Number of posted goods receipts of the order.                  |
| `pendingToInvoice`                                             | *bool*                                                         | :heavy_check_mark:                                             | True when goods were received and the order is not yet billed. |
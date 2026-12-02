# PurchaseOrderActivityLine


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `productId`                                                      | *string*                                                         | :heavy_check_mark:                                               | Public id (UUID v7) of the product; `null` for a free line.      |
| `productName`                                                    | *string*                                                         | :heavy_check_mark:                                               | N/A                                                              |
| `quantity`                                                       | *string*                                                         | :heavy_check_mark:                                               | Decimal string, purchase unit.                                   |
| `unitCode`                                                       | *string*                                                         | :heavy_check_mark:                                               | Purchase unit code (UN/ECE).                                     |
| `reason`                                                         | *?string*                                                        | :heavy_minus_sign:                                               | Rejections only: catalog code of the rejection (e.g. `damaged`). |
| `note`                                                           | *?string*                                                        | :heavy_minus_sign:                                               | Rejections only: note of the line.                               |
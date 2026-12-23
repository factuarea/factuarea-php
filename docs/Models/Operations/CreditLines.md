# CreditLines

Credit lines.


## Fields

| Field                                       | Type                                        | Required                                    | Description                                 |
| ------------------------------------------- | ------------------------------------------- | ------------------------------------------- | ------------------------------------------- |
| `count`                                     | *int*                                       | :heavy_check_mark:                          | Active credit lines.                        |
| `limit`                                     | *string*                                    | :heavy_check_mark:                          | Sum of their limits, as a decimal string.   |
| `drawn`                                     | *string*                                    | :heavy_check_mark:                          | Sum drawn, as a decimal string.             |
| `available`                                 | *string*                                    | :heavy_check_mark:                          | Sum available, as a decimal string.         |
| `unknownCount`                              | *int*                                       | :heavy_check_mark:                          | Credit lines whose drawn amount is unknown. |
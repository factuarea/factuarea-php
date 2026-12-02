# PurchaseOrderPendingToReceive

What is still to receive. Zero in a draft, a cancelled order, a received or billed order and an order closed short.


## Fields

| Field                                                                                       | Type                                                                                        | Required                                                                                    | Description                                                                                 |
| ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- |
| `linesCount`                                                                                | *int*                                                                                       | :heavy_check_mark:                                                                          | Number of lines with something in this situation.                                           |
| `amount`                                                                                    | *string*                                                                                    | :heavy_check_mark:                                                                          | Amount of what is in this situation, with VAT, as a decimal string with two decimal places. |
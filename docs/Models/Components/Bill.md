# Bill

Orders with goods received that are not matched with an invoice yet, or with an invoice in deviation (`pending=bill`).


## Fields

| Field                                                                             | Type                                                                              | Required                                                                          | Description                                                                       |
| --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- |
| `ordersCount`                                                                     | *int*                                                                             | :heavy_check_mark:                                                                | Number of orders.                                                                 |
| `amount`                                                                          | *string*                                                                          | :heavy_check_mark:                                                                | Amount that can be invoiced now: what was received and not yet matched, with VAT. |
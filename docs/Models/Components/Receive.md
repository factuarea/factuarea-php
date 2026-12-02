# Receive

Orders waiting for goods (`pending=receive`): sent, confirmed or partially received with some line still pending.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `ordersCount`                                                     | *int*                                                             | :heavy_check_mark:                                                | Number of orders.                                                 |
| `amount`                                                          | *string*                                                          | :heavy_check_mark:                                                | Amount still to receive (what is pending of each line, with VAT). |
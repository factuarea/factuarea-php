# WebPayment

`sales_order.confirmed` of an order of the web shop confirmed by its payment: the saved payment.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `paidAt`                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_minus_sign:                                            | N/A                                                           |
| `amount`                                                      | *?string*                                                     | :heavy_minus_sign:                                            | Amount paid, decimal string with two decimal places.          |
| `method`                                                      | *?string*                                                     | :heavy_minus_sign:                                            | Payment method, when known (e.g. `card`).                     |
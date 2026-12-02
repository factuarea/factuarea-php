# SalesOrderReason

Reason of the return: the one declared on the return or, when it declares none, the one shared by all its lines. `null` when the lines return for different reasons, and for a delivery note or an invoice.


## Values

| Name                  | Value                 |
| --------------------- | --------------------- |
| `MerchandiseReturned` | merchandise_returned  |
| `OrderCancelled`      | order_cancelled       |
| `CustomerRequest`     | customer_request      |
| `ProductDefective`    | product_defective     |
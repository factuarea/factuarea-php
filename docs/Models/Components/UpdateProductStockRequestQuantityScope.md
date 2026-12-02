# UpdateProductStockRequestQuantityScope

What `stock` refers to. `total` (default) applies the operation to the total balance of the product or variant, as before. `warehouse` applies it to the balance of the warehouse in `warehouse_id`, which becomes required: with `set`, `stock` is the final balance of that warehouse; with `increase` or `decrease`, the amount added to or subtracted from it; the total moves by the same amount. Whenever `warehouse_id` is sent, an adjustment that would leave that warehouse below zero is rejected with 422 `business_rule_violation` (subcode `warehouse_stock_cannot_be_negative`).


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Total`     | total       |
| `Warehouse` | warehouse   |
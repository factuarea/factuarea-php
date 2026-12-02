# UpdateQuantityScope

Scope of this adjustment, `total` or `warehouse`; it overrides the common one. With `warehouse`, `stock` is the final balance (`set`) or the amount to add or subtract in the `warehouse_id` of the entry. An entry that names a warehouse and would leave it below zero rejects the whole batch with 422 `business_rule_violation` (subcode `warehouse_stock_cannot_be_negative`): nothing is applied.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Total`     | total       |
| `Warehouse` | warehouse   |
# BulkUpdateProductStockRequestQuantityScope

Optional scope common to every entry: `total` (default) or `warehouse`. The `quantity_scope` of an entry takes precedence; an entry whose effective scope is `warehouse` must carry its own `warehouse_id` (422 on `updates.N.warehouse_id` otherwise).


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Total`     | total       |
| `Warehouse` | warehouse   |
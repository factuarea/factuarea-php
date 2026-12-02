# BulkUpdateProductStockRequestAdjustmentReason

Optional reason common to every entry of the batch, from the same catalog as the single adjustment: `count`, `breakage`, `expired`, `loss`, `own_use`, `entry_error`, `goods_in` or `other`. The `adjustment_reason` of an entry takes precedence. Omitted everywhere, the movements are recorded without a reason.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Count`      | count        |
| `Breakage`   | breakage     |
| `Expired`    | expired      |
| `Loss`       | loss         |
| `OwnUse`     | own_use      |
| `EntryError` | entry_error  |
| `GoodsIn`    | goods_in     |
| `Other`      | other        |
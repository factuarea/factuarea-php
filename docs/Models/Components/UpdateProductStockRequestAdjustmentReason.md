# UpdateProductStockRequestAdjustmentReason

Optional reason of the manual adjustment, recorded on its stock movement and published there as `adjustment_reason`: `count` (stock count), `breakage`, `expired`, `loss`, `own_use`, `entry_error` (correction of an earlier entry), `goods_in` (goods received without a purchase document) or `other`. Omitted or `null`, the movement is recorded without a reason, as before. Any other value is rejected with 422.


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
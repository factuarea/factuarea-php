# AutomationCatalogEntityType

Kind of company record an identifier parameter points to, so a client can offer a picker of that record instead of a free-text identifier. Present only on parameters that reference one of these records, as the last key of the descriptor; absent (never `null`) on every other parameter. It does not replace the ownership check: a value that does not belong to your company is still rejected when the rule is saved.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Warehouse` | warehouse   |
| `Supplier`  | supplier    |
| `Store`     | store       |
| `PriceList` | price_list  |
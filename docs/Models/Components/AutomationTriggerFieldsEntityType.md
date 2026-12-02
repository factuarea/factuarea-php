# AutomationTriggerFieldsEntityType

Kind of record the field references, so a client can offer a picker instead of a free-text value: `warehouse` (its value is the UUID v7 of one of your warehouses) or `channel` (a sales-order channel such as `manual`, `store`, `storefront` or `api`). `null` for a free value. Always present.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Warehouse` | warehouse   |
| `Channel`   | channel     |
# ReorderSuggestionCreatedOrderWarehouse

Destination warehouse of the draft. Each item resolves it in this order: its own `warehouse_id`, the `warehouse_id` of the request, the preferred warehouse of the product (skipped when archived) and the default warehouse of the company. Drafts are grouped by supplier and destination warehouse. `null` when no step yields an active warehouse: the acceptance never creates a warehouse.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `id`                                          | *string*                                      | :heavy_check_mark:                            | Opaque identifier (UUID v7) of the warehouse. |
| `code`                                        | *string*                                      | :heavy_check_mark:                            | Code of the warehouse.                        |
| `name`                                        | *string*                                      | :heavy_check_mark:                            | Name of the warehouse.                        |
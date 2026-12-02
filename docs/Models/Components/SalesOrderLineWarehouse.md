# SalesOrderLineWarehouse

Warehouse of the reservation; `null` when the line has no live reservation or the company keeps no stock per warehouse.


## Fields

| Field                                 | Type                                  | Required                              | Description                           |
| ------------------------------------- | ------------------------------------- | ------------------------------------- | ------------------------------------- |
| `id`                                  | *string*                              | :heavy_check_mark:                    | Public id (UUID v7) of the warehouse. |
| `code`                                | *string*                              | :heavy_check_mark:                    | Code of the warehouse.                |
| `name`                                | *string*                              | :heavy_check_mark:                    | Name of the warehouse.                |
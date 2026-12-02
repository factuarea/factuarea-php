# DefaultWarehouse

Default warehouse of the company: the last step of the destination of a draft accepted from this report, used when neither the request nor the item names a warehouse and the product has no preferred one; `null` when the company has none.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `id`                                          | *string*                                      | :heavy_check_mark:                            | Opaque identifier (UUID v7) of the warehouse. |
| `code`                                        | *string*                                      | :heavy_check_mark:                            | Code of the warehouse.                        |
| `name`                                        | *string*                                      | :heavy_check_mark:                            | Name of the warehouse.                        |
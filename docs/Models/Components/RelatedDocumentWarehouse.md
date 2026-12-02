# RelatedDocumentWarehouse

Warehouse the delivery note ships from. `null` for an invoice, a return, or a delivery note without warehouse.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `id`                                          | *string*                                      | :heavy_check_mark:                            | Opaque identifier (UUID v7) of the warehouse. |
| `code`                                        | *string*                                      | :heavy_check_mark:                            | Code of the warehouse.                        |
| `name`                                        | *string*                                      | :heavy_check_mark:                            | Name of the warehouse.                        |
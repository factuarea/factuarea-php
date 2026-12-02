# DeliveryNoteWarehouse

Warehouse the goods of this delivery note leave from, as `{id, name}`, or `null` when the delivery note does not pin one or the reference does not resolve in the company.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `id`                                          | *string*                                      | :heavy_check_mark:                            | Opaque identifier (UUID v7) of the warehouse. |
| `name`                                        | *string*                                      | :heavy_check_mark:                            | Name of the warehouse.                        |
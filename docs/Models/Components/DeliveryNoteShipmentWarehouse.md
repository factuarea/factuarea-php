# DeliveryNoteShipmentWarehouse

Warehouse the goods come out of, with its code and name so a shipment screen does not need a second read, or `null` when the delivery note does not pin one.


## Fields

| Field                               | Type                                | Required                            | Description                         |
| ----------------------------------- | ----------------------------------- | ----------------------------------- | ----------------------------------- |
| `id`                                | *string*                            | :heavy_check_mark:                  | Opaque identifier of the warehouse. |
| `code`                              | *string*                            | :heavy_check_mark:                  | Code of the warehouse.              |
| `name`                              | *string*                            | :heavy_check_mark:                  | Name of the warehouse.              |
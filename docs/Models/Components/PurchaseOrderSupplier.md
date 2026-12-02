# PurchaseOrderSupplier

Supplier of the order. `id` is `null` when the order has no supplier contact.


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `id`                                                            | *string*                                                        | :heavy_check_mark:                                              | Opaque identifier (UUID v7) of the supplier contact, or `null`. |
| `name`                                                          | *string*                                                        | :heavy_check_mark:                                              | Name of the supplier.                                           |
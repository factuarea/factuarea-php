# ReorderDraftPlanSupplier

Supplier of the draft.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `id`                                                              | *string*                                                          | :heavy_check_mark:                                                | Opaque identifier (UUID v7) of the supplier contact.              |
| `name`                                                            | *string*                                                          | :heavy_check_mark:                                                | Name of the supplier.                                             |
| `taxId`                                                           | *string*                                                          | :heavy_check_mark:                                                | Tax identifier (NIF) of the supplier, or `null` when it has none. |
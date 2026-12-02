# PurchaseOrderReceivingPlanLocation

An active location of the warehouse of the plan.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `id`                                                              | *string*                                                          | :heavy_check_mark:                                                | Opaque identifier (UUID v7) of the location.                      |
| `code`                                                            | *string*                                                          | :heavy_check_mark:                                                | Code of the location.                                             |
| `name`                                                            | *string*                                                          | :heavy_check_mark:                                                | Name of the location.                                             |
| `parentId`                                                        | *string*                                                          | :heavy_check_mark:                                                | Identifier of the parent location, or `null` for a top-level one. |
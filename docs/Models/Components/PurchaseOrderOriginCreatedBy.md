# PurchaseOrderOriginCreatedBy

User who created the order, or `null` when it was written by a credential without a user or when no author was recorded (orders created before the trace existed).


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `id`                                                            | *string*                                                        | :heavy_check_mark:                                              | Public identifier (UUID v7) of the user. Never an internal key. |
| `name`                                                          | *string*                                                        | :heavy_check_mark:                                              | Name of the user.                                               |
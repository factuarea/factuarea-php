# PurchaseOrderLifecycleCreatedBy

User who did it, or `null` when it was a credential without a user or no author was recorded.


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `id`                                                            | *string*                                                        | :heavy_check_mark:                                              | Public identifier (UUID v7) of the user. Never an internal key. |
| `name`                                                          | *string*                                                        | :heavy_check_mark:                                              | Name of the user.                                               |
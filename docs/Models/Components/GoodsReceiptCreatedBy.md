# GoodsReceiptCreatedBy

User who registered the receipt, or `null` when it was the system, a credential without a user, or a user who no longer belongs to the company.


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `id`                                                            | *string*                                                        | :heavy_check_mark:                                              | Public identifier (UUID v7) of the user. Never an internal key. |
| `name`                                                          | *string*                                                        | :heavy_check_mark:                                              | Name of the user.                                               |
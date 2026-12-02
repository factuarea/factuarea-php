# PreviouslyLinkedOrder

The order this invoice was last unlinked from, with its current status, or `null` when it is linked to one or was never unlinked.


## Fields

| Field                                                                           | Type                                                                            | Required                                                                        | Description                                                                     |
| ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- |
| `id`                                                                            | *string*                                                                        | :heavy_check_mark:                                                              | Opaque identifier (UUID v7) of that purchase order.                             |
| `number`                                                                        | *string*                                                                        | :heavy_check_mark:                                                              | Number of that purchase order.                                                  |
| `status`                                                                        | *string*                                                                        | :heavy_check_mark:                                                              | Current status of that purchase order, or `null` when it is no longer readable. |
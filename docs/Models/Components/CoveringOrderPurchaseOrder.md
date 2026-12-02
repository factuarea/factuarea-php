# CoveringOrderPurchaseOrder

The open purchase order, by its public identifier, number and status.


## Fields

| Field                                                                            | Type                                                                             | Required                                                                         | Description                                                                      |
| -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `id`                                                                             | *string*                                                                         | :heavy_check_mark:                                                               | Opaque identifier (UUID v7) of the purchase order.                               |
| `number`                                                                         | *string*                                                                         | :heavy_check_mark:                                                               | Number of the purchase order.                                                    |
| `status`                                                                         | [Components\CoveringOrderStatus](../../Models/Components/CoveringOrderStatus.md) | :heavy_check_mark:                                                               | Status of the purchase order: only open orders bring goods.                      |
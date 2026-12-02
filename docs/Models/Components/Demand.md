# Demand

Sales demand not covered by any reservation; `null` without `include=demand` or when the key does not also cover `sales_orders:read`. Zeros (never `null`) when nothing is pending.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `totalShortQuantity`                                                                          | *string*                                                                                      | :heavy_check_mark:                                                                            | Quantity that confirmed sales orders still need and nothing reserves, in BASE units.          |
| `uncoveredQuantity`                                                                           | *string*                                                                                      | :heavy_check_mark:                                                                            | The part of that demand that not even `incoming.total_quantity` covers: never below zero.     |
| `orders`                                                                                      | array<[Components\ReorderSuggestionOrder](../../Models/Components/ReorderSuggestionOrder.md)> | :heavy_check_mark:                                                                            | Up to five of those sales orders, by expected delivery date; the total counts all of them.    |
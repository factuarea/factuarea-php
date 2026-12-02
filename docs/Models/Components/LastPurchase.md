# LastPurchase

The most recent purchase order line (not cancelled) bought with this offer, or `null` when it was never used.


## Fields

| Field                                                                                        | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `purchaseOrder`                                                                              | [Components\LastPurchasePurchaseOrder](../../Models/Components/LastPurchasePurchaseOrder.md) | :heavy_check_mark:                                                                           | N/A                                                                                          |
| `date`                                                                                       | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                | :heavy_check_mark:                                                                           | Order date of that purchase (`YYYY-MM-DD`).                                                  |
| `unitPrice`                                                                                  | *string*                                                                                     | :heavy_check_mark:                                                                           | Unit cost of that line in the purchase unit, four decimal places.                            |
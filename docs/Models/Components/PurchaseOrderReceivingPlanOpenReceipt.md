# PurchaseOrderReceivingPlanOpenReceipt

A goods receipt of this order and warehouse that is still `created`: somebody else is counting the same goods.


## Fields

| Field                                                                          | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `id`                                                                           | *string*                                                                       | :heavy_check_mark:                                                             | Opaque identifier (UUID v7) of the goods receipt.                              |
| `number`                                                                       | *string*                                                                       | :heavy_check_mark:                                                             | Number of the goods receipt.                                                   |
| `createdAt`                                                                    | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                  | :heavy_check_mark:                                                             | When it was registered, ISO 8601.                                              |
| `linesCounted`                                                                 | *int*                                                                          | :heavy_check_mark:                                                             | Lines of that receipt with an accepted or rejected quantity greater than zero. |
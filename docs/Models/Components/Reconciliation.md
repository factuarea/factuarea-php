# Reconciliation

The charge of the bank statement the order was reconciled with; `null` while it is not reconciled.


## Fields

| Field                                                                       | Type                                                                        | Required                                                                    | Description                                                                 |
| --------------------------------------------------------------------------- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
| `reconciledAt`                                                              | [\DateTime](https://www.php.net/manual/en/class.datetime.php)               | :heavy_check_mark:                                                          | When it was reconciled (ISO 8601).                                          |
| `allocationId`                                                              | *string*                                                                    | :heavy_check_mark:                                                          | Identifier (UUID v7) of the allocation of the bank movement that closed it. |
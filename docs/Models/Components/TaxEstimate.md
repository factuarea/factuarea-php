# TaxEstimate

Tax estimate of the quarter: whether there is data, its amount, the deadline and when it was computed.


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `available`                                                     | *bool*                                                          | :heavy_check_mark:                                              | Whether there is a tax estimate.                                |
| `amount`                                                        | *string*                                                        | :heavy_check_mark:                                              | Estimated amount, as a decimal string; `null` without data.     |
| `dueDate`                                                       | [\DateTime](https://www.php.net/manual/en/class.datetime.php)   | :heavy_check_mark:                                              | Deadline of the quarter; `null` without data.                   |
| `computedAt`                                                    | [\DateTime](https://www.php.net/manual/en/class.datetime.php)   | :heavy_check_mark:                                              | When the estimate was computed (ISO 8601); `null` without data. |
# LowBalance

Low balance: whether it is breached, the lowest balance measured and the date of the data.


## Fields

| Field                                                                              | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `triggered`                                                                        | *bool*                                                                             | :heavy_check_mark:                                                                 | Whether the low-balance rule is breached.                                          |
| `value`                                                                            | *string*                                                                           | :heavy_check_mark:                                                                 | Lowest balance measured, as a decimal string; `null` without `bank_balances:read`. |
| `asOf`                                                                             | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                      | :heavy_check_mark:                                                                 | Date of the data.                                                                  |
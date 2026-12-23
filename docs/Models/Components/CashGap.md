# CashGap

Forecast cash gap: whether it is breached, the projected minimum and the date of the data.


## Fields

| Field                                                                        | Type                                                                         | Required                                                                     | Description                                                                  |
| ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `triggered`                                                                  | *bool*                                                                       | :heavy_check_mark:                                                           | Whether the cash-gap rule is breached.                                       |
| `value`                                                                      | *string*                                                                     | :heavy_check_mark:                                                           | Projected minimum, as a decimal string; `null` without `bank_balances:read`. |
| `asOf`                                                                       | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                | :heavy_check_mark:                                                           | Date of the data.                                                            |
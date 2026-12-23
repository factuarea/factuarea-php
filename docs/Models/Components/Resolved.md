# Resolved

Only in the comparison of a forecast: what the adjustment points to. `label` always and, in the one that removes an item, its `amount` and `date`; `null` when it resolves to nothing.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `label`                                                       | *string*                                                      | :heavy_check_mark:                                            | Label of the item or document the adjustment points to.       |
| `amount`                                                      | *?string*                                                     | :heavy_minus_sign:                                            | Amount of the item left out, signed, as a decimal string.     |
| `date`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_minus_sign:                                            | Date of the item left out.                                    |
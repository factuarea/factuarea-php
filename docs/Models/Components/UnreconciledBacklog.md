# UnreconciledBacklog

Unreconciled movements: whether it is breached, the live count, the signed sum and the date of the data.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `triggered`                                                   | *bool*                                                        | :heavy_check_mark:                                            | Whether the unreconciled-movements rule is breached.          |
| `count`                                                       | *int*                                                         | :heavy_check_mark:                                            | Unreconciled movements.                                       |
| `total`                                                       | *string*                                                      | :heavy_check_mark:                                            | Signed sum of their amounts, as a decimal string.             |
| `asOf`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Date of the data.                                             |
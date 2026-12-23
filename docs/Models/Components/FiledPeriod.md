# FiledPeriod

Warning when the quarter of the expense already has its tax return filed; `null` otherwise.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `year`                                                        | *int*                                                         | :heavy_check_mark:                                            | Year of the filed quarter.                                    |
| `quarter`                                                     | *int*                                                         | :heavy_check_mark:                                            | Filed quarter, from 1 to 4.                                   |
| `filedOn`                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Date the return was filed, or `null`.                         |
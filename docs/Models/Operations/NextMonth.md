# NextMonth

Installments due in the next calendar month.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `from`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | First day of the month (`YYYY-MM-DD`).                        |
| `to`                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Last day of the month (`YYYY-MM-DD`).                         |
| `count`                                                       | *int*                                                         | :heavy_check_mark:                                            | Installments due.                                             |
| `total`                                                       | *string*                                                      | :heavy_check_mark:                                            | Total of those installments, as a decimal string.             |
| `chargeAccountIds`                                            | array<*string*>                                               | :heavy_check_mark:                                            | Identifiers (UUID v7) of the accounts they are charged to.    |
# ProjectedBalance


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `weekStart`                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)    | :heavy_check_mark:                                               | First day of the week.                                           |
| `weekEnd`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php)    | :heavy_check_mark:                                               | Last day of the week.                                            |
| `balance`                                                        | *string*                                                         | :heavy_check_mark:                                               | Projected balance at the close of the week, as a decimal string. |
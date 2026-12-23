# NextInstallment

Next pending installment; `null` when none is left.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `number`                                                      | *int*                                                         | :heavy_check_mark:                                            | Number of the installment.                                    |
| `dueDate`                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Due date (`YYYY-MM-DD`).                                      |
| `amount`                                                      | *string*                                                      | :heavy_check_mark:                                            | Amount of the installment as a decimal string.                |
# NextCharge

The next installment to be charged; `null` when there is none.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `dueDate`                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Due date (`YYYY-MM-DD`).                                      |
| `loanId`                                                      | *string*                                                      | :heavy_check_mark:                                            | Identifier (UUID v7) of its loan.                             |
| `loanName`                                                    | *string*                                                      | :heavy_check_mark:                                            | Name of its loan.                                             |
| `amount`                                                      | *string*                                                      | :heavy_check_mark:                                            | Amount of the installment, as a decimal string.               |
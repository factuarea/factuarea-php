# Oldest


## Fields

| Field                                                                   | Type                                                                    | Required                                                                | Description                                                             |
| ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| `id`                                                                    | *string*                                                                | :heavy_check_mark:                                                      | Identifier (UUID v7) of the movement.                                   |
| `counterpartyName`                                                      | *string*                                                                | :heavy_check_mark:                                                      | Counterparty as it appears at the bank; `null` when it is not reported. |
| `amount`                                                                | *string*                                                                | :heavy_check_mark:                                                      | Signed amount, as a decimal string.                                     |
| `date`                                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php)           | :heavy_check_mark:                                                      | Operation date.                                                         |
| `ageDays`                                                               | *int*                                                                   | :heavy_check_mark:                                                      | Days between the operation date and the date of the reading.            |
# LargestCharge

The largest single charge of the category in the period; `null` without movements.


## Fields

| Field                                                                | Type                                                                 | Required                                                             | Description                                                          |
| -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- |
| `movementId`                                                         | *string*                                                             | :heavy_check_mark:                                                   | Identifier (UUID v7) of the movement.                                |
| `counterpartyName`                                                   | *string*                                                             | :heavy_check_mark:                                                   | Counterparty of the charge; `null` when the bank does not report it. |
| `amount`                                                             | *string*                                                             | :heavy_check_mark:                                                   | Amount of the charge, positive, as a decimal string.                 |
| `date`                                                               | [\DateTime](https://www.php.net/manual/en/class.datetime.php)        | :heavy_check_mark:                                                   | Date of the charge.                                                  |
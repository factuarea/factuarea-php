# TreasuryAlertRuleSubject

The unusual charge measured; `null` in the other types.


## Fields

| Field                                                                | Type                                                                 | Required                                                             | Description                                                          |
| -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- |
| `counterpartyName`                                                   | *string*                                                             | :heavy_check_mark:                                                   | Counterparty of the charge; `null` when the bank does not report it. |
| `amount`                                                             | *string*                                                             | :heavy_check_mark:                                                   | Amount of the charge, as a decimal string.                           |
| `date`                                                               | [\DateTime](https://www.php.net/manual/en/class.datetime.php)        | :heavy_check_mark:                                                   | Date of the charge.                                                  |
| `multiplier`                                                         | *int*                                                                | :heavy_check_mark:                                                   | How many times the usual amount of that counterparty the charge is.  |
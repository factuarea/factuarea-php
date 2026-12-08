# LroeEntrySummary

Counterparty, number, date and amount of the entry, for lists.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `counterparty`                                                | *string*                                                      | :heavy_check_mark:                                            | Name of the counterparty, or `null`.                          |
| `documentNumber`                                              | *string*                                                      | :heavy_check_mark:                                            | Number of the document, or `null`.                            |
| `date`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Date of the operation, or `null`.                             |
| `amount`                                                      | *string*                                                      | :heavy_check_mark:                                            | Amount as a decimal string with two decimals, or `null`.      |
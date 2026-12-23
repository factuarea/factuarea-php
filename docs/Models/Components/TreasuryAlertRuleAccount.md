# TreasuryAlertRuleAccount

The account watched: id, name, last four characters of the IBAN and BIC, never the full IBAN; `null` when the rule covers every account.


## Fields

| Field                                                    | Type                                                     | Required                                                 | Description                                              |
| -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- |
| `id`                                                     | *string*                                                 | :heavy_check_mark:                                       | Identifier (UUID v7) of the treasury account.            |
| `name`                                                   | *string*                                                 | :heavy_check_mark:                                       | Name of the account.                                     |
| `ibanLast4`                                              | *string*                                                 | :heavy_check_mark:                                       | Last four characters of the IBAN; `null` for a cash box. |
| `bic`                                                    | *string*                                                 | :heavy_check_mark:                                       | BIC of the account; `null` when it has none.             |
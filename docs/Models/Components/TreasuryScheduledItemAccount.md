# TreasuryScheduledItemAccount

The account of the item: its id, name and the last four characters of its IBAN (never the full IBAN); `null` when it has no account.


## Fields

| Field                                                    | Type                                                     | Required                                                 | Description                                              |
| -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- | -------------------------------------------------------- |
| `id`                                                     | *string*                                                 | :heavy_check_mark:                                       | Identifier (UUID v7) of the treasury account.            |
| `name`                                                   | *string*                                                 | :heavy_check_mark:                                       | Name of the account.                                     |
| `ibanLast4`                                              | *string*                                                 | :heavy_check_mark:                                       | Last four characters of the IBAN; `null` for a cash box. |
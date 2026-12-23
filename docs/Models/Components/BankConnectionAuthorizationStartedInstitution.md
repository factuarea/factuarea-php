# BankConnectionAuthorizationStartedInstitution

The bank: it has no identifier of its own, it is identified by its name and country.


## Fields

| Field                                                     | Type                                                      | Required                                                  | Description                                               |
| --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- | --------------------------------------------------------- |
| `name`                                                    | *string*                                                  | :heavy_check_mark:                                        | Name of the bank, as the bank listing returns it.         |
| `country`                                                 | *string*                                                  | :heavy_check_mark:                                        | ISO 3166-1 alpha-2 country code of the bank, in capitals. |
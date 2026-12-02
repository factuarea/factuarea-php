# PurchaseOrderMatchInvoiceCreatedBy

Who scanned the invoice, or `null` when it did not come from the scanner, arrived by email or the person is not a member.


## Fields

| Field                                                                                                       | Type                                                                                                        | Required                                                                                                    | Description                                                                                                 |
| ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| `id`                                                                                                        | *string*                                                                                                    | :heavy_check_mark:                                                                                          | Public identifier (UUID v7) of the person, or `null` when it was an API key or the person no longer exists. |
| `name`                                                                                                      | *string*                                                                                                    | :heavy_check_mark:                                                                                          | Name of the person, or the name of the API key when an integration decided.                                 |
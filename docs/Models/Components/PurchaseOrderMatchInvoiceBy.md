# PurchaseOrderMatchInvoiceBy

Who decided: a person, or an API key by its name with `id` `null`; `null` when no author is recorded.


## Fields

| Field                                                                                                       | Type                                                                                                        | Required                                                                                                    | Description                                                                                                 |
| ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| `id`                                                                                                        | *string*                                                                                                    | :heavy_check_mark:                                                                                          | Public identifier (UUID v7) of the person, or `null` when it was an API key or the person no longer exists. |
| `name`                                                                                                      | *string*                                                                                                    | :heavy_check_mark:                                                                                          | Name of the person, or the name of the API key when an integration decided.                                 |
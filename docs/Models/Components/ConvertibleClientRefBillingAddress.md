# ConvertibleClientRefBillingAddress

Postal address of the customer record, which the converted order is invoiced to, or `null` when the record has no usable address.


## Fields

| Field                                                 | Type                                                  | Required                                              | Description                                           |
| ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- | ----------------------------------------------------- |
| `line1`                                               | *string*                                              | :heavy_check_mark:                                    | Street and number, or `null` when not recorded.       |
| `line2`                                               | *string*                                              | :heavy_check_mark:                                    | Additional address line, or `null` when not recorded. |
| `city`                                                | *string*                                              | :heavy_check_mark:                                    | Town or city, or `null` when not recorded.            |
| `province`                                            | *string*                                              | :heavy_check_mark:                                    | Province, or `null` when not recorded.                |
| `postalCode`                                          | *string*                                              | :heavy_check_mark:                                    | Postal code, or `null` when not recorded.             |
| `country`                                             | *string*                                              | :heavy_check_mark:                                    | Country as an ISO 3166-1 alpha-2 code.                |
# CarrierAddress

Postal address of the carrier. The whole OBJECT is ABSENT, not `null`, when none of its fields is recorded. The line goes together with the city.


## Fields

| Field                                                           | Type                                                            | Required                                                        | Description                                                     |
| --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- | --------------------------------------------------------------- |
| `line`                                                          | *string*                                                        | :heavy_check_mark:                                              | Street and number, or `null`.                                   |
| `postalCode`                                                    | *string*                                                        | :heavy_check_mark:                                              | Postal code, or `null`.                                         |
| `city`                                                          | *string*                                                        | :heavy_check_mark:                                              | City, or `null`.                                                |
| `province`                                                      | *string*                                                        | :heavy_check_mark:                                              | Province, or `null`.                                            |
| `country`                                                       | *string*                                                        | :heavy_check_mark:                                              | Country as an ISO 3166-1 alpha-2 code in upper case, or `null`. |
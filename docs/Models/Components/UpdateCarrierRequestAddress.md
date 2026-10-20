# UpdateCarrierRequestAddress

Postal address of the carrier. Sending it REPLACES the whole block and `null` withdraws it: a key you leave out inside the block ends up empty rather than keeping its previous value, and omitting the block keeps the current address. The street line and the city travel together, so a block with only one of them is rejected with 422 naming the missing one.


## Fields

| Field                                                   | Type                                                    | Required                                                | Description                                             |
| ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- |
| `line`                                                  | *?string*                                               | :heavy_minus_sign:                                      | Street line. Must travel together with `address.city`   |
| `postalCode`                                            | *?string*                                               | :heavy_minus_sign:                                      | Postal code                                             |
| `city`                                                  | *?string*                                               | :heavy_minus_sign:                                      | City. Must travel together with `address.line`          |
| `province`                                              | *?string*                                               | :heavy_minus_sign:                                      | Province                                                |
| `country`                                               | *?string*                                               | :heavy_minus_sign:                                      | Country as an ISO 3166-1 alpha-2 code, for example `ES` |
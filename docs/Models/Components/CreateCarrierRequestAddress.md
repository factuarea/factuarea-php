# CreateCarrierRequestAddress

Postal address of the carrier, with the keys `line`, `postal_code`, `city`, `province` and `country` (ISO 3166-1 alpha-2, for example `ES`), published back under the same keys. Optional. The street line and the city travel together: one without the other is rejected with 422 naming the missing one, because half an address cannot locate anybody. It is what a transport document proposed from a shipment of this carrier takes as the address of the carrier.


## Fields

| Field                                                   | Type                                                    | Required                                                | Description                                             |
| ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- | ------------------------------------------------------- |
| `line`                                                  | *?string*                                               | :heavy_minus_sign:                                      | Street line. Must travel together with `address.city`   |
| `postalCode`                                            | *?string*                                               | :heavy_minus_sign:                                      | Postal code                                             |
| `city`                                                  | *?string*                                               | :heavy_minus_sign:                                      | City. Must travel together with `address.line`          |
| `province`                                              | *?string*                                               | :heavy_minus_sign:                                      | Province                                                |
| `country`                                               | *?string*                                               | :heavy_minus_sign:                                      | Country as an ISO 3166-1 alpha-2 code, for example `ES` |
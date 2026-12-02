# PurchaseScanOrderPreviewEffect

Economic effect in euros of the price and quantity deviations; positive when the supplier charges more than agreed.


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `base`                                                           | *string*                                                         | :heavy_check_mark:                                               | Effect without VAT, as a decimal string with two decimal places. |
| `withTax`                                                        | *string*                                                         | :heavy_check_mark:                                               | Effect with VAT, as a decimal string with two decimal places.    |
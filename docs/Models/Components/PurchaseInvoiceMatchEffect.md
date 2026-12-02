# PurchaseInvoiceMatchEffect

Economic effect of a deviation in euros: the price effect (what is invoiced above or below the agreed cost) plus the quantity effect (what is invoiced beyond what is still invoiceable). Positive when the supplier charges more than agreed. Rounded half-up to two decimal places, the base and the amount with VAT each from the unrounded figure.


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `base`                                                           | *string*                                                         | :heavy_check_mark:                                               | Effect without VAT, as a decimal string with two decimal places. |
| `withTax`                                                        | *string*                                                         | :heavy_check_mark:                                               | Effect with VAT, as a decimal string with two decimal places.    |
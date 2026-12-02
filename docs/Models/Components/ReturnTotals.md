# ReturnTotals

Amounts of the return derived from its lines, as decimal strings with two decimal places; `total` equals `refundable_amount`. `null` when they were not computed.


## Fields

| Field                                               | Type                                                | Required                                            | Description                                         |
| --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- |
| `base`                                              | *string*                                            | :heavy_check_mark:                                  | Taxable base after discounts.                       |
| `vat`                                               | *string*                                            | :heavy_check_mark:                                  | VAT.                                                |
| `surcharge`                                         | *string*                                            | :heavy_check_mark:                                  | Equivalence surcharge.                              |
| `retention`                                         | *string*                                            | :heavy_check_mark:                                  | Retention, as a positive amount that is subtracted. |
| `total`                                             | *string*                                            | :heavy_check_mark:                                  | Total: base + VAT + surcharge - retention.          |
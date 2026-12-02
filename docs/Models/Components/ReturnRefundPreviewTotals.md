# ReturnRefundPreviewTotals

Breakdown of the corrective invoice in euros, as decimal strings with two decimal places. For a total scope it is the breakdown of the invoice; for a partial one, that of the received lines, whose `total` matches the corrected amount to the cent.


## Fields

| Field                            | Type                             | Required                         | Description                      |
| -------------------------------- | -------------------------------- | -------------------------------- | -------------------------------- |
| `base`                           | *string*                         | :heavy_check_mark:               | Taxable base.                    |
| `vat`                            | *string*                         | :heavy_check_mark:               | VAT amount.                      |
| `surcharge`                      | *string*                         | :heavy_check_mark:               | Equivalence surcharge amount.    |
| `retention`                      | *string*                         | :heavy_check_mark:               | Withholding amount.              |
| `total`                          | *string*                         | :heavy_check_mark:               | Total of the corrective invoice. |
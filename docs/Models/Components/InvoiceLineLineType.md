# InvoiceLineLineType

Kind of line. `NORMAL` is an ordinary line of the issuer's own operation. `SUPLIDO` is a DISBURSEMENT: an amount the issuer paid in the name and on behalf of the client (an official fee, duty or registry charge) and now re-invoices at cost. Under art. 78.Tres.3 of the Spanish VAT Act (LIVA) a disbursement is not part of the issuer's taxable base, so a `SUPLIDO` line stays out of `subtotal`, `taxes_total` and `total`, is aggregated into `total_disbursements` instead, carries no VAT, withholding, surcharge, discount or product, and is never declared in the AEAT VeriFactu record. `ANTICIPO` is the DEDUCTION of an advance payment already invoiced: it sits in the final invoice next to the lines of the whole operation, carries `quantity` -1 and a positive `unit_price` equal to the base deducted, takes the VAT, surcharge, withholding, regime key and exemption cause of the tax bucket of the advance invoice it deducts, and so reaches `subtotal`, `taxes_total` and `total` as a NEGATIVE amount (it enters the net breakdown of the AEAT VeriFactu record by tax bucket, like any taxable line). It names the advance invoice in `advance_invoice_id` and carries no product, pack or discount. Always present and never `null` in a response (a line created before this field existed reads as `NORMAL`); optional on write, where it defaults to `NORMAL`.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Normal`   | NORMAL     |
| `Suplido`  | SUPLIDO    |
| `Anticipo` | ANTICIPO   |
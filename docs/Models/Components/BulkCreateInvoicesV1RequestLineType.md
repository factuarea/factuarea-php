# BulkCreateInvoicesV1RequestLineType

Kind of line: `NORMAL` (default) for an ordinary line of your own operation, or `SUPLIDO` for a DISBURSEMENT — an amount you paid in the name and on behalf of the client (an official fee, duty or registry charge) and now re-invoice at cost. A disbursement is not part of your taxable base (art. 78.Tres.3 LIVA): it stays out of `subtotal`/`taxes_total`/`total`, is aggregated into `total_disbursements`, and is never declared in the AEAT VeriFactu record. A `SUPLIDO` line must carry no VAT, withholding, surcharge, discount, regime key, exemption cause or product, and is rejected on a simplified (`F2`) invoice. An `ANTICIPO` line deducts an advance payment already invoiced to the same client (an advance invoice, `is_advance`) from this invoice: send `advance_invoice_id` (the UUID v7 of the advance invoice) and the server fills in the rest. With ONLY `advance_invoice_id` (no `unit_price`) it expands into one line per tax bucket of the advance with base still pending, `quantity` -1, the pending base as a positive `unit_price` and the VAT rate, surcharge, withholding, regime key and exemption cause of that bucket; you never compute the deduction. With `unit_price` it deducts exactly that base from the bucket whose fiscal attributes the line carries. The line is a negative amount in `subtotal`, `taxes_total` and `total`, and the invoice keeps its VeriFactu net breakdown by tax bucket. It takes no product, pack or discount, needs at least one `NORMAL` line, and is rejected in a corrective invoice by substitution or in a partial adjustment.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Normal`   | NORMAL     |
| `Suplido`  | SUPLIDO    |
| `Anticipo` | ANTICIPO   |
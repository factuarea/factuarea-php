# CreateCorrectiveInvoiceRequestLineType

Kind of line: `NORMAL` (default) for an ordinary line, or `SUPLIDO` for a DISBURSEMENT — an amount paid in the name and on behalf of the client (an official fee, duty or registry charge) re-invoiced at cost, which stays out of the taxable base (art. 78.Tres.3 LIVA) and is aggregated into `total_disbursements`. A `SUPLIDO` line must carry no VAT, withholding, surcharge, discount or product, and requires `source_invoice_reference`. Only meaningful when `lines[]` is sent (a partial correction or a substitution); a value outside the catalog is rejected with 422. `ANTICIPO` is not accepted here: a correction by substitution of an invoice that deducts an advance is rejected with 422 `advance_line_not_allowed`, and a partial adjustment with 422 `advance_line_not_allowed_in_adjustment`; correct such an invoice by differences or annul it and issue a new one.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Normal`   | NORMAL     |
| `Suplido`  | SUPLIDO    |
| `Anticipo` | ANTICIPO   |
# InvoicePaymentDetailKind

Kind of ledger entry. `collection` is money collected from the customer (positive `amount`); `refund` is money returned to the customer after the invoice was collected in excess (NEGATIVE `amount`, registered with `POST /v1/companies/{company}/invoices/{invoice}/refunds`). Both count towards the net collected amount.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Collection` | collection   |
| `Refund`     | refund       |
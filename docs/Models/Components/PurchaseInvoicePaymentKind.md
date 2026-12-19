# PurchaseInvoicePaymentKind

Kind of ledger entry. `payment` is money paid to the supplier (positive `amount`); `refund` is money the supplier returned to the company (NEGATIVE `amount`, registered with `POST /v1/companies/{company}/purchase-invoices/{purchase_invoice}/refunds`). Both count towards the net paid amount.


## Values

| Name      | Value     |
| --------- | --------- |
| `Payment` | payment   |
| `Refund`  | refund    |
# PurchaseInvoiceMatchMatchStatus

Match status of the invoice: `not_applicable` when it is not linked to any order, `pending` while it has not been evaluated, `matched` when everything adds up, `deviation` when it does not, and `rejected` when the deviation was rejected. Accepting a deviation resolves it to `matched`; the ORDER moves to billed — a terminal status no operation of this API reopens — only once it is `received` (in full, or closed short) and nothing received is left to invoice.


## Values

| Name            | Value           |
| --------------- | --------------- |
| `NotApplicable` | not_applicable  |
| `Pending`       | pending         |
| `Matched`       | matched         |
| `Deviation`     | deviation       |
| `Rejected`      | rejected        |
# SalesOrderCancelBlockedReason

Why the order cannot be cancelled: `terminal` (already closed or cancelled), `served` (goods were handed over) or `has_invoices` (net invoiced amount above zero). `null` when it can be cancelled or when it was not computed in this view.


## Values

| Name          | Value         |
| ------------- | ------------- |
| `Terminal`    | terminal      |
| `Served`      | served        |
| `HasInvoices` | has_invoices  |
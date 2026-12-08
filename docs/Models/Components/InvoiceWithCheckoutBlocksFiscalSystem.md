# InvoiceWithCheckoutBlocksFiscalSystem

Fiscal system that records the invoice: `ticketbai` when it has a TicketBAI file (TicketBAI wins even if `verifactu_status` also applies), otherwise `verifactu` when it has a VeriFactu record, otherwise `null`. Always present; `verifactu_status` does not change.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Verifactu` | verifactu   |
| `Ticketbai` | ticketbai   |
# ConvertSalesOrderToInvoiceRequestMode

How far the created invoice goes: `draft` (the default) leaves it as a draft; `issue` issues it on creation (sequential number, VeriFactu registration and stock output) without sending it; `issue_and_send` issues it and queues the delivery email. Issuing requires the `invoices:write` scope and sending, additionally, `invoices:send`. Issuing and sending are irreversible.


## Values

| Name           | Value          |
| -------------- | -------------- |
| `Draft`        | draft          |
| `Issue`        | issue          |
| `IssueAndSend` | issue_and_send |
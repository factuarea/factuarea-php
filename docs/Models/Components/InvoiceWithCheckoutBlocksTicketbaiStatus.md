# InvoiceWithCheckoutBlocksTicketbaiStatus

Status of the TicketBAI file of the invoice, the one of its LAST record (the cancellation file when there is one, otherwise the alta). `not_applicable` means the invoice has no TicketBAI file; `resubmitted_without_guarantor` is published as `corrected`. Filter the list with `ticketbai_status`.


## Values

| Name                   | Value                  |
| ---------------------- | ---------------------- |
| `NotApplicable`        | not_applicable         |
| `Pending`              | pending                |
| `Submitted`            | submitted              |
| `Accepted`             | accepted               |
| `AcceptedWithWarnings` | accepted_with_warnings |
| `Rejected`             | rejected               |
| `Error`                | error                  |
| `Blocked`              | blocked                |
| `Corrected`            | corrected              |
# NextStep

Next step the order is waiting for, computed by the server: `send` (a draft with lines whose supplier has an email address), `mark_sent` (a draft with lines whose supplier has none: it is sent by other means and recorded by hand), `confirm` (sent), `receive` (confirmed or partially received), `review_match` (received, with a linked invoice in deviation), `link_invoice` (received, with goods not yet invoiced) or `null` (nothing pending: a draft without lines, a received order fully invoiced, billed or cancelled).


## Values

| Name          | Value         |
| ------------- | ------------- |
| `Send`        | send          |
| `MarkSent`    | mark_sent     |
| `Confirm`     | confirm       |
| `Receive`     | receive       |
| `LinkInvoice` | link_invoice  |
| `ReviewMatch` | review_match  |
# RefundBlocker

Why a RECEIVED return cannot be refunded yet: `no_invoice` (no invoice of the origin can be corrected) or `choose_invoice` (several can and none is chosen). `null` when nothing blocks it or the return is not received.


## Values

| Name            | Value           |
| --------------- | --------------- |
| `NoInvoice`     | no_invoice      |
| `ChooseInvoice` | choose_invoice  |
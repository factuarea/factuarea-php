# PurchaseOrderMatchMatchStatus

Match status of the SET of LIVE linked invoices (a cancelled invoice does not weigh): `not_applicable` when there is none, `deviation` as soon as ONE of them deviates or was rejected (a deviation is not compensated by an invoice that adds up), `matched` when all of them are matched, and `pending` on any other mix — the match of the order is not settled while one of its invoices is not.


## Values

| Name            | Value           |
| --------------- | --------------- |
| `NotApplicable` | not_applicable  |
| `Pending`       | pending         |
| `Matched`       | matched         |
| `Deviation`     | deviation       |
| `Rejected`      | rejected        |
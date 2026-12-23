# StripePayoutStatus

Reconciliation state. `ingested` once persisted; `reconciled` once matched against a bank statement transaction. Undoing the reconciliation returns it to `ingested`.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Ingested`   | ingested     |
| `Reconciled` | reconciled   |
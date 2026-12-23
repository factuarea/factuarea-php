# CreateBankReconciliationBatchRequestMode

`wrote` (default) registers the payment; `matched_only` only links what is already registered. `own_transfer`, `settlement_group`, `tax_payment`, `payroll_close` and `loan_installment` can only be reconciled with `matched_only` (the default fails); `sepa_batch`, `payment_return` and the two refunds only with `wrote`.


## Values

| Name          | Value         |
| ------------- | ------------- |
| `Wrote`       | wrote         |
| `MatchedOnly` | matched_only  |
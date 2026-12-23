# Advisory

Warning for what could not be reverted automatically: the payment of a reconciliation that predates allocations (`legacy_payment_not_reverted`), a returned payment that was not reinstated (`payment_return_not_reinstated`), a commission expense that could not be cancelled (`difference_expense_not_cancelled`) or the interest expense of a loan installment, which undoing the installment keeps (`loan_interest_expense_kept`); `null` when there is nothing to warn.


## Values

| Name                             | Value                            |
| -------------------------------- | -------------------------------- |
| `LegacyPaymentNotReverted`       | legacy_payment_not_reverted      |
| `PaymentReturnNotReinstated`     | payment_return_not_reinstated    |
| `DifferenceExpenseNotCancelled`  | difference_expense_not_cancelled |
| `LoanInterestExpenseKept`        | loan_interest_expense_kept       |
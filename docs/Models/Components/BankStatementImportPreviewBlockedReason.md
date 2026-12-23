# BankStatementImportPreviewBlockedReason

First reason the statement cannot be imported, in this order: `account_required` (no account to put it in), `closing_balance_required` (the file carries no closing balance and one is needed) or `balance_mismatch` (it does not add up); `null` when it can be imported.


## Values

| Name                     | Value                    |
| ------------------------ | ------------------------ |
| `AccountRequired`        | account_required         |
| `ClosingBalanceRequired` | closing_balance_required |
| `BalanceMismatch`        | balance_mismatch         |
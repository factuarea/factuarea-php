# BankAllocationOrigin

What created the allocation: `confirmation` (a person), `batch` (a reconciliation batch), `bank_return` (the bank returned a payment) or `legacy_backfill` (a reconciliation that predates allocations).


## Values

| Name             | Value            |
| ---------------- | ---------------- |
| `Confirmation`   | confirmation     |
| `LegacyBackfill` | legacy_backfill  |
| `BankReturn`     | bank_return      |
| `Batch`          | batch            |
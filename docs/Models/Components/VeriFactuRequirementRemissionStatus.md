# VeriFactuRequirementRemissionStatus

Lifecycle: `pending` (waiting its turn), `submitting` (envelopes going out), `completed` (every record `accepted` or `duplicate`), `completed_with_errors` (some record `accepted_with_errors` or `rejected`) or `failed` (no usable presenter or transport retries exhausted). The last three are final.


## Values

| Name                  | Value                 |
| --------------------- | --------------------- |
| `Pending`             | pending               |
| `Submitting`          | submitting            |
| `Completed`           | completed             |
| `CompletedWithErrors` | completed_with_errors |
| `Failed`              | failed                |
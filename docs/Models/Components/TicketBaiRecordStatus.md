# TicketBaiRecordStatus

State of the file with the tax authority. `blocked` needs an action from you (a certificate or an authorization is missing) and holds back the chain; `error` retries by itself with a backoff.


## Values

| Name                          | Value                         |
| ----------------------------- | ----------------------------- |
| `Pending`                     | pending                       |
| `Blocked`                     | blocked                       |
| `Submitted`                   | submitted                     |
| `Accepted`                    | accepted                      |
| `AcceptedWithWarnings`        | accepted_with_warnings        |
| `Rejected`                    | rejected                      |
| `Error`                       | error                         |
| `Corrected`                   | corrected                     |
| `ResubmittedWithoutGuarantor` | resubmitted_without_guarantor |
# BankConnectionAuthorizationStartedStatus

State of the authorization: `pending` while open, `completed` once closed. Closed is not granted: a rejected or replaced one is also `completed`, with `completed_at` null.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Pending`   | pending     |
| `Completed` | completed   |
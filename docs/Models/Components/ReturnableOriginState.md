# ReturnableOriginState

Whether a return can be requested: `ok`; `expired` (the window has passed); `all_returned` (everything delivered is already in live returns); `not_delivered` (nothing delivered yet: a draft delivery note, an invoice not issued or an order with nothing served). When several apply, `not_delivered` wins, then `all_returned`, then `expired`.


## Values

| Name           | Value          |
| -------------- | -------------- |
| `Ok`           | ok             |
| `Expired`      | expired        |
| `AllReturned`  | all_returned   |
| `NotDelivered` | not_delivered  |
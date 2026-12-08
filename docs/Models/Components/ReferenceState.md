# ReferenceState

State of the `reference` you passed: `open` (more remissions are admitted), `closed` (a final remission already closed it: creating another answers 409 `verifactu_requirement_already_finalized`) or `in_progress` (another remission with it is still `pending` or `submitting`: 409 `verifactu_requirement_remission_in_progress`). `null` when you did not pass one.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Open`       | open         |
| `Closed`     | closed       |
| `InProgress` | in_progress  |
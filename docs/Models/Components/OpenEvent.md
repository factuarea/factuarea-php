# OpenEvent


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `kind`                                                        | *string*                                                      | :heavy_check_mark:                                            | Kind of event.                                                |
| `label`                                                       | *string*                                                      | :heavy_check_mark:                                            | Short label of the event.                                     |
| `recommendedAction`                                           | *string*                                                      | :heavy_check_mark:                                            | What to do about it.                                          |
| `isReplayable`                                                | *bool*                                                        | :heavy_check_mark:                                            | `true` when the failed read can still be replayed.            |
| `occurredAt`                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | When the event happened.                                      |
# LastRun

The most recent run of this automation, so a list can say when it last acted without listing its runs. `null` when the automation has never run. Always present.


## Fields

| Field                                                                                  | Type                                                                                   | Required                                                                               | Description                                                                            |
| -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| `id`                                                                                   | *string*                                                                               | :heavy_check_mark:                                                                     | UUID v7 of the run: read it with `GET /v1/companies/{company}/automations/runs/{run}`. |
| `status`                                                                               | [Components\LastRunStatus](../../Models/Components/LastRunStatus.md)                   | :heavy_check_mark:                                                                     | State of that run, with the same vocabulary as the `status` of an `AutomationRun`.     |
| `finishedAt`                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                          | :heavy_check_mark:                                                                     | When that run reached its outcome (ISO 8601), or `null` while it has not finished.     |
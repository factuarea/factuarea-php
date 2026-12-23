# PublicApiV1TreasuryAlertRulesListSummary

How many rules are watching, paused, triggered or skipped, which ones, and the last notices.


## Fields

| Field                                                                       | Type                                                                        | Required                                                                    | Description                                                                 |
| --------------------------------------------------------------------------- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------- | --------------------------------------------------------------------------- |
| `watching`                                                                  | *int*                                                                       | :heavy_check_mark:                                                          | Rules that are watching.                                                    |
| `paused`                                                                    | *int*                                                                       | :heavy_check_mark:                                                          | Rules that are paused.                                                      |
| `triggered`                                                                 | *int*                                                                       | :heavy_check_mark:                                                          | Rules that are breached.                                                    |
| `skipped`                                                                   | *int*                                                                       | :heavy_check_mark:                                                          | Rules whose last evaluation was skipped.                                    |
| `triggeredRules`                                                            | array<[Operations\TriggeredRule](../../Models/Operations/TriggeredRule.md)> | :heavy_check_mark:                                                          | Rules that are breached.                                                    |
| `skippedRules`                                                              | array<array<string, [string\|int](../../Models/Operations/SkippedRule.md)>> | :heavy_check_mark:                                                          | Rules whose last evaluation was skipped, with the reason.                   |
| `lastNotices`                                                               | array<[Operations\LastNotice](../../Models/Operations/LastNotice.md)>       | :heavy_check_mark:                                                          | The last notices raised.                                                    |
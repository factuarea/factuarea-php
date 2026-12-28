# AutomationStatsByRule


## Fields

| Field                                                                  | Type                                                                   | Required                                                               | Description                                                            |
| ---------------------------------------------------------------------- | ---------------------------------------------------------------------- | ---------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| `ruleId`                                                               | *string*                                                               | :heavy_check_mark:                                                     | UUID v7 of the automation rule.                                        |
| `name`                                                                 | *string*                                                               | :heavy_check_mark:                                                     | Name of the automation rule, or `null` when the rule no longer exists. |
| `ok`                                                                   | *int*                                                                  | :heavy_check_mark:                                                     | Runs of the rule that finished correctly.                              |
| `failed`                                                               | *int*                                                                  | :heavy_check_mark:                                                     | Runs of the rule that finished with an error.                          |
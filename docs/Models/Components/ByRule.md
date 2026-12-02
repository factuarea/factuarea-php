# ByRule


## Fields

| Field                                                                   | Type                                                                    | Required                                                                | Description                                                             |
| ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- | ----------------------------------------------------------------------- |
| `ruleId`                                                                | *string*                                                                | :heavy_check_mark:                                                      | UUID v7 of the automation, or `null` in the entry that groups the rest. |
| `name`                                                                  | *string*                                                                | :heavy_check_mark:                                                      | Name of the automation, or `null` in the entry that groups the rest.    |
| `runs`                                                                  | *int*                                                                   | :heavy_check_mark:                                                      | Runs of the period attributed to it.                                    |
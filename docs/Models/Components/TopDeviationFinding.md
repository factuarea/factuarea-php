# TopDeviationFinding

What explains the deviation: a `code` and its `params` (amounts as decimal strings in `*_amount`); `null` when there is no finding.


## Fields

| Field                                                                                 | Type                                                                                  | Required                                                                              | Description                                                                           |
| ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- |
| `code`                                                                                | *string*                                                                              | :heavy_check_mark:                                                                    | Code of the finding.                                                                  |
| `params`                                                                              | array<string, [string\|float\|int\|bool](../../Models/Components/TopDeviationParams.md)> | :heavy_check_mark:                                                                    | Parameters of the finding; amounts are decimal strings in keys ending in `_amount`.   |
# TreasuryScenarioAdjustmentTarget

Only with `delay_collections`: which collections it affects.


## Fields

| Field                                                                                                    | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `kind`                                                                                                   | [Components\TreasuryScenarioAdjustmentKind](../../Models/Components/TreasuryScenarioAdjustmentKind.md)   | :heavy_check_mark:                                                                                       | `all` (every collection), `document` (one sales invoice) or `contact` (every collection of one contact). |
| `id`                                                                                                     | *?string*                                                                                                | :heavy_minus_sign:                                                                                       | Public id (UUID v7) of the invoice or contact; only when `kind` is `document` or `contact`.              |
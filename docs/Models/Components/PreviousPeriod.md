# PreviousPeriod

Consumption of the previous period, from the same counter as `consumed`, so the pace of this period can be compared with the last one. `null` when the previous period had no counter (no run was admitted). Always present.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   | Example                                       |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `period`                                      | *string*                                      | :heavy_check_mark:                            | Identifier of the previous period, `YYYY-MM`. | 2026-02                                       |
| `consumed`                                    | *int*                                         | :heavy_check_mark:                            | Runs consumed in that period.                 |                                               |
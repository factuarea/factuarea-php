# VatRegisterSummaryPeriod

Period the summary covers.


## Fields

| Field                                                                            | Type                                                                             | Required                                                                         | Description                                                                      |
| -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- | -------------------------------------------------------------------------------- |
| `year`                                                                           | *int*                                                                            | :heavy_check_mark:                                                               | Fiscal year.                                                                     |
| `quarterFrom`                                                                    | *int*                                                                            | :heavy_check_mark:                                                               | First quarter covered. It is 1 for the whole year and for an accumulated period. |
| `quarterTo`                                                                      | *int*                                                                            | :heavy_check_mark:                                                               | Last quarter covered. It is 4 for the whole year.                                |
| `accumulated`                                                                    | *bool*                                                                           | :heavy_check_mark:                                                               | Whether the period was requested as accumulated from 1 January.                  |
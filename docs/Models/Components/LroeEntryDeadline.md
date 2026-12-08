# LroeEntryDeadline

The deadline to record the entry, or `null` when it has no operation date.


## Fields

| Field                                                                    | Type                                                                     | Required                                                                 | Description                                                              |
| ------------------------------------------------------------------------ | ------------------------------------------------------------------------ | ------------------------------------------------------------------------ | ------------------------------------------------------------------------ |
| `dueOn`                                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php)            | :heavy_check_mark:                                                       | Last day to record it.                                                   |
| `regime`                                                                 | [Components\LroeEntryRegime](../../Models/Components/LroeEntryRegime.md) | :heavy_check_mark:                                                       | Regime of the deadline: `quarterly`, `four_day` or `annual`.             |
| `overdue`                                                                | *bool*                                                                   | :heavy_check_mark:                                                       | Whether the deadline has passed.                                         |
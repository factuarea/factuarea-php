# ScenarioComparisonProjectedMinimum

Lowest projected balance at the close of a week; `null` when there are no weeks.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `weekStart`                                                   | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | First day of that week.                                       |
| `weekEnd`                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Last day of that week.                                        |
| `balance`                                                     | *string*                                                      | :heavy_check_mark:                                            | Projected balance, as a decimal string.                       |
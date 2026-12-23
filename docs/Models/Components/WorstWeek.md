# WorstWeek

Week with the lowest cumulative; `null` when there are no weeks.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `weekStart`                                                   | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | First day of that week.                                       |
| `cumulative`                                                  | *string*                                                      | :heavy_check_mark:                                            | Cumulative of that week, as a decimal string.                 |
# Outflow


## Fields

| Field                                                                  | Type                                                                   | Required                                                               | Description                                                            |
| ---------------------------------------------------------------------- | ---------------------------------------------------------------------- | ---------------------------------------------------------------------- | ---------------------------------------------------------------------- |
| `count`                                                                | *int*                                                                  | :heavy_check_mark:                                                     | Unrealized occurrences.                                                |
| `total`                                                                | *string*                                                               | :heavy_check_mark:                                                     | Signed total, as a decimal string.                                     |
| `largest`                                                              | [Operations\OutflowLargest](../../Models/Operations/OutflowLargest.md) | :heavy_check_mark:                                                     | The largest of that direction; `null` when there is none.              |
| `firstDate`                                                            | [\DateTime](https://www.php.net/manual/en/class.datetime.php)          | :heavy_check_mark:                                                     | First date; `null` when there is none.                                 |
| `lastDate`                                                             | [\DateTime](https://www.php.net/manual/en/class.datetime.php)          | :heavy_check_mark:                                                     | Last date; `null` when there is none.                                  |
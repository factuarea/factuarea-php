# PreviewRequirementRemissionV1RequestPeriod

Select every signed NO VERI*FACTU record issued in a period. Send it or `record_ids`, never both.


## Fields

| Field                                                                                | Type                                                                                 | Required                                                                             | Description                                                                          |
| ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------ |
| `from`                                                                               | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                        | :heavy_minus_sign:                                                                   | First day of the period (`YYYY-MM-DD`, inclusive), by issue date.                    |
| `to`                                                                                 | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                        | :heavy_minus_sign:                                                                   | Last day of the period (`YYYY-MM-DD`, inclusive). It cannot be before `period.from`. |
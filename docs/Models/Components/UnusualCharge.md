# UnusualCharge

Unusual charges of the last observation of the rule: whether it is breached, the count and the date of the data.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `triggered`                                                   | *bool*                                                        | :heavy_check_mark:                                            | Whether the unusual-charge rule is breached.                  |
| `count`                                                       | *int*                                                         | :heavy_check_mark:                                            | Unusual charges of the last observation.                      |
| `asOf`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Date of the data.                                             |
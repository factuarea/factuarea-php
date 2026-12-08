# LastChainValidation

Result of the last chain validation, or `null` if it was never run.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `valid`                                                       | *bool*                                                        | :heavy_check_mark:                                            | Whether the chain was intact.                                 |
| `recordsChecked`                                              | *int*                                                         | :heavy_check_mark:                                            | Altas checked.                                                |
| `anomaliesCount`                                              | *int*                                                         | :heavy_check_mark:                                            | Anomalies found.                                              |
| `checkedAt`                                                   | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | When it was run.                                              |
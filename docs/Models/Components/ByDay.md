# ByDay


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `date`                                                        | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Day (`YYYY-MM-DD`).                                           |
| `ok`                                                          | *int*                                                         | :heavy_check_mark:                                            | Runs of that day that finished correctly.                     |
| `failed`                                                      | *int*                                                         | :heavy_check_mark:                                            | Runs of that day that finished with an error.                 |
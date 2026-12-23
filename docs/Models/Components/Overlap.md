# Overlap


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `bankStatementId`                                             | *string*                                                      | :heavy_check_mark:                                            | Identifier (UUID v7) of the imported statement that overlaps. |
| `periodFrom`                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | First day of its period.                                      |
| `periodTo`                                                    | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Last day of its period.                                       |
# TreasuryForecastSource


## Fields

| Field                                                                     | Type                                                                      | Required                                                                  | Description                                                               |
| ------------------------------------------------------------------------- | ------------------------------------------------------------------------- | ------------------------------------------------------------------------- | ------------------------------------------------------------------------- |
| `key`                                                                     | *string*                                                                  | :heavy_check_mark:                                                        | Key of the source.                                                        |
| `items`                                                                   | *int*                                                                     | :heavy_check_mark:                                                        | Number of items of the source.                                            |
| `total`                                                                   | *string*                                                                  | :heavy_check_mark:                                                        | Signed total of the source, as a decimal string.                          |
| `largest`                                                                 | [Components\Largest](../../Models/Components/Largest.md)                  | :heavy_check_mark:                                                        | The largest item of the source; `null` when the answer does not carry it. |
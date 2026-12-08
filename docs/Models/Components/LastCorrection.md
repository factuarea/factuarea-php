# LastCorrection

The last correction of the record, or `null` if there is none.


## Fields

| Field                                                                          | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `correctedAt`                                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                  | :heavy_check_mark:                                                             | When the correction was created.                                               |
| `kind`                                                                         | [Components\LastCorrectionKind](../../Models/Components/LastCorrectionKind.md) | :heavy_check_mark:                                                             | Kind of correction.                                                            |
| `fields`                                                                       | array<*string*>                                                                | :heavy_check_mark:                                                             | Keys of `changes` the correction carried.                                      |
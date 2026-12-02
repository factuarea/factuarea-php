# Disposal

Disposal of the asset, or `null` while it has not been disposed of.


## Fields

| Field                                                                                  | Type                                                                                   | Required                                                                               | Description                                                                            |
| -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------- |
| `disposedOn`                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                          | :heavy_check_mark:                                                                     | Date of the disposal: the last day of use of the asset.                                |
| `reason`                                                                               | [Components\FixedAssetReason](../../Models/Components/FixedAssetReason.md)             | :heavy_check_mark:                                                                     | `disposal` (scrapped or lost) or `sale`.                                               |
| `saleAmount`                                                                           | *string*                                                                               | :heavy_check_mark:                                                                     | Sale amount as a decimal string with two decimals; `null` unless the reason is `sale`. |
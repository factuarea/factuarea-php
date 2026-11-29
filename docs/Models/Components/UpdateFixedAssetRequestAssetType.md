# UpdateFixedAssetRequestAssetType

New type of fixed asset. A value outside the catalogue is rejected with 422 `fixed_asset_type_invalid`, and a rate above the maximum of the new type with 422 `fixed_asset_rate_exceeds_type_maximum`. Cannot be `null`.


## Values

| Name                     | Value                    |
| ------------------------ | ------------------------ |
| `ItEquipment`            | it_equipment             |
| `Software`               | software                 |
| `Tools`                  | tools                    |
| `Furniture`              | furniture                |
| `Installations`          | installations            |
| `Machinery`              | machinery                |
| `Vehicles`               | vehicles                 |
| `Buildings`              | buildings                |
| `OtherTangible`          | other_tangible           |
| `CattleSwineSheepGoats`  | cattle_swine_sheep_goats |
| `EquineNonCitrusFruit`   | equine_non_citrus_fruit  |
| `CitrusVineyards`        | citrus_vineyards         |
| `OliveGrove`             | olive_grove              |
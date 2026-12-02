# FixedAssetHistoryEntryType

What happened: the asset was created, one of its fields changed (`data` carries `field`, `from` and `to`), quarters were declared in a modelo 130 or reopened (`data` carries the year, the quarter and the reference), or the asset was disposed of (`data` carries the date, the reason and the sale amount).


## Values

| Name               | Value              |
| ------------------ | ------------------ |
| `Created`          | created            |
| `Changed`          | changed            |
| `QuartersDeclared` | quarters_declared  |
| `QuarterReopened`  | quarter_reopened   |
| `Disposed`         | disposed           |
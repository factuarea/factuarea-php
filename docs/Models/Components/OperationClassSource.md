# OperationClassSource

Where `operation_class` came from: `explicit` when the client sent it, `supplier_country` when it was omitted on creation and derived from the supplier's country and tax identification, `default` when it was omitted and there was not enough data to derive it (no supplier, supplier without identification or special territory), so `corriente` was applied. `null` for expenses created before this field existed.


## Values

| Name              | Value             |
| ----------------- | ----------------- |
| `Explicit`        | explicit          |
| `SupplierCountry` | supplier_country  |
| `Default`         | default           |
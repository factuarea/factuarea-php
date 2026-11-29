# CreatePurchaseInvoiceRequestOperationClass

Classifies the origin of the expense for the input VAT of Modelo 303 (boxes [28]-[39]). Closed set. When omitted or `null`, Factuarea proposes it from the supplier's country and tax identification (for example `intracomunitaria` for a supplier of another EU member state with a VAT number) and falls back to `corriente` when there is not enough data; the response says where the value came from in `operation_class_source`. When you send it, it is stored as given (`explicit`).


## Values

| Name               | Value              |
| ------------------ | ------------------ |
| `Corriente`        | corriente          |
| `BienInversion`    | bien_inversion     |
| `Importacion`      | importacion        |
| `Intracomunitaria` | intracomunitaria   |
| `Isp`              | isp                |
# PurchaseInvoiceOperationClass

Operation class for the input VAT of Modelo 303. When omitted on creation it is proposed from the supplier's country and tax identification (see `operation_class_source`) and falls back to `corriente` when there is not enough data. `isp` (domestic reverse charge, Art. 84.Uno.2 LIVA) and `intracomunitaria` are self-assessed: the buyer declares both the output VAT and the deductible input VAT.


## Values

| Name               | Value              |
| ------------------ | ------------------ |
| `Corriente`        | corriente          |
| `BienInversion`    | bien_inversion     |
| `Importacion`      | importacion        |
| `Intracomunitaria` | intracomunitaria   |
| `Isp`              | isp                |
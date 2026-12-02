# UpdatePurchaseInvoiceRequestOperationClass

Classifies the origin of the expense for the input VAT of Modelo 303 (boxes [28]-[39]). Closed set. Partial update: when omitted, the stored class and its `operation_class_source` do not change; an explicit class is stored as given (`explicit`); an explicit `operation_class: null` sets `corriente` with source `default`, it does not propose a class from the supplier.


## Values

| Name               | Value              |
| ------------------ | ------------------ |
| `Corriente`        | corriente          |
| `BienInversion`    | bien_inversion     |
| `Importacion`      | importacion        |
| `Intracomunitaria` | intracomunitaria   |
| `Isp`              | isp                |
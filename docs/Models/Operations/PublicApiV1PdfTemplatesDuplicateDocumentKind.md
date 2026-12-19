# PublicApiV1PdfTemplatesDuplicateDocumentKind

Template kind: `commercial` (invoice, quote, pro forma, delivery note, sales order and purchase order), `transport-document` (transport control document, DeCA), `logistic-sheet` (warehouse sheets: picking list, packing list, shipping label, transfer note, return sheet and receiving sheet) or `self-billing` (the three self-billing documents: purchase receipt, self-billed invoice and self-billing agreement; brand, font and colors plus its own footer and own text). Creating one needs the `self_billing` module. A template never changes kind. Omitted, the copy keeps the kind of the source; `transport-document`, `logistic-sheet` or `self-billing` on a commercial source creates a new control template that copies only the design (preset, branding, typography and colors; a self-billing copy leaves its footer and own texts empty). A control template cannot be duplicated as `commercial`. Creating a `self-billing` copy needs the `self_billing` module.


## Values

| Name                | Value               |
| ------------------- | ------------------- |
| `Commercial`        | commercial          |
| `TransportDocument` | transport-document  |
| `LogisticSheet`     | logistic-sheet      |
| `SelfBilling`       | self-billing        |
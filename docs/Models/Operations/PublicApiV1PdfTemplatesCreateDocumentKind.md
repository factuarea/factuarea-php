# PublicApiV1PdfTemplatesCreateDocumentKind

Template kind: `commercial` (invoice, quote, pro forma, delivery note, sales order and purchase order), `transport-document` (transport control document, DeCA), `logistic-sheet` (warehouse sheets: picking list, packing list, shipping label, transfer note, return sheet and receiving sheet) or `self-billing` (the three self-billing documents: purchase receipt, self-billed invoice and self-billing agreement; brand, font and colors plus its own footer and own text). Creating one needs the `self_billing` module. It is fixed at creation and never changes. Defaults to `commercial` when omitted on create and returned on every template and revision.


## Values

| Name                | Value               |
| ------------------- | ------------------- |
| `Commercial`        | commercial          |
| `TransportDocument` | transport-document  |
| `LogisticSheet`     | logistic-sheet      |
| `SelfBilling`       | self-billing        |
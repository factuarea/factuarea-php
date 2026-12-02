# PublicApiV1PdfTemplatesCreateDocumentKind

Template kind: `commercial` (invoice, quote, pro forma, delivery note, sales order and purchase order), `transport-document` (transport control document, DeCA) or `logistic-sheet` (warehouse sheets: picking list, packing list, shipping label, transfer note, return sheet and receiving sheet). It is fixed at creation and never changes. Defaults to `commercial` when omitted on create and returned on every template and revision.


## Values

| Name                | Value               |
| ------------------- | ------------------- |
| `Commercial`        | commercial          |
| `TransportDocument` | transport-document  |
| `LogisticSheet`     | logistic-sheet      |
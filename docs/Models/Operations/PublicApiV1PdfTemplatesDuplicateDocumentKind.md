# PublicApiV1PdfTemplatesDuplicateDocumentKind

Template kind: `commercial` (invoice, quote, pro forma, delivery note, sales order and purchase order), `transport-document` (transport control document, DeCA) or `logistic-sheet` (warehouse sheets: picking list, packing list, shipping label, transfer note, return sheet and receiving sheet). A template never changes kind. Omitted, the copy keeps the kind of the source; `transport-document` or `logistic-sheet` on a commercial source creates a new control template that copies only the design (preset, branding, typography and colors). A control template cannot be duplicated as `commercial`.


## Values

| Name                | Value               |
| ------------------- | ------------------- |
| `Commercial`        | commercial          |
| `TransportDocument` | transport-document  |
| `LogisticSheet`     | logistic-sheet      |
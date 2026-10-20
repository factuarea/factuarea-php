# ResultDocument

Sales order or invoice the store event produced, resolved on read, or `null` when it produced none or the event is not from a store.


## Fields

| Field                                                                              | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `type`                                                                             | [Components\IntegrationEventType](../../Models/Components/IntegrationEventType.md) | :heavy_check_mark:                                                                 | Type of the document the event produced.                                           |
| `id`                                                                               | *string*                                                                           | :heavy_check_mark:                                                                 | Opaque identifier (UUID v7) of the document.                                       |
| `number`                                                                           | *string*                                                                           | :heavy_check_mark:                                                                 | Number of the document, or `null` while it has none.                               |
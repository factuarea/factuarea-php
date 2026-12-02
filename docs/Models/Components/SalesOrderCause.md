# SalesOrderCause

Document whose removal caused the reversion.


## Fields

| Field                                                                        | Type                                                                         | Required                                                                     | Description                                                                  |
| ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `type`                                                                       | [Components\LastReversionType](../../Models/Components/LastReversionType.md) | :heavy_check_mark:                                                           | Kind of document.                                                            |
| `id`                                                                         | *string*                                                                     | :heavy_check_mark:                                                           | Public id (UUID v7) of the document.                                         |
| `number`                                                                     | *string*                                                                     | :heavy_check_mark:                                                           | Number of the document; `null` for a draft that never took one.              |
| `action`                                                                     | [Components\SalesOrderAction](../../Models/Components/SalesOrderAction.md)   | :heavy_check_mark:                                                           | What removed it.                                                             |
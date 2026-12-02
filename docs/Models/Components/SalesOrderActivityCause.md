# SalesOrderActivityCause

`sales_order.status_reverted`: the document whose removal caused it.


## Fields

| Field                                                                                       | Type                                                                                        | Required                                                                                    | Description                                                                                 |
| ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------- |
| `type`                                                                                      | [?Components\MetadataType](../../Models/Components/MetadataType.md)                         | :heavy_minus_sign:                                                                          | N/A                                                                                         |
| `id`                                                                                        | *?string*                                                                                   | :heavy_minus_sign:                                                                          | Public id (UUID v7) of the document.                                                        |
| `number`                                                                                    | *?string*                                                                                   | :heavy_minus_sign:                                                                          | Its number; `null` for a draft.                                                             |
| `action`                                                                                    | [?Components\SalesOrderActivityAction](../../Models/Components/SalesOrderActivityAction.md) | :heavy_minus_sign:                                                                          | N/A                                                                                         |
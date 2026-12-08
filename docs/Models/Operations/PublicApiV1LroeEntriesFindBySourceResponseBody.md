# PublicApiV1LroeEntriesFindBySourceResponseBody

The entries that the source produced, in the envelope of a list with `has_more` always `false` and `next_cursor` `null`. A source that does not exist or belongs to another company answers an empty list.


## Fields

| Field                                                               | Type                                                                | Required                                                            | Description                                                         |
| ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- |
| `data`                                                              | array<[Components\LroeEntry](../../Models/Components/LroeEntry.md)> | :heavy_check_mark:                                                  | N/A                                                                 |
| `hasMore`                                                           | *bool*                                                              | :heavy_check_mark:                                                  | N/A                                                                 |
| `nextCursor`                                                        | *string*                                                            | :heavy_check_mark:                                                  | N/A                                                                 |
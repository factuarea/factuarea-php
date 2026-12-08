# PublicApiV1LroeEntriesListResponseBody

A page of entries with the cursor of the next one. Without `sort` they come in creation order (ascending `id`); with `sort`, ordered by that field with the `id` breaking ties in the same direction. The list only moves forward.


## Fields

| Field                                                               | Type                                                                | Required                                                            | Description                                                         |
| ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- |
| `data`                                                              | array<[Components\LroeEntry](../../Models/Components/LroeEntry.md)> | :heavy_check_mark:                                                  | N/A                                                                 |
| `hasMore`                                                           | *bool*                                                              | :heavy_check_mark:                                                  | N/A                                                                 |
| `nextCursor`                                                        | *string*                                                            | :heavy_check_mark:                                                  | N/A                                                                 |
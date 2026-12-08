# PublicApiV1TicketbaiRecordsListResponseBody

A page of TicketBAI records (altas and anulaciones), newest first, with the cursor of the next page. It never carries the XML, the full signature or the receipt.


## Fields

| Field                                                                           | Type                                                                            | Required                                                                        | Description                                                                     |
| ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- |
| `data`                                                                          | array<[Components\TicketBaiRecord](../../Models/Components/TicketBaiRecord.md)> | :heavy_check_mark:                                                              | N/A                                                                             |
| `hasMore`                                                                       | *bool*                                                                          | :heavy_check_mark:                                                              | N/A                                                                             |
| `nextCursor`                                                                    | *string*                                                                        | :heavy_check_mark:                                                              | N/A                                                                             |
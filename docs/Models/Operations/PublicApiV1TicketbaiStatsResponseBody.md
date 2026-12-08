# PublicApiV1TicketbaiStatsResponseBody

The counters of the TicketBAI records of the company, with the last submission and the last chain validation.


## Fields

| Field                                                                                                         | Type                                                                                                          | Required                                                                                                      | Description                                                                                                   |
| ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------- |
| `data`                                                                                                        | [Components\TicketBaiStats](../../Models/Components/TicketBaiStats.md)                                        | :heavy_check_mark:                                                                                            | Counters of the TicketBAI records of your company. Returned by `GET /v1/companies/{company}/ticketbai/stats`. |
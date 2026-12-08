# PublicApiV1TicketbaiRecordsCorrectionsCreateResponseBody

The correction was created in `pending` and is submitted in the background; the record becomes `corrected` only when the tax authority receives it. Repeating the request with the same `Idempotency-Key` returns the same correction. There is no `Location`: list the corrections of the record to follow it.


## Fields

| Field                                                                                                             | Type                                                                                                              | Required                                                                                                          | Description                                                                                                       |
| ----------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------- |
| `data`                                                                                                            | [Components\TicketBaiCorrection](../../Models/Components/TicketBaiCorrection.md)                                  | :heavy_check_mark:                                                                                                | A correction (Zuzendu) of a TicketBAI record: a new file the tax authority receives to fix or amend the original. |
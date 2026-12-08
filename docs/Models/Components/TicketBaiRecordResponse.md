# TicketBaiRecordResponse

Last answer of the tax authority.


## Fields

| Field                                                                                                | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `code`                                                                                               | *string*                                                                                             | :heavy_check_mark:                                                                                   | Last response code (up to 20 characters; the four-digit ones of Gipuzkoa are kept whole), or `null`. |
| `messages`                                                                                           | array<*string*>                                                                                      | :heavy_check_mark:                                                                                   | Messages of the last answer, in Spanish as the tax authority sends them.                             |
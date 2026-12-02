# InvoiceableNow

What can be invoiced right now: what was served, or everything ordered for the orders of a connected store or the custom web shop and when the company has no delivery notes module (the invoice may go ahead of the goods).


## Fields

| Field                                                                                              | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `linesCount`                                                                                       | *int*                                                                                              | :heavy_check_mark:                                                                                 | Lines that can be invoiced right now.                                                              |
| `amount`                                                                                           | *string*                                                                                           | :heavy_check_mark:                                                                                 | Amount, VAT included, that can be invoiced right now, as a decimal string with two decimal places. |
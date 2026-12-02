# ErrorRecurringInvoice

Active recurring invoice whose period the invoice of a sales order would overlap, on the 422 `sales_order_recurring_invoice_overlap`: skip its next generation or invoice the order in another period.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `id`                                                              | *?string*                                                         | :heavy_minus_sign:                                                | Public id of the recurring invoice.                               |
| `name`                                                            | *?string*                                                         | :heavy_minus_sign:                                                | Name of the recurring invoice.                                    |
| `nextRunDate`                                                     | [\DateTime](https://www.php.net/manual/en/class.datetime.php)     | :heavy_minus_sign:                                                | Next run date of the recurring invoice.                           |
| `period`                                                          | [?Components\ErrorPeriod](../../Models/Components/ErrorPeriod.md) | :heavy_minus_sign:                                                | N/A                                                               |
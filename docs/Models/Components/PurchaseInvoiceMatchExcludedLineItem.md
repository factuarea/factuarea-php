# PurchaseInvoiceMatchExcludedLineItem

One invoice line left out of the three-way match because it names no catalog product.


## Fields

| Field                                                                                 | Type                                                                                  | Required                                                                              | Description                                                                           |
| ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------- |
| `position`                                                                            | *int*                                                                                 | :heavy_check_mark:                                                                    | Position (1..n) of the line on the invoice, counting every line.                      |
| `description`                                                                         | *string*                                                                              | :heavy_check_mark:                                                                    | Description of the line.                                                              |
| `base`                                                                                | *string*                                                                              | :heavy_check_mark:                                                                    | Net base of the line, as a decimal string with two decimal places.                    |
| `taxRate`                                                                             | *string*                                                                              | :heavy_check_mark:                                                                    | VAT rate of the line in percent, as a decimal string, or `null` when it carries none. |
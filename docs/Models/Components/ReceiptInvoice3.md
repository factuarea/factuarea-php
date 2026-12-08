# ReceiptInvoice3

Field `Factura de la venta`. Alternative of `Justificante de la venta`: send at most one of `receipt_text`, `receipt_id`, `receipt_invoice`.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `series`                                                          | *?string*                                                         | :heavy_minus_sign:                                                | Field `Serie de la factura`.                                      |
| `number`                                                          | *?string*                                                         | :heavy_minus_sign:                                                | Field `Número de la factura`.                                     |
| `issueDate`                                                       | [\DateTime](https://www.php.net/manual/en/class.datetime.php)     | :heavy_minus_sign:                                                | Field `Fecha de expedición de la factura`. ISO date `YYYY-MM-DD`. |
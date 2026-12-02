# PendingToServe

What is still to be served. Zero when the company has no delivery notes module (`serve_applicable: false`) and for a draft, a closed or a cancelled order.


## Fields

| Field                                                                                        | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `linesCount`                                                                                 | *int*                                                                                        | :heavy_check_mark:                                                                           | Lines with something left to serve.                                                          |
| `amount`                                                                                     | *string*                                                                                     | :heavy_check_mark:                                                                           | Amount, VAT included, of what is left to serve, as a decimal string with two decimal places. |
# ConvertSalesOrderToInvoiceRequestBillingAddress

Billing address of the buyer, to complete the fiscal identity. When it is sent, all its fields are required.


## Fields

| Field                                                | Type                                                 | Required                                             | Description                                          |
| ---------------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------- |
| `line1`                                              | *?string*                                            | :heavy_minus_sign:                                   | Street and number.                                   |
| `city`                                               | *?string*                                            | :heavy_minus_sign:                                   | City.                                                |
| `province`                                           | *?string*                                            | :heavy_minus_sign:                                   | Province.                                            |
| `postalCode`                                         | *?string*                                            | :heavy_minus_sign:                                   | Postal code.                                         |
| `country`                                            | *?string*                                            | :heavy_minus_sign:                                   | Country as an ISO 3166-1 alpha-2 code (two letters). |
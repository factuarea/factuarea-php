# SelfBilledInvoiceCompany

Your company, who is the recipient of the invoice, exactly as it was when the invoice was issued. Editing the company afterwards does not change it.


## Fields

| Field                                      | Type                                       | Required                                   | Description                                | Example                                    |
| ------------------------------------------ | ------------------------------------------ | ------------------------------------------ | ------------------------------------------ | ------------------------------------------ |
| `name`                                     | *string*                                   | :heavy_check_mark:                         | Name of the company.                       | Reciclajes del Norte, S.L.                 |
| `taxId`                                    | *string*                                   | :heavy_check_mark:                         | Tax identification number of the company.  | B87654323                                  |
| `address`                                  | *string*                                   | :heavy_check_mark:                         | Street address of the company.             | Polígono Industrial Las Nieves 4           |
| `postalCode`                               | *string*                                   | :heavy_check_mark:                         | Postal code of the company.                | 28806                                      |
| `city`                                     | *string*                                   | :heavy_check_mark:                         | City of the company.                       | Alcalá de Henares                          |
| `province`                                 | *string*                                   | :heavy_check_mark:                         | Province of the company.                   | Madrid                                     |
| `country`                                  | *string*                                   | :heavy_check_mark:                         | ISO 3166-1 alpha-2 country of the company. | ES                                         |
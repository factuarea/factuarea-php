# SelfBillingAgreementSeries

The dedicated series of the supplier, created with the agreement. Every invoice issued under the agreement takes its next correlative number from it.


## Fields

| Field                                      | Type                                       | Required                                   | Description                                |
| ------------------------------------------ | ------------------------------------------ | ------------------------------------------ | ------------------------------------------ |
| `id`                                       | *string*                                   | :heavy_check_mark:                         | Public identifier (UUID v7) of the series. |
| `code`                                     | *string*                                   | :heavy_check_mark:                         | Code of the series (`FD1`, `FD2`…).        |
| `name`                                     | *string*                                   | :heavy_check_mark:                         | Name of the series.                        |
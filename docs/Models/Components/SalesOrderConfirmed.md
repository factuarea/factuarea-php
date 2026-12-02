# SalesOrderConfirmed

Confirmation of the order, by hand or by its verified payment. `null` while it has not happened.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `at`                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                 | :heavy_check_mark:                                                                            | When it happened (ISO 8601).                                                                  |
| `by`                                                                                          | [Components\SalesOrderConfirmedBy](../../Models/Components/SalesOrderConfirmedBy.md)          | :heavy_check_mark:                                                                            | User who did it, or `null` when it was a credential without a user or no author was recorded. |
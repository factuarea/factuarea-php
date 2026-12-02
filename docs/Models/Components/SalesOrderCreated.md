# SalesOrderCreated

Creation of the order. Published only when the user who created it is recorded: `null` for an order that came in from a web shop or a connected store, or that was created before the trace existed. `null` while it has not happened.


## Fields

| Field                                                                                         | Type                                                                                          | Required                                                                                      | Description                                                                                   |
| --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------- |
| `at`                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                 | :heavy_check_mark:                                                                            | When it happened (ISO 8601).                                                                  |
| `by`                                                                                          | [Components\SalesOrderCreatedBy](../../Models/Components/SalesOrderCreatedBy.md)              | :heavy_check_mark:                                                                            | User who did it, or `null` when it was a credential without a user or no author was recorded. |
# TreasuryOverviewProjectedMinimum

Minimum of the 30-day forecast; `null` without an opening balance or without `bank_balances:read`.


## Fields

| Field                                                             | Type                                                              | Required                                                          | Description                                                       |
| ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- | ----------------------------------------------------------------- |
| `weekEnd`                                                         | [\DateTime](https://www.php.net/manual/en/class.datetime.php)     | :heavy_check_mark:                                                | Last day of the week of the minimum.                              |
| `balance`                                                         | *string*                                                          | :heavy_check_mark:                                                | Projected balance at the close of that week, as a decimal string. |
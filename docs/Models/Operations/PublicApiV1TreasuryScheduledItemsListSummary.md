# PublicApiV1TreasuryScheduledItemsListSummary

What comes in and what goes out from today to the end of the horizon (`horizon`, 60 by default), over the unrealized occurrences.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `horizonEnd`                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | Last day of the horizon.                                      |
| `inflow`                                                      | [Operations\Inflow](../../Models/Operations/Inflow.md)        | :heavy_check_mark:                                            | N/A                                                           |
| `outflow`                                                     | [Operations\Outflow](../../Models/Operations/Outflow.md)      | :heavy_check_mark:                                            | N/A                                                           |
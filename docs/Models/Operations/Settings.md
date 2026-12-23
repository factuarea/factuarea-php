# Settings

Settings the rules are evaluated with.


## Fields

| Field                                                      | Type                                                       | Required                                                   | Description                                                |
| ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- |
| `maxBalanceAgeDays`                                        | *int*                                                      | :heavy_check_mark:                                         | Days after which a balance is too old to evaluate.         |
| `unusualChargeMultiplier`                                  | *int*                                                      | :heavy_check_mark:                                         | Times the usual amount that makes a charge unusual.        |
| `backlogDefaultMinAgeDays`                                 | *int*                                                      | :heavy_check_mark:                                         | Default minimum age in days of the unreconciled movements. |
| `cashGapHorizonDays`                                       | *int*                                                      | :heavy_check_mark:                                         | Horizon in days of the cash-gap rule.                      |
| `defaultCooldownHours`                                     | array<string, *int*>                                       | :heavy_check_mark:                                         | Default cooldown in hours of each type of rule.            |
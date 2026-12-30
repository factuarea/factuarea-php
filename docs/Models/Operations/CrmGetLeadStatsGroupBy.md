# CrmGetLeadStatsGroupBy

Optional breakdown: by `owner` (open and total leads of each person you can see) or by `week` of creation (Monday, UTC). Weeks run from `created_from` to `created_to`, or cover the last 12, with empty weeks at zero. `groups` is `null` without it or when you cannot read that field.


## Values

| Name    | Value   |
| ------- | ------- |
| `Owner` | owner   |
| `Week`  | week    |
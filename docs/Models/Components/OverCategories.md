# OverCategories


## Fields

| Field                                                      | Type                                                       | Required                                                   | Description                                                |
| ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- |
| `count`                                                    | *int*                                                      | :heavy_check_mark:                                         | Categories with a budget whose spend exceeds it.           |
| `overAmount`                                               | *string*                                                   | :heavy_check_mark:                                         | How much they exceed it all together, as a decimal string. |
| `names`                                                    | array<*string*>                                            | :heavy_check_mark:                                         | Names of the three that exceed it the most.                |
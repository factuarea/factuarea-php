# VeriFactuRequirementRemissionTotals

Records of the remission by result. It always carries the six keys, with 0 when there is none.


## Fields

| Field                                               | Type                                                | Required                                            | Description                                         |
| --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- |
| `pending`                                           | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `pending`.              |
| `accepted`                                          | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `accepted`.             |
| `acceptedWithErrors`                                | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `accepted_with_errors`. |
| `rejected`                                          | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `rejected`.             |
| `duplicate`                                         | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `duplicate`.            |
| `notSent`                                           | *int*                                               | :heavy_check_mark:                                  | Records of the remission in `not_sent`.             |
# Counts

Installments of the whole loan by status.


## Fields

| Field                                 | Type                                  | Required                              | Description                           |
| ------------------------------------- | ------------------------------------- | ------------------------------------- | ------------------------------------- |
| `all`                                 | *int*                                 | :heavy_check_mark:                    | All the installments.                 |
| `scheduled`                           | *int*                                 | :heavy_check_mark:                    | Pending installments.                 |
| `matched`                             | *int*                                 | :heavy_check_mark:                    | Installments matched with a movement. |
| `skipped`                             | *int*                                 | :heavy_check_mark:                    | Skipped installments.                 |
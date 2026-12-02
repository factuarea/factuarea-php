# ProductAvailabilityStatus

`untracked`: the product does not manage stock (`manage_stock: false` or a service). `out_of_stock`: available stock of 0 or negative. `low`: available stock at or below the minimum threshold. `in_stock`: the rest.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `InStock`    | in_stock     |
| `Low`        | low          |
| `OutOfStock` | out_of_stock |
| `Untracked`  | untracked    |
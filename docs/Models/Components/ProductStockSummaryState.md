# ProductStockSummaryState

The WORST state among its destinations: `negative` (a balance below zero), `out_of_stock` (a balance of zero or less), `below_minimum` (a balance at or below its minimum) or `ok`. The minimum of a destination is its own `low_stock_threshold` when greater than zero and, if it has none, the default low-stock threshold of the company.


## Values

| Name           | Value          |
| -------------- | -------------- |
| `Negative`     | negative       |
| `OutOfStock`   | out_of_stock   |
| `BelowMinimum` | below_minimum  |
| `Ok`           | ok             |
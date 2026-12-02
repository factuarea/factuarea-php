# ReceiveStockTransferRequestQuantity

Quantity received NOW, not the running total: receiving ADDS to what the line had already received, and the reception may be repeated until everything dispatched has arrived. Greater than zero and with at most four decimals; a quantity that takes the line above what was dispatched is rejected as a business-rule violation.


## Supported Types

### `string`

```php
/**
* @var string
*/
string $value = /* values here */
```

### `float`

```php
/**
* @var float
*/
float $value = /* values here */
```


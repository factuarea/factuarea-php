# CreateFixedAssetRequestAmortizableValue

Amortizable value in euros, above zero and with at most two decimals (`"1557.20"`). REQUIRED when `origin` is not sent. With `origin` it is DERIVED by the server from the expense line (base after discount plus the VAT that is not deductible) and any value sent is ignored.


## Supported Types

### `float`

```php
/**
* @var float
*/
float $value = /* values here */
```

### `string`

```php
/**
* @var string
*/
string $value = /* values here */
```


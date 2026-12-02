# CreatePurchaseInvoiceRequestDepreciationRate

Straight-line yearly depreciation rate in percent, above 0 and up to 100, with at most two decimals and a dot (`"25.00"`). It cannot exceed the maximum of the type, for example 26 % for `it_equipment` (422 `fixed_asset_rate_exceeds_type_maximum`).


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


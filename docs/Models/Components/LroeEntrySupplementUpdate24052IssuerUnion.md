# LroeEntrySupplementUpdate24052IssuerUnion

Field `Emisor de la factura`. Part of the identity of the entry (leaf `EmisorFacturaRecibida` of its natural key): changing its value can replace the entry with a new one, and the response then carries the `id` of the entry that replaces it. Send either the NIF (`type: NIF`) or a foreign document (`type: IDOtro`), never fields of both.


## Supported Types

### `Components\LroeEntrySupplementUpdate24052IssuerNif`

```php
/**
* @var \Factuarea\Sdk\Models\Components\LroeEntrySupplementUpdate24052IssuerNif
*/
Components\LroeEntrySupplementUpdate24052IssuerNif $value = /* values here */
```

### `Components\LroeEntrySupplementUpdate24052IssuerIDOtro`

```php
/**
* @var \Factuarea\Sdk\Models\Components\LroeEntrySupplementUpdate24052IssuerIDOtro
*/
Components\LroeEntrySupplementUpdate24052IssuerIDOtro $value = /* values here */
```


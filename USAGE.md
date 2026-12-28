<!-- Start SDK Example Usage [usage] -->
### Read the calling credential

Tells which account and which companies the API key reaches.

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->account->publicApiV1AccountShow(
    factuareaVersion: LocalDate::parse('2026-06-01')
);

if ($response->object !== null) {
    // handle response
}
```

### Read the documents above the plan limit

The account identifier is the `data->account->id` of the previous response.

```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();



$response = $sdk->account->publicApiV1AccountDocumentOverage(
    account: 'b423657e-576a-45eb-8951-83203126b31f',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
<!-- End SDK Example Usage [usage] -->
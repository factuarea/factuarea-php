# Storefront.Orders

## Overview

### Available Operations

* [publicApiV1StorefrontOrdersConfirmPayment](#publicapiv1storefrontordersconfirmpayment) - Confirm the payment of a storefront order
* [publicApiV1StorefrontOrdersCreate](#publicapiv1storefrontorderscreate) - Create a storefront order
* [publicApiV1StorefrontOrdersShow](#publicapiv1storefrontordersshow) - Retrieve a storefront order
* [publicApiV1StorefrontOrdersTracking](#publicapiv1storefrontorderstracking) - Retrieve the shipment tracking of a storefront order
* [publicApiV1StorefrontOrdersCheckout](#publicapiv1storefrontorderscheckout) - Start the checkout of a storefront order

## publicApiV1StorefrontOrdersConfirmPayment

Close the purchase when the shopper returns from the gateway, with the payment session id; authenticated with the publishable storefront key.
- The ONLY irreversible shopper-lane operation: a held payment CONFIRMS a draft order and issues its invoice, dated the issuing day, with the first verification day as operation date if different. `Idempotency-Key` is REQUIRED.
- The payment is recorded first: if invoicing fails it stays verified for the merchant to retry. The gateway notice runs the same sequence if the shopper does not return.
- In TEST MODE payment is `simulated`, with no invoice.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.confirm_payment" method="post" path="/companies/{company}/storefront/orders/{order}/confirm-payment" example="api_key_expired" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest(
    company: '8c991475-99fc-4871-8c2e-2b6a680b0902',
    order: 'a1faaf0f-d8d0-474b-81fc-ed3ee06c4d4d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConfirmStorefrontCheckoutRequest(
        sessionId: '<id>',
    ),
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersConfirmPayment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.confirm_payment" method="post" path="/companies/{company}/storefront/orders/{order}/confirm-payment" example="api_key_revoked" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest(
    company: '0d3595a1-d34e-4c74-bc04-ff81dd52b975',
    order: '33c7321f-b6d6-43cb-bfcf-f61e21180ea1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConfirmStorefrontCheckoutRequest(
        sessionId: '<id>',
    ),
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersConfirmPayment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.confirm_payment" method="post" path="/companies/{company}/storefront/orders/{order}/confirm-payment" example="invalid_api_key" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest(
    company: 'cc93186b-2d51-44f0-bb98-cc8be07c150e',
    order: 'c12a2185-18b6-4c02-9af9-5621f824efec',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConfirmStorefrontCheckoutRequest(
        sessionId: '<id>',
    ),
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersConfirmPayment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.confirm_payment" method="post" path="/companies/{company}/storefront/orders/{order}/confirm-payment" example="ip_not_allowed" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest(
    company: '5bfeca01-a695-4109-acd4-de4106ab5ac8',
    order: '92029991-a74d-40e0-b627-b3a9d74cbf21',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConfirmStorefrontCheckoutRequest(
        sessionId: '<id>',
    ),
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersConfirmPayment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.confirm_payment" method="post" path="/companies/{company}/storefront/orders/{order}/confirm-payment" example="missing_api_key" -->
```php
declare(strict_types=1);

require 'vendor/autoload.php';

use Brick\DateTime\LocalDate;
use Factuarea\Sdk;
use Factuarea\Sdk\Models\Components;
use Factuarea\Sdk\Models\Operations;

$sdk = Sdk\Factuarea::builder()
    ->setSecurity(
        new Components\Security(
            bearerAuth: '<YOUR_BEARER_TOKEN_HERE>',
        )
    )
    ->build();

$request = new Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest(
    company: '2b155cf5-143f-4f94-b45e-797dffba2cbf',
    order: '38be152c-d6fc-405a-bc29-e4844f0b033f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\ConfirmStorefrontCheckoutRequest(
        sessionId: '<id>',
    ),
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersConfirmPayment(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                  | Type                                                                                                                                       | Required                                                                                                                                   | Description                                                                                                                                |
| ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                                 | [Operations\PublicApiV1StorefrontOrdersConfirmPaymentRequest](../../Models/Operations/PublicApiV1StorefrontOrdersConfirmPaymentRequest.md) | :heavy_check_mark:                                                                                                                         | The request object to use for the request.                                                                                                 |

### Response

**[?Operations\PublicApiV1StorefrontOrdersConfirmPaymentResponse](../../Models/Operations/PublicApiV1StorefrontOrdersConfirmPaymentResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 401, 403, 404, 409, 410, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1StorefrontOrdersCreate

Turn a cart into a real sales order, authenticated with the publishable storefront key.
- `Idempotency-Key` is REQUIRED (same key and body return the same order); the optional external id is unique PER COMPANY and also dedupes. The price is the server's: lines are re-priced and body amounts ignored.
- One line without enough units rejects the WHOLE order; shopper needs name, email and shipping address, the tax id is optional (no business contact without it).
- In TEST MODE the effect is simulated; returns the order with public id, number, status, channel, lines and totals.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="api_key_expired" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: 'cdff0ba7-61c2-474c-9c1f-4f40f424e64e',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="api_key_revoked" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: 'ad47474a-77bf-4e81-82e5-43f330555d09',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="invalid_api_key" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: '5fbf8267-aac2-45f9-b307-871a2e50f7b9',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="ip_not_allowed" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: '3e2b6554-2276-432a-a57a-bc13bbc4acab',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="missing_api_key" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: 'e10bbfcc-237e-4f17-b26c-01c5792d3625',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_invalid_enum

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="parameter_invalid_enum" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: 'a2e50f7b-9dad-4474-b74a-77bfe812e543',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_invalid_format

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="parameter_invalid_format" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: '94c7f8ff-92e1-40bb-bfcc-237ef1726c01',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_invalid_range

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="parameter_invalid_range" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: '5792d362-5e5f-4bf8-8267-aac25f930787',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: parameter_unknown

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.create" method="post" path="/companies/{company}/storefront/orders" example="parameter_unknown" -->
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

$body = new Components\CreateStorefrontOrderRequest(
    marketingConsent: true,
    buyerName: '<value>',
    buyerEmail: 'Alverta.Schumm@gmail.com',
    shippingAddressLine: '<value>',
    shippingCity: '<value>',
    shippingCountry: '<value>',
);

$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCreate(
    company: '5105d607-df52-42f2-9086-6cf340e47487',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateStorefrontOrderRequest](../../Models/Components/CreateStorefrontOrderRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                                          | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\PublicApiV1StorefrontOrdersCreateResponse](../../Models/Operations/PublicApiV1StorefrontOrdersCreateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1StorefrontOrdersShow

Retrieve the order a shopper placed by its public id (lines, totals, order and payment situation, issued invoice), authenticated with the publishable storefront key.
- The fields are an INCLUSION list: cost, margin, supplier and internal notes are never published.
- The payment situation is one of `not_started`, `link_issued`, `verified`, `paid`, `simulated`; this read only reports `not_started` or `paid`.
- 410 `link_expired` or `link_revoked` when the public link is closed; another company's order answers 404 `sales_order_not_found`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.show" method="get" path="/companies/{company}/storefront/orders/{order}" -->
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



$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersShow(
    company: '038430c3-6af7-4f75-acb0-09652848e5d8',
    order: '72284929-e53d-430b-9a38-99f8f29ed33a',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `order`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the storefront order.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StorefrontOrdersShowResponse](../../Models/Operations/PublicApiV1StorefrontOrdersShowResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 410, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StorefrontOrdersTracking

Follow the shipment of an order with eight always-present fields: shipment flag, situation, Spanish label, carrier name, expected delivery date, tracking number, tracking address and package count.
- Authenticated with the publishable storefront key.
- An order not yet shipped is NOT an error: no shipment, empty data fields and zero packages. Situation is one of `pending`, `picking`, `prepared`, `handed_over`, `in_transit`, `delivered`, `failed`.
- 410 `link_expired`/`link_revoked` if the order link is closed; 404 `sales_order_not_found`.

### Example Usage: con_envio

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.tracking" method="get" path="/companies/{company}/storefront/orders/{order}/tracking" example="con_envio" -->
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



$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersTracking(
    company: '2ac17e37-eb30-4c69-9879-ba927922e96d',
    order: '2a6168d4-c692-4624-a544-3cb2ada00623',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: sin_envio

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.tracking" method="get" path="/companies/{company}/storefront/orders/{order}/tracking" example="sin_envio" -->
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



$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersTracking(
    company: '163147e5-337c-4dde-b124-053c21e3ca16',
    order: 'a0dcdb4d-1955-4c10-824a-4d2d2296dae8',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `order`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the storefront order.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1StorefrontOrdersTrackingResponse](../../Models/Operations/PublicApiV1StorefrontOrdersTrackingResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 410, 429 | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## publicApiV1StorefrontOrdersCheckout

Issue the address where a shopper pays a placed order; returns it with its expiry and whether it was simulated.
- Uses the publishable storefront key. Amount, currency and gateway account come from the order; any sent in the body is ignored.
- The body takes only a RELATIVE return path (max 512 chars) and the full-invoice request. Asking again while valid returns the SAME address: no idempotency key needed.
- 422 `sales_order_not_payable`/`payment_provider_not_connected`; 404 `sales_order_not_found`; 410 `link_expired`/`link_revoked` on a closed order link, creating no payment session.

### Example Usage: enlace_real

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.checkout" method="post" path="/companies/{company}/storefront/orders/{order}/checkout" example="enlace_real" -->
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



$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCheckout(
    company: 'db24e862-274f-493a-903d-9b3549e9198d',
    order: '378fc2c5-f9df-4ede-9e0c-d2ce90001ac2',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: $body

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: enlace_simulado

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.checkout" method="post" path="/companies/{company}/storefront/orders/{order}/checkout" example="enlace_simulado" -->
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



$response = $sdk->storefront->orders->publicApiV1StorefrontOrdersCheckout(
    company: 'c0fcf189-aeb4-44b1-ac80-deffa96fa834',
    order: 'f09f7944-3824-40c2-bc9c-3f37b37fb2ae',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: $body

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `order`                                                                                                                                                                                                                                                                                                                                                                      | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the storefront order.                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [?Components\StartStorefrontCheckoutRequest](../../Models/Components/StartStorefrontCheckoutRequest.md)                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1StorefrontOrdersCheckoutResponse](../../Models/Operations/PublicApiV1StorefrontOrdersCheckoutResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 401, 403, 404, 409, 410, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
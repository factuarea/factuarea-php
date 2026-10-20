# Storefront.Orders.BuyerIdentity

## Overview

### Available Operations

* [publicApiV1StorefrontOrdersBuyerIdentityUpdate](#publicapiv1storefrontordersbuyeridentityupdate) - Update the buyer fiscal identity of a storefront order

## publicApiV1StorefrontOrdersBuyerIdentityUpdate

Complete the buyer fiscal identity of a placed order not invoiced yet (a draft, or one its payment confirmed), with the publishable storefront key; the body is PARTIAL (tax id, five billing address fields, full invoice request).
- Above the simplified invoice ceiling, identification and address are required, else 422 `buyer_identity_incomplete_for_full_invoice`.
- It promotes the buyer to a contact, reusing the one with that tax id.
- 422 `sales_order_not_payable`; another company's order answers 404; no idempotency key needed.

### Example Usage: completo

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.buyer_identity.update" method="patch" path="/companies/{company}/storefront/orders/{order}/buyer-identity" example="completo" -->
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

$request = new Operations\PublicApiV1StorefrontOrdersBuyerIdentityUpdateRequest(
    company: '4e0cb7dd-fcbc-47aa-8ab9-d3c153a32881',
    order: 'faa7c42d-66c5-4d08-9a87-10a3873be16e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateStorefrontBuyerIdentityRequest(
        buyerTaxId: 'B12345674',
        billingAddressLine: 'Calle Mayor 12, 3º B',
        billingCity: 'Alicante',
        billingProvince: 'Alicante',
        billingPostalCode: '03001',
        billingCountry: 'ES',
        fullInvoiceRequested: true,
    ),
);

$response = $sdk->storefront->orders->buyerIdentity->publicApiV1StorefrontOrdersBuyerIdentityUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: minimo

<!-- UsageSnippet language="php" operationID="public-api.v1.storefront.orders.buyer_identity.update" method="patch" path="/companies/{company}/storefront/orders/{order}/buyer-identity" example="minimo" -->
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

$request = new Operations\PublicApiV1StorefrontOrdersBuyerIdentityUpdateRequest(
    company: '05232895-4db7-4342-b32f-72ef0bfecc16',
    order: '4b18b715-865c-4ee5-a5a6-2f3cfc29f408',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    body: new Components\UpdateStorefrontBuyerIdentityRequest(
        buyerTaxId: 'B12345674',
    ),
);

$response = $sdk->storefront->orders->buyerIdentity->publicApiV1StorefrontOrdersBuyerIdentityUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                            | Type                                                                                                                                                 | Required                                                                                                                                             | Description                                                                                                                                          |
| ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                                           | [Operations\PublicApiV1StorefrontOrdersBuyerIdentityUpdateRequest](../../Models/Operations/PublicApiV1StorefrontOrdersBuyerIdentityUpdateRequest.md) | :heavy_check_mark:                                                                                                                                   | The request object to use for the request.                                                                                                           |

### Response

**[?Operations\PublicApiV1StorefrontOrdersBuyerIdentityUpdateResponse](../../Models/Operations/PublicApiV1StorefrontOrdersBuyerIdentityUpdateResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 401, 403, 404, 409, 410, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
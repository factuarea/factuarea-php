# SelfBilling

## Overview

### Available Operations

* [publicApiV1SelfBillingPoliceRegister](#publicapiv1selfbillingpoliceregister) - Download the police register of a period

## publicApiV1SelfBillingPoliceRegister

Download the police register of Organic Law 4/2015 (art. 25) as an Excel file: one row per purchase receipt and per self-billed invoice issued in the period.
- Voided documents are marked and never omitted. Each row carries the full identity document of the seller or supplier.
- `from` and `to` are required (`YYYY-MM-DD`); `series_id` (optional) gives the register of one series only. An invalid period returns 422 `police_register_period_invalid`; above the document cap, 413 `export_document_cap_exceeded`.
- Packaging is metered per company: 429 `export_budget_exceeded` with `Retry-After`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.self_billing.police_register" method="get" path="/companies/{company}/self-billing/police-register" -->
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

$request = new Operations\PublicApiV1SelfBillingPoliceRegisterRequest(
    company: '11c38409-1aed-40bf-ab78-37c7d074f701',
    from: LocalDate::parse('2024-04-12'),
    to: LocalDate::parse('2025-06-29'),
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->selfBilling->publicApiV1SelfBillingPoliceRegister(
    request: $request
);

if ($response->bytes !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\PublicApiV1SelfBillingPoliceRegisterRequest](../../Models/Operations/PublicApiV1SelfBillingPoliceRegisterRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\PublicApiV1SelfBillingPoliceRegisterResponse](../../Models/Operations/PublicApiV1SelfBillingPoliceRegisterResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 413, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |
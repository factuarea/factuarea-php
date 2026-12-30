# CrmAccessPolicies

## Overview

### Available Operations

* [crmListCrmAccessPolicies](#crmlistcrmaccesspolicies) - List CRM permissions
* [crmSetCrmAccessPolicy](#crmsetcrmaccesspolicy) - Set the CRM permissions of a person

## crmListCrmAccessPolicies

Return the CRM permissions of each person in the company, page by page.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListCrmAccessPolicies" method="get" path="/companies/{company}/crm/access-policies" example="success" -->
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

$request = new Operations\CrmListCrmAccessPoliciesRequest(
    company: '30134b2e-04c3-4939-8ec0-c6f31c626731',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmAccessPolicies->crmListCrmAccessPolicies(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\CrmListCrmAccessPoliciesRequest](../../Models/Operations/CrmListCrmAccessPoliciesRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\CrmListCrmAccessPoliciesResponse](../../Models/Operations/CrmListCrmAccessPoliciesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmSetCrmAccessPolicy

Turn the CRM on or off for a person and choose what they see.
- `visibility` is `own` for their records, `team` for those of their teams or `company` for all of them.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSetCrmAccessPolicy" method="patch" path="/companies/{company}/crm/access-policies/{user}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSetCrmAccessPolicyRequest(
    company: 'a16cc162-fc45-4902-85ce-35408dc31917',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    user: 'af1ee0b8-96b2-4f80-87a6-c8da506a35f1',
    body: new Components\SetCrmAccessPolicyV1Request(
        enabled: false,
        visibility: Components\SetCrmAccessPolicyV1RequestVisibility::Company,
        expectedVersion: 749890,
    ),
);

$response = $sdk->crmAccessPolicies->crmSetCrmAccessPolicy(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSetCrmAccessPolicy" method="patch" path="/companies/{company}/crm/access-policies/{user}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSetCrmAccessPolicyRequest(
    company: '38073cdb-512a-4a5a-96d0-3be9f8f35f72',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    user: '585f0f42-b538-4864-9140-db7b8e1cacf9',
    body: new Components\SetCrmAccessPolicyV1Request(
        enabled: false,
        visibility: Components\SetCrmAccessPolicyV1RequestVisibility::Company,
        expectedVersion: 749890,
    ),
);

$response = $sdk->crmAccessPolicies->crmSetCrmAccessPolicy(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSetCrmAccessPolicy" method="patch" path="/companies/{company}/crm/access-policies/{user}" example="success" -->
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

$request = new Operations\CrmSetCrmAccessPolicyRequest(
    company: '3f9449d2-bfc2-4412-984b-c75458d5a46e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    user: '05b99dbe-7b16-45e7-a844-86cb01cca275',
    body: new Components\SetCrmAccessPolicyV1Request(
        enabled: false,
        visibility: Components\SetCrmAccessPolicyV1RequestVisibility::Company,
        expectedVersion: 749890,
    ),
);

$response = $sdk->crmAccessPolicies->crmSetCrmAccessPolicy(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSetCrmAccessPolicy" method="patch" path="/companies/{company}/crm/access-policies/{user}" example="unsupported_api_version" -->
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

$request = new Operations\CrmSetCrmAccessPolicyRequest(
    company: '46764f99-f80c-470d-93aa-05d4bf3e0460',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    user: '48c9f14c-e07a-4a2c-b798-d6f1b603cfec',
    body: new Components\SetCrmAccessPolicyV1Request(
        enabled: false,
        visibility: Components\SetCrmAccessPolicyV1RequestVisibility::Company,
        expectedVersion: 749890,
    ),
);

$response = $sdk->crmAccessPolicies->crmSetCrmAccessPolicy(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmSetCrmAccessPolicyRequest](../../Models/Operations/CrmSetCrmAccessPolicyRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmSetCrmAccessPolicyResponse](../../Models/Operations/CrmSetCrmAccessPolicyResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# CrmConfiguration

## Overview

### Available Operations

* [crmConfigurationArchiveFieldDefinition](#crmconfigurationarchivefielddefinition) - Archive a custom field
* [crmConfigurationEnableContactLifecycle](#crmconfigurationenablecontactlifecycle) - Turn on the stages of contacts
* [crmConfigurationExportCrmFieldValues](#crmconfigurationexportcrmfieldvalues) - Export the custom fields of a record
* [crmConfigurationGetCrmFieldValues](#crmconfigurationgetcrmfieldvalues) - Retrieve the custom fields of a record
* [crmConfigurationReplaceCrmFieldValues](#crmconfigurationreplacecrmfieldvalues) - Update the custom fields of a record
* [crmConfigurationGetCrmOptions](#crmconfigurationgetcrmoptions) - List the options of a field
* [crmConfigurationListCrmConfiguration](#crmconfigurationlistcrmconfiguration) - List custom fields
* [crmConfigurationPreviewCrmFieldValues](#crmconfigurationpreviewcrmfieldvalues) - Check the custom fields of a record
* [crmConfigurationSaveFieldDefinition](#crmconfigurationsavefielddefinition) - Create or update a custom field
* [crmConfigurationSaveFieldOption](#crmconfigurationsavefieldoption) - Create or update an option of a field

## crmConfigurationArchiveFieldDefinition

Archive a custom field. The values already saved are kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Only owners and administrators can do it.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationArchiveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/{id}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmConfigurationArchiveFieldDefinitionRequest(
    company: '43497865-f0ab-4f29-8e08-90133d1eedd6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '6e1e46a0-a4d5-4556-9051-e41fe72753bf',
    body: new Components\CrmConfigurationarchiveFieldDefinitionRequest(
        expectedVersion: 56146,
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationArchiveFieldDefinition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationArchiveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/{id}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\CrmConfigurationArchiveFieldDefinitionRequest(
    company: '63857e78-4b34-437b-8ac4-5a5150034eb1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: 'd51e8368-de84-47c2-b457-1fc3cf10518a',
    body: new Components\CrmConfigurationarchiveFieldDefinitionRequest(
        expectedVersion: 56146,
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationArchiveFieldDefinition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationArchiveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/{id}/archive" example="success" -->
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

$request = new Operations\CrmConfigurationArchiveFieldDefinitionRequest(
    company: '8eefb23f-f7d8-4b75-9695-196a69744952',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: 'b6794284-b015-4b75-8e8c-61d615e40409',
    body: new Components\CrmConfigurationarchiveFieldDefinitionRequest(
        expectedVersion: 56146,
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationArchiveFieldDefinition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationArchiveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/{id}/archive" example="unsupported_api_version" -->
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

$request = new Operations\CrmConfigurationArchiveFieldDefinitionRequest(
    company: 'c6e034c2-e27a-4837-811d-3f8c1958b5c3',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '8e0bd80b-f5c9-4aaf-b234-89ab8e49edfd',
    body: new Components\CrmConfigurationarchiveFieldDefinitionRequest(
        expectedVersion: 56146,
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationArchiveFieldDefinition(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                            | Type                                                                                                                                 | Required                                                                                                                             | Description                                                                                                                          |
| ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                           | [Operations\CrmConfigurationArchiveFieldDefinitionRequest](../../Models/Operations/CrmConfigurationArchiveFieldDefinitionRequest.md) | :heavy_check_mark:                                                                                                                   | The request object to use for the request.                                                                                           |

### Response

**[?Operations\CrmConfigurationArchiveFieldDefinitionResponse](../../Models/Operations/CrmConfigurationArchiveFieldDefinitionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationEnableContactLifecycle

Turn on the field that says at which stage of the relationship each contact is.
- Only owners and administrators can do it.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationEnableContactLifecycle" method="post" path="/companies/{company}/crm/configuration/contact-lifecycle" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmConfigurationenableContactLifecycleRequest(
    expectedCatalogVersion: 709868,
);

$response = $sdk->crmConfiguration->crmConfigurationEnableContactLifecycle(
    company: 'eda9cfc5-4db6-47c3-bb1a-385fb6fa3079',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationEnableContactLifecycle" method="post" path="/companies/{company}/crm/configuration/contact-lifecycle" example="retired_active_profile_header" -->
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

$body = new Components\CrmConfigurationenableContactLifecycleRequest(
    expectedCatalogVersion: 709868,
);

$response = $sdk->crmConfiguration->crmConfigurationEnableContactLifecycle(
    company: '3d6af838-bad2-4076-aa2d-ead22985a80b',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationEnableContactLifecycle" method="post" path="/companies/{company}/crm/configuration/contact-lifecycle" example="success" -->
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

$body = new Components\CrmConfigurationenableContactLifecycleRequest(
    expectedCatalogVersion: 709868,
);

$response = $sdk->crmConfiguration->crmConfigurationEnableContactLifecycle(
    company: 'edf8a121-956b-4dc9-8032-5e80f8ad4df2',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationEnableContactLifecycle" method="post" path="/companies/{company}/crm/configuration/contact-lifecycle" example="unsupported_api_version" -->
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

$body = new Components\CrmConfigurationenableContactLifecycleRequest(
    expectedCatalogVersion: 709868,
);

$response = $sdk->crmConfiguration->crmConfigurationEnableContactLifecycle(
    company: 'ec421015-a5da-4de2-9af5-da3c9afcf4d4',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmConfigurationenableContactLifecycleRequest](../../Models/Components/CrmConfigurationenableContactLifecycleRequest.md)                                                                                                                                                                                                                                                                                                                                                                                        | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmConfigurationEnableContactLifecycleResponse](../../Models/Operations/CrmConfigurationEnableContactLifecycleResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationExportCrmFieldValues

Return the values of the custom fields of a record in a format meant for exporting.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmConfigurationExportCrmFieldValues" method="get" path="/companies/{company}/crm/configuration/values/{scope}/{id}/export" example="success" -->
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



$response = $sdk->crmConfiguration->crmConfigurationExportCrmFieldValues(
    company: 'e7b66d60-1632-4901-b2ac-a93d2392de54',
    id: 'e01024e6-f79d-4233-a10a-45453c83fdc4',
    scope: Operations\CrmConfigurationExportCrmFieldValuesScope::Contact,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->crmConfigurationExport !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `id`                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the record that owns the CRM field values.                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `scope`                                                                                                                                                                                                                                                                                                                                                                      | [Operations\CrmConfigurationExportCrmFieldValuesScope](../../Models/Operations/CrmConfigurationExportCrmFieldValuesScope.md)                                                                                                                                                                                                                                                 | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Owner type of the configuration values: `contact` or `opportunity` (the export only accepts `contact`).                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmConfigurationExportCrmFieldValuesResponse](../../Models/Operations/CrmConfigurationExportCrmFieldValuesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationGetCrmFieldValues

Return the values of the custom fields of a contact or an opportunity.
- For an opportunity the key also needs `crm_opportunities:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmConfigurationGetCrmFieldValues" method="get" path="/companies/{company}/crm/configuration/values/{scope}/{id}" example="success" -->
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



$response = $sdk->crmConfiguration->crmConfigurationGetCrmFieldValues(
    company: 'a1ee3f55-b744-4d26-8736-6291596f8258',
    id: '5ee0e4c9-e656-42e3-9b4d-ed1918da8c2e',
    scope: Operations\CrmConfigurationGetCrmFieldValuesScope::Opportunity,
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
| `id`                                                                                                                                                                                                                                                                                                                                                                         | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the record that owns the CRM field values.                                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `scope`                                                                                                                                                                                                                                                                                                                                                                      | [Operations\CrmConfigurationGetCrmFieldValuesScope](../../Models/Operations/CrmConfigurationGetCrmFieldValuesScope.md)                                                                                                                                                                                                                                                       | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Owner type of the configuration values: `contact` or `opportunity` (the export only accepts `contact`).                                                                                                                                                                                                                                                                      |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmConfigurationGetCrmFieldValuesResponse](../../Models/Operations/CrmConfigurationGetCrmFieldValuesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationReplaceCrmFieldValues

Save the values of the custom fields of a contact or an opportunity.
- Send the `definition_version` and the `value_version` you last read. If either has changed, the answer is `409`.
- For an opportunity the key also needs `crm_configuration:read`, `crm_opportunities:read` and `crm_opportunities:write`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationReplaceCrmFieldValues" method="patch" path="/companies/{company}/crm/configuration/values/{scope}/{id}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmConfigurationReplaceCrmFieldValuesRequest(
    company: 'e530a175-0d64-44d6-8129-681c2c53facd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '4f37a2d4-c462-490f-a745-56a149476373',
    scope: Operations\CrmConfigurationReplaceCrmFieldValuesScope::Contact,
    body: new Components\CrmConfigurationreplaceFieldValuesRequest(
        definitionVersion: 568785,
        valueVersion: 234651,
        values: [
            new Components\CrmConfigurationreplaceFieldValuesRequestValue(
                fieldId: '<id>',
                fieldVersion: 784418,
                value: null,
            ),
        ],
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationReplaceCrmFieldValues(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationReplaceCrmFieldValues" method="patch" path="/companies/{company}/crm/configuration/values/{scope}/{id}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmConfigurationReplaceCrmFieldValuesRequest(
    company: '1668b040-ba1a-4f03-9906-f0ad09249e24',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '9265058f-ae1d-4090-a0b4-e6ab23e24ab4',
    scope: Operations\CrmConfigurationReplaceCrmFieldValuesScope::Contact,
    body: new Components\CrmConfigurationreplaceFieldValuesRequest(
        definitionVersion: 568785,
        valueVersion: 234651,
        values: [
            new Components\CrmConfigurationreplaceFieldValuesRequestValue(
                fieldId: '<id>',
                fieldVersion: 784418,
                value: null,
            ),
        ],
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationReplaceCrmFieldValues(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationReplaceCrmFieldValues" method="patch" path="/companies/{company}/crm/configuration/values/{scope}/{id}" example="success" -->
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

$request = new Operations\CrmConfigurationReplaceCrmFieldValuesRequest(
    company: '7b4bc83d-85bb-48e3-8e96-c166a95e1b80',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '99d9e5b3-e7de-44b4-a7b3-229a504f20a3',
    scope: Operations\CrmConfigurationReplaceCrmFieldValuesScope::Opportunity,
    body: new Components\CrmConfigurationreplaceFieldValuesRequest(
        definitionVersion: 568785,
        valueVersion: 234651,
        values: [
            new Components\CrmConfigurationreplaceFieldValuesRequestValue(
                fieldId: '<id>',
                fieldVersion: 784418,
                value: null,
            ),
        ],
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationReplaceCrmFieldValues(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationReplaceCrmFieldValues" method="patch" path="/companies/{company}/crm/configuration/values/{scope}/{id}" example="unsupported_api_version" -->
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

$request = new Operations\CrmConfigurationReplaceCrmFieldValuesRequest(
    company: '496bfff5-8bb0-47b9-aa5b-2d7471e9d8be',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    id: '83b85651-5e65-4dfb-b5f0-928c174d0cef',
    scope: Operations\CrmConfigurationReplaceCrmFieldValuesScope::Opportunity,
    body: new Components\CrmConfigurationreplaceFieldValuesRequest(
        definitionVersion: 568785,
        valueVersion: 234651,
        values: [
            new Components\CrmConfigurationreplaceFieldValuesRequestValue(
                fieldId: '<id>',
                fieldVersion: 784418,
                value: null,
            ),
        ],
    ),
);

$response = $sdk->crmConfiguration->crmConfigurationReplaceCrmFieldValues(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\CrmConfigurationReplaceCrmFieldValuesRequest](../../Models/Operations/CrmConfigurationReplaceCrmFieldValuesRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\CrmConfigurationReplaceCrmFieldValuesResponse](../../Models/Operations/CrmConfigurationReplaceCrmFieldValuesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationGetCrmOptions

Return the values you can choose in a field, with search and cursor pagination.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmConfigurationGetCrmOptions" method="get" path="/companies/{company}/crm/configuration/options" example="success" -->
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

$request = new Operations\CrmConfigurationGetCrmOptionsRequest(
    company: 'cad87f13-942d-437a-9c49-ad32ef4c52b0',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    kind: Operations\CrmConfigurationGetCrmOptionsKind::FieldOption,
);

$response = $sdk->crmConfiguration->crmConfigurationGetCrmOptions(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\CrmConfigurationGetCrmOptionsRequest](../../Models/Operations/CrmConfigurationGetCrmOptionsRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\CrmConfigurationGetCrmOptionsResponse](../../Models/Operations/CrmConfigurationGetCrmOptionsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationListCrmConfiguration

Return the custom fields of contacts and opportunities, with their groups and options.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmConfigurationListCrmConfiguration" method="get" path="/companies/{company}/crm/configuration" example="success" -->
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

$request = new Operations\CrmConfigurationListCrmConfigurationRequest(
    company: 'b9bf8f53-34fc-4fa2-8b49-114b7c5b9810',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmConfiguration->crmConfigurationListCrmConfiguration(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                        | Type                                                                                                                             | Required                                                                                                                         | Description                                                                                                                      |
| -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                       | [Operations\CrmConfigurationListCrmConfigurationRequest](../../Models/Operations/CrmConfigurationListCrmConfigurationRequest.md) | :heavy_check_mark:                                                                                                               | The request object to use for the request.                                                                                       |

### Response

**[?Operations\CrmConfigurationListCrmConfigurationResponse](../../Models/Operations/CrmConfigurationListCrmConfigurationResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationPreviewCrmFieldValues

Check the values of the custom fields of a record before saving them.
- It only checks: nothing is saved.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationPreviewCrmFieldValues" method="post" path="/companies/{company}/crm/configuration/values/preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmConfigurationpreviewFieldValuesRequest(
    scope: Components\CrmConfigurationpreviewFieldValuesRequestScope::Opportunity,
    definitionVersion: 145946,
    valueVersion: 239740,
    values: [
        new Components\CrmConfigurationpreviewFieldValuesRequestValue(
            fieldId: '<id>',
            fieldVersion: 777756,
            value: true,
        ),
    ],
);

$response = $sdk->crmConfiguration->crmConfigurationPreviewCrmFieldValues(
    company: 'a4825c6c-a733-4d7a-881c-e775dd7ee51a',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationPreviewCrmFieldValues" method="post" path="/companies/{company}/crm/configuration/values/preview" example="retired_active_profile_header" -->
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

$body = new Components\CrmConfigurationpreviewFieldValuesRequest(
    scope: Components\CrmConfigurationpreviewFieldValuesRequestScope::Opportunity,
    definitionVersion: 145946,
    valueVersion: 239740,
    values: [
        new Components\CrmConfigurationpreviewFieldValuesRequestValue(
            fieldId: '<id>',
            fieldVersion: 777756,
            value: true,
        ),
    ],
);

$response = $sdk->crmConfiguration->crmConfigurationPreviewCrmFieldValues(
    company: '85d2c897-a3ad-425d-b285-045a9e521509',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationPreviewCrmFieldValues" method="post" path="/companies/{company}/crm/configuration/values/preview" example="success" -->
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

$body = new Components\CrmConfigurationpreviewFieldValuesRequest(
    scope: Components\CrmConfigurationpreviewFieldValuesRequestScope::Opportunity,
    definitionVersion: 145946,
    valueVersion: 239740,
    values: [
        new Components\CrmConfigurationpreviewFieldValuesRequestValue(
            fieldId: '<id>',
            fieldVersion: 777756,
            value: true,
        ),
    ],
);

$response = $sdk->crmConfiguration->crmConfigurationPreviewCrmFieldValues(
    company: '1cf5fe35-31df-493a-b983-a503b8abd467',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationPreviewCrmFieldValues" method="post" path="/companies/{company}/crm/configuration/values/preview" example="unsupported_api_version" -->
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

$body = new Components\CrmConfigurationpreviewFieldValuesRequest(
    scope: Components\CrmConfigurationpreviewFieldValuesRequestScope::Opportunity,
    definitionVersion: 145946,
    valueVersion: 239740,
    values: [
        new Components\CrmConfigurationpreviewFieldValuesRequestValue(
            fieldId: '<id>',
            fieldVersion: 777756,
            value: true,
        ),
    ],
);

$response = $sdk->crmConfiguration->crmConfigurationPreviewCrmFieldValues(
    company: 'fba4a99d-4946-46ee-93bf-00a5bb17e7ee',
    body: $body,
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\CrmConfigurationpreviewFieldValuesRequest](../../Models/Components/CrmConfigurationpreviewFieldValuesRequest.md)                                                                                                                                                                                                                                                 | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmConfigurationPreviewCrmFieldValuesResponse](../../Models/Operations/CrmConfigurationPreviewCrmFieldValuesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationSaveFieldDefinition

Create a custom field, or change one if you send its `id` and `expected_version`.
- Only owners and administrators can do it.
- `201` means it was created and `200` that it was updated.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/save" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmConfigurationsaveFieldDefinitionRequest();

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldDefinition(
    company: 'f7e6ed01-9c2f-4e3a-bb1f-89a030fa448b',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/save" example="retired_active_profile_header" -->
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

$body = new Components\CrmConfigurationsaveFieldDefinitionRequest();

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldDefinition(
    company: '04b1b3bc-fe11-4dc5-9a72-c1fe7d1d0a8a',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/save" example="success" -->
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

$body = new Components\CrmConfigurationsaveFieldDefinitionRequest();

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldDefinition(
    company: 'd16e762f-85fb-4912-8442-91b07a8829f1',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldDefinition" method="post" path="/companies/{company}/crm/configuration/field-definitions/save" example="unsupported_api_version" -->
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

$body = new Components\CrmConfigurationsaveFieldDefinitionRequest();

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldDefinition(
    company: 'f7a7c853-207c-4893-8ac2-1732c07728df',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmConfigurationsaveFieldDefinitionRequest](../../Models/Components/CrmConfigurationsaveFieldDefinitionRequest.md)                                                                                                                                                                                                                                                                                                                                                                                              | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmConfigurationSaveFieldDefinitionResponse](../../Models/Operations/CrmConfigurationSaveFieldDefinitionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmConfigurationSaveFieldOption

Create an option of a list field, or change one if you send its `id` and `expected_version`.
- Only owners and administrators can do it.
- `aliases` are other names for the same option, useful when you import data.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldOption" method="post" path="/companies/{company}/crm/configuration/field-options/save" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmConfigurationsaveFieldOptionRequest(
    fieldDefinitionId: '<id>',
    label: '<value>',
    aliases: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
    position: 801565,
    status: Components\CrmConfigurationsaveFieldOptionRequestStatus::Active,
);

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldOption(
    company: 'e734da3d-b3c5-4bb6-b7d8-8d7d5da6009a',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldOption" method="post" path="/companies/{company}/crm/configuration/field-options/save" example="retired_active_profile_header" -->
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

$body = new Components\CrmConfigurationsaveFieldOptionRequest(
    fieldDefinitionId: '<id>',
    label: '<value>',
    aliases: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
    position: 801565,
    status: Components\CrmConfigurationsaveFieldOptionRequestStatus::Active,
);

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldOption(
    company: 'fac584ca-512f-4bcd-b54f-a72e3a18f814',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldOption" method="post" path="/companies/{company}/crm/configuration/field-options/save" example="success" -->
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

$body = new Components\CrmConfigurationsaveFieldOptionRequest(
    fieldDefinitionId: '<id>',
    label: '<value>',
    aliases: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
    position: 801565,
    status: Components\CrmConfigurationsaveFieldOptionRequestStatus::Active,
);

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldOption(
    company: 'adcd1fbb-af52-4594-bb38-8acadd21c782',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmConfigurationSaveFieldOption" method="post" path="/companies/{company}/crm/configuration/field-options/save" example="unsupported_api_version" -->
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

$body = new Components\CrmConfigurationsaveFieldOptionRequest(
    fieldDefinitionId: '<id>',
    label: '<value>',
    aliases: [
        '<value 1>',
        '<value 2>',
        '<value 3>',
    ],
    position: 801565,
    status: Components\CrmConfigurationsaveFieldOptionRequestStatus::Active,
);

$response = $sdk->crmConfiguration->crmConfigurationSaveFieldOption(
    company: '45e73621-0b1b-4ab1-a941-4ba8cfdd8a6a',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |
| --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CrmConfigurationsaveFieldOptionRequest](../../Models/Components/CrmConfigurationsaveFieldOptionRequest.md)                                                                                                                                                                                                                                                                                                                                                                                                      | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmConfigurationSaveFieldOptionResponse](../../Models/Operations/CrmConfigurationSaveFieldOptionResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
# CrmSalesTeams

## Overview

### Available Operations

* [crmArchiveSalesTeam](#crmarchivesalesteam) - Archive a sales team
* [crmCreateSalesTeam](#crmcreatesalesteam) - Create a sales team
* [crmListSalesTeams](#crmlistsalesteams) - List sales teams
* [crmGetSalesTeam](#crmgetsalesteam) - Retrieve a sales team
* [crmUpdateSalesTeam](#crmupdatesalesteam) - Update a sales team
* [crmSetSalesTeamMember](#crmsetsalesteammember) - Set a member of a sales team

## crmArchiveSalesTeam

Archive a sales team. Its records are kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Send `confirmed: true`.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmArchiveSalesTeam" method="post" path="/companies/{company}/crm/sales-teams/{team}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmArchiveSalesTeamRequest(
    company: 'a6442019-77ef-4ecb-8daf-be43334c42c6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'a040a1c9-f6d2-4d46-9327-71c02e9fb2e8',
    body: new Components\ArchiveSalesTeamV1Request(
        expectedVersion: 348003,
    ),
);

$response = $sdk->crmSalesTeams->crmArchiveSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmArchiveSalesTeam" method="post" path="/companies/{company}/crm/sales-teams/{team}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\CrmArchiveSalesTeamRequest(
    company: 'ee93f156-2e13-4e2e-a7e2-8be273550128',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: '990e2095-e782-461a-8c25-388d55163461',
    body: new Components\ArchiveSalesTeamV1Request(
        expectedVersion: 348003,
    ),
);

$response = $sdk->crmSalesTeams->crmArchiveSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmArchiveSalesTeam" method="post" path="/companies/{company}/crm/sales-teams/{team}/archive" example="success" -->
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

$request = new Operations\CrmArchiveSalesTeamRequest(
    company: 'e0868081-1ed8-4a21-b4f5-3a8170b96884',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'b23c204f-eba9-4b2e-b04d-0cfc9b0713c0',
    body: new Components\ArchiveSalesTeamV1Request(
        expectedVersion: 348003,
    ),
);

$response = $sdk->crmSalesTeams->crmArchiveSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmArchiveSalesTeam" method="post" path="/companies/{company}/crm/sales-teams/{team}/archive" example="unsupported_api_version" -->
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

$request = new Operations\CrmArchiveSalesTeamRequest(
    company: '351b4ec1-5079-4af7-8f24-3ad3e4480397',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'fd25dee4-b332-41e0-9501-14ec6c05bc46',
    body: new Components\ArchiveSalesTeamV1Request(
        expectedVersion: 348003,
    ),
);

$response = $sdk->crmSalesTeams->crmArchiveSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmArchiveSalesTeamRequest](../../Models/Operations/CrmArchiveSalesTeamRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmArchiveSalesTeamResponse](../../Models/Operations/CrmArchiveSalesTeamResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmCreateSalesTeam

Create a sales team. Add its members afterwards.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmCreateSalesTeam" method="post" path="/companies/{company}/crm/sales-teams" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateSalesTeamV1Request(
    name: '<value>',
);

$response = $sdk->crmSalesTeams->crmCreateSalesTeam(
    company: 'c28de81c-585c-4273-8c37-6cb2ac17175f',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmCreateSalesTeam" method="post" path="/companies/{company}/crm/sales-teams" example="retired_active_profile_header" -->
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

$body = new Components\CreateSalesTeamV1Request(
    name: '<value>',
);

$response = $sdk->crmSalesTeams->crmCreateSalesTeam(
    company: '7b3a8873-c54e-4619-8c5c-8ae52befe5e2',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmCreateSalesTeam" method="post" path="/companies/{company}/crm/sales-teams" example="success" -->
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

$body = new Components\CreateSalesTeamV1Request(
    name: '<value>',
);

$response = $sdk->crmSalesTeams->crmCreateSalesTeam(
    company: 'cfc58725-082a-4707-be94-781201e6cc93',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmCreateSalesTeam" method="post" path="/companies/{company}/crm/sales-teams" example="unsupported_api_version" -->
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

$body = new Components\CreateSalesTeamV1Request(
    name: '<value>',
);

$response = $sdk->crmSalesTeams->crmCreateSalesTeam(
    company: '5d0ba83c-d9d7-4cd9-aa42-747d8f2c5851',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateSalesTeamV1Request](../../Models/Components/CreateSalesTeamV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                  | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. The company and the user come from the credential.                                                                                                                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmCreateSalesTeamResponse](../../Models/Operations/CrmCreateSalesTeamResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmListSalesTeams

Return the sales teams of the company, with filters and cursor pagination.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmListSalesTeams" method="get" path="/companies/{company}/crm/sales-teams" example="success" -->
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

$request = new Operations\CrmListSalesTeamsRequest(
    company: 'b4f8e62d-e878-4204-985a-d120ac780a9f',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmSalesTeams->crmListSalesTeams(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\CrmListSalesTeamsRequest](../../Models/Operations/CrmListSalesTeamsRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\CrmListSalesTeamsResponse](../../Models/Operations/CrmListSalesTeamsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetSalesTeam

Return a sales team with its members.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetSalesTeam" method="get" path="/companies/{company}/crm/sales-teams/{team}" example="success" -->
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



$response = $sdk->crmSalesTeams->crmGetSalesTeam(
    company: 'c1daa1d8-0348-432f-9438-5c3b2020e725',
    team: 'bb643496-720f-4176-a951-b4894f4537d5',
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
| `team`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the sales team.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetSalesTeamResponse](../../Models/Operations/CrmGetSalesTeamResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateSalesTeam

Change the name of a sales team.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateSalesTeam" method="patch" path="/companies/{company}/crm/sales-teams/{team}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateSalesTeamRequest(
    company: '8253ecc6-be0d-4c8d-9302-a5cc4973b6ee',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'd9fcea9c-012b-47ce-99a5-118d8786c518',
    body: new Components\UpdateSalesTeamV1Request(
        expectedVersion: 671467,
    ),
);

$response = $sdk->crmSalesTeams->crmUpdateSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateSalesTeam" method="patch" path="/companies/{company}/crm/sales-teams/{team}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateSalesTeamRequest(
    company: 'fc0aa253-7099-4cb8-9795-946f78a28ef2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: '1b81b916-ceb4-4adf-bc8a-8e47fd1f97b3',
    body: new Components\UpdateSalesTeamV1Request(
        expectedVersion: 671467,
    ),
);

$response = $sdk->crmSalesTeams->crmUpdateSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateSalesTeam" method="patch" path="/companies/{company}/crm/sales-teams/{team}" example="success" -->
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

$request = new Operations\CrmUpdateSalesTeamRequest(
    company: 'e8ff8b8a-ff31-4301-854e-e383548b2576',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: '6918c29a-bcb9-49c6-a1de-51a46ecf4780',
    body: new Components\UpdateSalesTeamV1Request(
        expectedVersion: 671467,
    ),
);

$response = $sdk->crmSalesTeams->crmUpdateSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateSalesTeam" method="patch" path="/companies/{company}/crm/sales-teams/{team}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateSalesTeamRequest(
    company: 'a15ba8e3-4bd1-4334-8515-522a3f63e29c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: '5cf46ace-de66-4bad-b398-f1d7bd2c2b11',
    body: new Components\UpdateSalesTeamV1Request(
        expectedVersion: 671467,
    ),
);

$response = $sdk->crmSalesTeams->crmUpdateSalesTeam(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                    | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `$request`                                                                                   | [Operations\CrmUpdateSalesTeamRequest](../../Models/Operations/CrmUpdateSalesTeamRequest.md) | :heavy_check_mark:                                                                           | The request object to use for the request.                                                   |

### Response

**[?Operations\CrmUpdateSalesTeamResponse](../../Models/Operations/CrmUpdateSalesTeamResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmSetSalesTeamMember

Add a person to a sales team, change their role in it or remove them.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSetSalesTeamMember" method="patch" path="/companies/{company}/crm/sales-teams/{team}/members/{user}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSetSalesTeamMemberRequest(
    company: '6d0ba527-2762-4e44-9252-231d34cb2f7d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'c0d80e14-3abf-40f3-bb1d-40953d02aea4',
    user: 'b60ff290-c57e-4842-9f35-af9b9743cba0',
    body: new Components\SetSalesTeamMemberV1Request(
        role: Components\SetSalesTeamMemberV1RequestRole::Manager,
        present: false,
        expectedVersion: 413912,
    ),
);

$response = $sdk->crmSalesTeams->crmSetSalesTeamMember(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSetSalesTeamMember" method="patch" path="/companies/{company}/crm/sales-teams/{team}/members/{user}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSetSalesTeamMemberRequest(
    company: 'e7ded54a-57a7-494c-a60e-bfffa7cf65be',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'af6e4049-f891-4c87-ac37-02e5f1562fc6',
    user: '9ea23393-d4c9-41be-80b5-64dcf17d46cc',
    body: new Components\SetSalesTeamMemberV1Request(
        role: Components\SetSalesTeamMemberV1RequestRole::Manager,
        present: false,
        expectedVersion: 413912,
    ),
);

$response = $sdk->crmSalesTeams->crmSetSalesTeamMember(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSetSalesTeamMember" method="patch" path="/companies/{company}/crm/sales-teams/{team}/members/{user}" example="success" -->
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

$request = new Operations\CrmSetSalesTeamMemberRequest(
    company: '6f4eca6a-063e-4e2c-bf94-58758895835e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: 'a97e95cc-0f94-4399-87a5-752188ef4f18',
    user: '758f1781-dc2d-49ad-8d43-e6e438842d58',
    body: new Components\SetSalesTeamMemberV1Request(
        role: Components\SetSalesTeamMemberV1RequestRole::Manager,
        present: false,
        expectedVersion: 413912,
    ),
);

$response = $sdk->crmSalesTeams->crmSetSalesTeamMember(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSetSalesTeamMember" method="patch" path="/companies/{company}/crm/sales-teams/{team}/members/{user}" example="unsupported_api_version" -->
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

$request = new Operations\CrmSetSalesTeamMemberRequest(
    company: '6f6720b5-ae1b-485f-a2bc-e69cf7ab27b2',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    team: '0e88f2ac-5d3b-413e-aab0-636233ae4924',
    user: 'fca256e9-27c3-4fa5-a049-b6ae2fe2c5a8',
    body: new Components\SetSalesTeamMemberV1Request(
        role: Components\SetSalesTeamMemberV1RequestRole::Manager,
        present: false,
        expectedVersion: 413912,
    ),
);

$response = $sdk->crmSalesTeams->crmSetSalesTeamMember(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmSetSalesTeamMemberRequest](../../Models/Operations/CrmSetSalesTeamMemberRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmSetSalesTeamMemberResponse](../../Models/Operations/CrmSetSalesTeamMemberResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
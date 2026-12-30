# CrmSavedViews

## Overview

### Available Operations

* [crmSavedViewsDelete](#crmsavedviewsdelete) - Delete a saved view
* [crmSavedViewsGet](#crmsavedviewsget) - Retrieve a saved view
* [crmSavedViewsUpdate](#crmsavedviewsupdate) - Update a saved view
* [crmSavedViewsEvaluate](#crmsavedviewsevaluate) - List the records of a saved view
* [crmSavedViewsExport](#crmsavedviewsexport) - Export a saved view
* [crmSavedViewsGetExport](#crmsavedviewsgetexport) - Retrieve the export of a saved view
* [crmSavedViewsGetCreateReceipt](#crmsavedviewsgetcreatereceipt) - Check the result of creating a view
* [crmSavedViewsGetUpdateReceipt](#crmsavedviewsgetupdatereceipt) - Check the result of updating a view
* [crmSavedViewsGetDeleteReceipt](#crmsavedviewsgetdeletereceipt) - Check the result of deleting a view
* [crmSavedViewsList](#crmsavedviewslist) - List saved views
* [crmSavedViewsSave](#crmsavedviewssave) - Create a saved view
* [crmSavedViewsRecoverExport](#crmsavedviewsrecoverexport) - Check the result of requesting an export

## crmSavedViewsDelete

Delete a saved view. The records it showed are not affected.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Send `confirmed: true`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSavedViewsDelete" method="delete" path="/companies/{company}/crm/crmsavedview/{view}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSavedViewsDeleteRequest(
    company: '630e5404-70d5-477d-a214-e099650ca4b8',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '43c46269-8ccd-4d18-8ffc-b246ae92bf99',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewDelete(
        expectedVersion: 940395,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSavedViewsDelete" method="delete" path="/companies/{company}/crm/crmsavedview/{view}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSavedViewsDeleteRequest(
    company: '546c981b-1523-44a8-ac18-da7347252931',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '108d21a2-0f4d-4ffc-bd24-a14237903e93',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewDelete(
        expectedVersion: 940395,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSavedViewsDelete" method="delete" path="/companies/{company}/crm/crmsavedview/{view}" example="success" -->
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

$request = new Operations\CrmSavedViewsDeleteRequest(
    company: '93cdaf54-8dfd-4f81-bb27-96ef1def0490',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '763f8c9c-e2aa-4b28-a882-c0153850d88e',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewDelete(
        expectedVersion: 940395,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSavedViewsDelete" method="delete" path="/companies/{company}/crm/crmsavedview/{view}" example="unsupported_api_version" -->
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

$request = new Operations\CrmSavedViewsDeleteRequest(
    company: '3663f690-3fc9-46f1-9517-8348cf3d2d25',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: 'c08213c6-2f2f-4c94-a42f-e1af52ccf69a',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewDelete(
        expectedVersion: 940395,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsDelete(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmSavedViewsDeleteRequest](../../Models/Operations/CrmSavedViewsDeleteRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmSavedViewsDeleteResponse](../../Models/Operations/CrmSavedViewsDeleteResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsGet

Return a saved view with its filters, columns and order.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsGet" method="get" path="/companies/{company}/crm/crmsavedview/{view}" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsGet(
    company: 'f2273874-287d-4257-ab9a-75d44275847a',
    view: '76886d07-cd40-4b12-a277-eb1e165e51e4',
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
| `view`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the saved view.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsGetResponse](../../Models/Operations/CrmSavedViewsGetResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsUpdate

Change a saved view. Send only the fields that change inside `changes`.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSavedViewsUpdate" method="patch" path="/companies/{company}/crm/crmsavedview/{view}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSavedViewsUpdateRequest(
    company: '9a03a2a7-c1ba-4080-b8b4-dbcde6ba9be0',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '4c6d8feb-323c-4ac7-aa29-6e860404f357',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewUpdate(
        expectedVersion: 247312,
        changes: new Components\CrmSavedViewUpdateChanges(),
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSavedViewsUpdate" method="patch" path="/companies/{company}/crm/crmsavedview/{view}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSavedViewsUpdateRequest(
    company: 'c3b5c057-bd2f-4364-8950-1eec92ae3657',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: 'c9b012bd-801f-4142-ad9c-f904a54ae5eb',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewUpdate(
        expectedVersion: 247312,
        changes: new Components\CrmSavedViewUpdateChanges(),
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSavedViewsUpdate" method="patch" path="/companies/{company}/crm/crmsavedview/{view}" example="success" -->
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

$request = new Operations\CrmSavedViewsUpdateRequest(
    company: '39ebc475-98d3-4c03-88bc-4180d34bb82d',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '1ebb2357-4b07-48f6-8191-09bf7e629968',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewUpdate(
        expectedVersion: 247312,
        changes: new Components\CrmSavedViewUpdateChanges(),
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSavedViewsUpdate" method="patch" path="/companies/{company}/crm/crmsavedview/{view}" example="unsupported_api_version" -->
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

$request = new Operations\CrmSavedViewsUpdateRequest(
    company: '8a41b35a-2669-4f2c-863f-ce77f2ae041e',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: 'e51986c0-c264-44f8-b604-f02e520fedae',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewUpdate(
        expectedVersion: 247312,
        changes: new Components\CrmSavedViewUpdateChanges(),
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmSavedViewsUpdateRequest](../../Models/Operations/CrmSavedViewsUpdateRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmSavedViewsUpdateResponse](../../Models/Operations/CrmSavedViewsUpdateResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsEvaluate

Return the records that match a saved view, page by page.
- You only get the records you can see, even if the view is shared.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsEvaluate" method="get" path="/companies/{company}/crm/crmsavedview/{view}/records" example="success" -->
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

$request = new Operations\CrmSavedViewsEvaluateRequest(
    company: '0c9ec4b1-3cda-463a-a046-7beedc2bdb7b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: 'f5076f29-d050-476b-b70b-b68efe137fdb',
);

$response = $sdk->crmSavedViews->crmSavedViewsEvaluate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmSavedViewsEvaluateRequest](../../Models/Operations/CrmSavedViewsEvaluateRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmSavedViewsEvaluateResponse](../../Models/Operations/CrmSavedViewsEvaluateResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsExport

Request a CSV file with the records of a saved view.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `202` means the file is being prepared. Read the export until it is ready.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSavedViewsExport" method="post" path="/companies/{company}/crm/crmsavedview/{view}/exports" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmSavedViewsExportRequest(
    company: 'af9f2a69-e983-4f32-a4ce-2624d11f3b2d',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '7d635e3e-ca08-4440-8d33-b155f8f7e47e',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewExportRequest(
        expectedVersion: 7998,
        format: Components\CrmSavedViewExportRequestFormat::Csv,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsExport(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSavedViewsExport" method="post" path="/companies/{company}/crm/crmsavedview/{view}/exports" example="retired_active_profile_header" -->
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

$request = new Operations\CrmSavedViewsExportRequest(
    company: '90531300-1fba-4047-8305-f89d54e6e201',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '1bf0ab48-aa00-49d2-9904-e442a93a7497',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewExportRequest(
        expectedVersion: 7998,
        format: Components\CrmSavedViewExportRequestFormat::Csv,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsExport(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSavedViewsExport" method="post" path="/companies/{company}/crm/crmsavedview/{view}/exports" example="success" -->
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

$request = new Operations\CrmSavedViewsExportRequest(
    company: '87aac1d3-e2bc-4513-954c-ae002f772a5f',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '8608bd8a-b7f2-4c84-ae61-6d1be497c037',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewExportRequest(
        expectedVersion: 7998,
        format: Components\CrmSavedViewExportRequestFormat::Csv,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsExport(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSavedViewsExport" method="post" path="/companies/{company}/crm/crmsavedview/{view}/exports" example="unsupported_api_version" -->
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

$request = new Operations\CrmSavedViewsExportRequest(
    company: '97bdbe15-6340-4d6e-ae33-ae0763c0380f',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    view: '50e1307b-29fd-48c3-86a3-bea4b0a90c19',
    idempotencyKey: '<value>',
    body: new Components\CrmSavedViewExportRequest(
        expectedVersion: 7998,
        format: Components\CrmSavedViewExportRequestFormat::Csv,
    ),
);

$response = $sdk->crmSavedViews->crmSavedViewsExport(
    request: $request
);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                      | Type                                                                                           | Required                                                                                       | Description                                                                                    |
| ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------- |
| `$request`                                                                                     | [Operations\CrmSavedViewsExportRequest](../../Models/Operations/CrmSavedViewsExportRequest.md) | :heavy_check_mark:                                                                             | The request object to use for the request.                                                     |

### Response

**[?Operations\CrmSavedViewsExportResponse](../../Models/Operations/CrmSavedViewsExportResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsGetExport

Return the state of an export.
- The answer does not contain the file. When it is ready, download it from the saved view in the Factuarea app.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsGetExport" method="get" path="/companies/{company}/crm/crmsavedview/{view}/exports/{effect}" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsGetExport(
    company: 'a4a4c5d5-8779-4fd2-a278-05a61a29d037',
    view: '0365d3db-3fba-4a66-a150-cc8703c82c56',
    effect: '7e1beaf9-257f-4014-aa25-c8f09d3008b9',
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
| `view`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the saved view.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `effect`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the export.                                                                                                                                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsGetExportResponse](../../Models/Operations/CrmSavedViewsGetExportResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsGetCreateReceipt

Find out what happened with a request to create a view whose answer you did not receive.
- `key` is the `Idempotency-Key` you sent.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsGetCreateReceipt" method="get" path="/companies/{company}/crm/crmsavedview/receipts/create" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsGetCreateReceipt(
    company: 'e2a8602d-e554-42d4-add9-2facf5264422',
    key: '<key>',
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
| `key`                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | `Idempotency-Key` of the original write.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsGetCreateReceiptResponse](../../Models/Operations/CrmSavedViewsGetCreateReceiptResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsGetUpdateReceipt

Find out what happened with a request to update a view whose answer you did not receive.
- `key` is the `Idempotency-Key` you sent.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsGetUpdateReceipt" method="get" path="/companies/{company}/crm/crmsavedview/receipts/update" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsGetUpdateReceipt(
    company: '3e22e019-e64b-4861-852a-893be6200e89',
    key: '<key>',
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
| `key`                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | `Idempotency-Key` of the original write.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsGetUpdateReceiptResponse](../../Models/Operations/CrmSavedViewsGetUpdateReceiptResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsGetDeleteReceipt

Find out what happened with a request to delete a view whose answer you did not receive.
- `key` is the `Idempotency-Key` you sent.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsGetDeleteReceipt" method="get" path="/companies/{company}/crm/crmsavedview/receipts/delete" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsGetDeleteReceipt(
    company: 'c3d20276-a17c-437c-8fbd-f79a921186b8',
    key: '<key>',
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
| `key`                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | `Idempotency-Key` of the original write.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsGetDeleteReceiptResponse](../../Models/Operations/CrmSavedViewsGetDeleteReceiptResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsList

Return the saved views of a listing that you can use: yours, those of your teams and those of the company.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsList" method="get" path="/companies/{company}/crm/crmsavedview" example="success" -->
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

$request = new Operations\CrmSavedViewsListRequest(
    company: 'a57140bd-a7f3-46b5-b0c3-908d0ec49a09',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    resource: Operations\Resource::Activity,
);

$response = $sdk->crmSavedViews->crmSavedViewsList(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                  | Type                                                                                       | Required                                                                                   | Description                                                                                |
| ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------ |
| `$request`                                                                                 | [Operations\CrmSavedViewsListRequest](../../Models/Operations/CrmSavedViewsListRequest.md) | :heavy_check_mark:                                                                         | The request object to use for the request.                                                 |

### Response

**[?Operations\CrmSavedViewsListResponse](../../Models/Operations/CrmSavedViewsListResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsSave

Save a set of filters, columns and order for opportunities, contacts or activities.
- `visibility` is `personal`, `team` or `company`. Sharing a view does not give access to its records.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmSavedViewsSave" method="post" path="/companies/{company}/crm/crmsavedview" example="factuarea_version_invalid_format" -->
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

$body = new Components\CrmSavedViewCreate(
    name: '<value>',
    resource: Components\CrmSavedViewCreateResource::Contact,
    visibility: Components\CrmSavedViewCreateVisibility::Personal,
    teamId: 'f3581d50-d64e-4801-99ee-684be0d2b9fa',
    filterAst: new Components\CrmSavedViewCreateFilterAst(
        version: Components\CrmSavedViewCreateVersion::One,
        join: Components\CrmSavedViewCreateJoin::And,
        clauses: [
            new Components\CrmSavedViewCreateClause(
                fieldId: '<id>',
                operator: Components\CrmSavedViewCreateOperator::Gte,
            ),
        ],
    ),
    columns: [],
    sort: [
        new Components\CrmSavedViewCreateSort(
            fieldId: '<id>',
            direction: Components\CrmSavedViewCreateDirection::Asc,
        ),
    ],
);

$response = $sdk->crmSavedViews->crmSavedViewsSave(
    company: '59efb569-5462-4f06-90ab-1cb9b02e50ff',
    idempotencyKey: '<value>',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmSavedViewsSave" method="post" path="/companies/{company}/crm/crmsavedview" example="retired_active_profile_header" -->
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

$body = new Components\CrmSavedViewCreate(
    name: '<value>',
    resource: Components\CrmSavedViewCreateResource::Contact,
    visibility: Components\CrmSavedViewCreateVisibility::Personal,
    teamId: 'f3581d50-d64e-4801-99ee-684be0d2b9fa',
    filterAst: new Components\CrmSavedViewCreateFilterAst(
        version: Components\CrmSavedViewCreateVersion::One,
        join: Components\CrmSavedViewCreateJoin::And,
        clauses: [
            new Components\CrmSavedViewCreateClause(
                fieldId: '<id>',
                operator: Components\CrmSavedViewCreateOperator::Gte,
            ),
        ],
    ),
    columns: [],
    sort: [
        new Components\CrmSavedViewCreateSort(
            fieldId: '<id>',
            direction: Components\CrmSavedViewCreateDirection::Asc,
        ),
    ],
);

$response = $sdk->crmSavedViews->crmSavedViewsSave(
    company: 'bcc5d330-ec56-47a1-a088-f9afca951869',
    idempotencyKey: '<value>',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmSavedViewsSave" method="post" path="/companies/{company}/crm/crmsavedview" example="success" -->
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

$body = new Components\CrmSavedViewCreate(
    name: '<value>',
    resource: Components\CrmSavedViewCreateResource::Contact,
    visibility: Components\CrmSavedViewCreateVisibility::Personal,
    teamId: 'f3581d50-d64e-4801-99ee-684be0d2b9fa',
    filterAst: new Components\CrmSavedViewCreateFilterAst(
        version: Components\CrmSavedViewCreateVersion::One,
        join: Components\CrmSavedViewCreateJoin::And,
        clauses: [
            new Components\CrmSavedViewCreateClause(
                fieldId: '<id>',
                operator: Components\CrmSavedViewCreateOperator::Gte,
            ),
        ],
    ),
    columns: [],
    sort: [
        new Components\CrmSavedViewCreateSort(
            fieldId: '<id>',
            direction: Components\CrmSavedViewCreateDirection::Asc,
        ),
    ],
);

$response = $sdk->crmSavedViews->crmSavedViewsSave(
    company: '45935efa-fb18-45be-9729-e50d31d6af0f',
    idempotencyKey: '<value>',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmSavedViewsSave" method="post" path="/companies/{company}/crm/crmsavedview" example="unsupported_api_version" -->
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

$body = new Components\CrmSavedViewCreate(
    name: '<value>',
    resource: Components\CrmSavedViewCreateResource::Contact,
    visibility: Components\CrmSavedViewCreateVisibility::Personal,
    teamId: 'f3581d50-d64e-4801-99ee-684be0d2b9fa',
    filterAst: new Components\CrmSavedViewCreateFilterAst(
        version: Components\CrmSavedViewCreateVersion::One,
        join: Components\CrmSavedViewCreateJoin::And,
        clauses: [
            new Components\CrmSavedViewCreateClause(
                fieldId: '<id>',
                operator: Components\CrmSavedViewCreateOperator::Gte,
            ),
        ],
    ),
    columns: [],
    sort: [
        new Components\CrmSavedViewCreateSort(
            fieldId: '<id>',
            direction: Components\CrmSavedViewCreateDirection::Asc,
        ),
    ],
);

$response = $sdk->crmSavedViews->crmSavedViewsSave(
    company: '09918157-904f-412b-8e50-8adcca1f2413',
    idempotencyKey: '<value>',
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
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                             | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Unique key of this write, up to 255 printable ASCII characters. Sending the same key and body again returns the first result without repeating the change.                                                                                                                                                                                                                   |                                                                                                                                                                                                                                                                                                                                                                              |
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\CrmSavedViewCreate](../../Models/Components/CrmSavedViewCreate.md)                                                                                                                                                                                                                                                                                               | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | N/A                                                                                                                                                                                                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsSaveResponse](../../Models/Operations/CrmSavedViewsSaveResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |

## crmSavedViewsRecoverExport

Find out what happened with an export request whose answer you did not receive.
- `key` is the `Idempotency-Key` you sent.
- It only reads: it never starts another export.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmSavedViewsRecoverExport" method="get" path="/companies/{company}/crm/crmsavedview/{view}/exports/receipt" example="success" -->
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



$response = $sdk->crmSavedViews->crmSavedViewsRecoverExport(
    company: 'a133fc2b-01a1-48a7-89bd-0b3cc7f4aeec',
    view: '41ea2fc9-1e99-475d-a187-182cf8da0b3d',
    key: '<key>',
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
| `view`                                                                                                                                                                                                                                                                                                                                                                       | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the saved view.                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                              |
| `key`                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | `Idempotency-Key` of the original write.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmSavedViewsRecoverExportResponse](../../Models/Operations/CrmSavedViewsRecoverExportResponse.md)**

### Errors

| Error Type              | Status Code             | Content Type            |
| ----------------------- | ----------------------- | ----------------------- |
| Errors\Error            | 401, 403, 404, 409, 422 | application/json        |
| Errors\Error            | 400, 429                | application/json        |
| Errors\Error            | 500                     | application/json        |
| Errors\APIException     | 4XX, 5XX                | \*/\*                   |
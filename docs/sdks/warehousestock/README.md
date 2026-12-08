# WarehouseStock

## Overview

### Available Operations

* [publicApiV1WarehouseStockImportTemplate](#publicapiv1warehousestockimporttemplate) - Download the warehouse stock import template
* [publicApiV1WarehouseStockImport](#publicapiv1warehousestockimport) - Import initial stock per warehouse
* [publicApiV1WarehouseStockPreviewImport](#publicapiv1warehousestockpreviewimport) - Preview an import of initial stock per warehouse

## publicApiV1WarehouseStockImportTemplate

Download the template accepted by `POST /companies/{company}/warehouse-stock/import`, generated from the importer column descriptors. `?format=csv` (default) is a UTF-8 CSV with only the headers; `?format=xlsx` a workbook with the Data, Instructions, Examples and Allowed values sheets. It contains no company data. Requires `warehouses:read`.

### Example Usage

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import_template" method="get" path="/companies/{company}/warehouse-stock/import/template" example="template" -->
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



$response = $sdk->warehouseStock->publicApiV1WarehouseStockImportTemplate(
    company: 'cd182086-4bf2-476b-b001-1a266b90fa25',
    format: Operations\PublicApiV1WarehouseStockImportTemplateFormat::Csv,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->res !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `format`                                                                                                                                                                                                                                                                                                                                                                     | [?Operations\PublicApiV1WarehouseStockImportTemplateFormat](../../Models/Operations/PublicApiV1WarehouseStockImportTemplateFormat.md)                                                                                                                                                                                                                                        | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Template format of the warehouse stock import. `csv` (default) returns only the headers; `xlsx` returns a workbook with the Data, Instructions, Examples and Allowed values sheets.                                                                                                                                                                                          |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\PublicApiV1WarehouseStockImportTemplateResponse](../../Models/Operations/PublicApiV1WarehouseStockImportTemplateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## publicApiV1WarehouseStockImport

Import initial stock per warehouse from a file of up to 10 MB with a column `mapping`; invalid rows go to the error report, the batch goes on. One opening movement per balance; repeating the file neither duplicates nor adds.
- 201 when run in the request (up to 200 rows), 202 when queued; both return the `erp_import` and `Location`.
- Irreversible: requires `Idempotency-Key` (422 `idempotency_key_required`) and `warehouses:write` (403 `insufficient_scope`).
- One import per company and entity at a time (409 `import_in_progress`); no row allowance left: 429 `import_row_quota_exceeded`.

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="api_key_expired" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'a034d545-a232-4931-a26f-684219a0812c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="api_key_revoked" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '51347cd3-cd33-4f74-8b72-9442e316b553',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: company_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="company_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'f78fb699-9ec9-4950-b23e-6e11be143660',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: company_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="company_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'b443b5c7-c16e-453f-9c16-e0aab7d99e38',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="invalid_api_key" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '78fb6999-ec99-4502-83e6-e11be143660c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="ip_not_allowed" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '2ea494bd-5ce2-49b0-a3eb-0bc92fb9f008',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="missing_api_key" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '443b5c7c-16e5-43fc-b16e-0aab7d99e385',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '351347cd-3cd3-43f7-84b7-29442e316b55',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: portfolio_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="portfolio_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'b2ea494b-d5ce-429b-a03e-b0bc92fb9f00',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: portfolio_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="portfolio_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '0a034d54-5a23-4293-b126-f684219a0812',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'f3fd990c-a5ff-4eae-a0ad-b68ba0ca3226',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: too_many_auth_failures

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="too_many_auth_failures" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: '0e3de6ee-d6ca-47dd-865f-0660b0909812',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: upload_in_flight_budget_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.import" method="post" path="/companies/{company}/warehouse-stock/import" example="upload_in_flight_budget_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockImport(
    company: 'd697d9e8-2f4b-40ca-85ec-212fc3632c6f',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredAndOneApplicationJsonObject !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportWarehouseStockV1Request](../../Models/Components/ImportWarehouseStockV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1WarehouseStockImportResponse](../../Models/Operations/PublicApiV1WarehouseStockImportResponse.md)**

### Errors

| Error Type                        | Status Code                       | Content Type                      |
| --------------------------------- | --------------------------------- | --------------------------------- |
| Errors\Error                      | 400, 401, 403, 404, 409, 422, 429 | application/json                  |
| Errors\Error                      | 500                               | application/json                  |
| Errors\APIException               | 4XX, 5XX                          | \*/\*                             |

## publicApiV1WarehouseStockPreviewImport

Validate a file of initial stock per warehouse (warehouse code, product SKU or external id, optional variant SKU and quantity) with a column `mapping` and report, without writing anything, exactly what the execution would do: rows to create, skipped rows and failed rows with `param`, `code` and Spanish `message`.
- Same rules as the application importer. A product that does not track stock fails with `STOCK_NOT_TRACKED`; a balance that already has its opening is skipped.
- CSV, TXT, XLSX, XLS or ODS up to 10 MB. Requires `warehouses:write` (403 `insufficient_scope`).

### Example Usage: api_key_expired

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="api_key_expired" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: 'e229d14c-a3db-4306-bb16-8e545d202731',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: api_key_revoked

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="api_key_revoked" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: 'd411146b-618d-4609-a0f5-1db2d79f1881',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: company_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="company_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '0603c797-6e2a-4fb7-8bac-f4ad411146b6',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: company_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="company_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '191514d0-3562-435f-9cdb-07c2a7ff32ab',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: invalid_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="invalid_api_key" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '2a7ff32a-b606-403c-a797-6e2afb7bacf4',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: ip_not_allowed

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="ip_not_allowed" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '2ef6388d-ac1e-4ce9-b9b4-16be1fa09275',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: missing_api_key

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="missing_api_key" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: 'ed83b5fd-de19-4151-b4d0-356235fcdb07',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '8d6090f5-1db2-4d79-8f18-819e229d14ca',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: portfolio_monthly_quota_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="portfolio_monthly_quota_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '1ece99b4-16be-41fa-8092-75c1cb361fd8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: portfolio_rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="portfolio_rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: 'db306b16-8e54-45d2-b027-31f2ef6388da',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: rate_limit_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="rate_limit_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '8f24cfd4-9952-4463-a2ea-2fef0703cbd5',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: too_many_auth_failures

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="too_many_auth_failures" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: '40a4dc9b-c32e-4458-97d6-54c88752ec0b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: upload_in_flight_budget_exceeded

<!-- UsageSnippet language="php" operationID="public-api.v1.warehouse_stock.preview_import" method="post" path="/companies/{company}/warehouse-stock/import/preview" example="upload_in_flight_budget_exceeded" -->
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

$body = new Components\ImportWarehouseStockV1Request(
    file: new Components\ImportWarehouseStockV1RequestFile(
        fileName: 'example.file',
        content: file_get_contents('example.file');,
    ),
    mapping: [
        'Almacén' => 'warehouse_code',
        'Referencia' => 'product_sku',
        'Cantidad' => 'quantity',
    ],
);

$response = $sdk->warehouseStock->publicApiV1WarehouseStockPreviewImport(
    company: 'ef2f61d5-0896-478e-b73c-825ed83b5fdd',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | Type                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | Required                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | Description                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             | Example                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                 |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                               |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        | *string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). **Required on this operation**: repeating it delivers an effect that cannot be taken back (an email sent, a file generated, a third-party call, a charge), so a request without this header is rejected with `422 idempotency_key_required` before any business logic runs. | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    |
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  | [Components\ImportWarehouseStockV1Request](../../Models/Components/ImportWarehouseStockV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | N/A                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                         |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                           | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                                                                                                                                                                                                                                                                                            | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\PublicApiV1WarehouseStockPreviewImportResponse](../../Models/Operations/PublicApiV1WarehouseStockPreviewImportResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
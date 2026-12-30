# CrmOpportunityLineItems

## Overview

### Available Operations

* [crmAddOpportunityLine](#crmaddopportunityline) - Add a line to an opportunity
* [crmReplaceOpportunityLines](#crmreplaceopportunitylines) - Replace the lines of an opportunity
* [crmGetAddOpportunityLineOriginal](#crmgetaddopportunitylineoriginal) - Check the result of adding a line
* [crmGetReplaceOpportunityLinesOriginal](#crmgetreplaceopportunitylinesoriginal) - Check the result of replacing the lines
* [crmGetUpdateOpportunityLineOriginal](#crmgetupdateopportunitylineoriginal) - Check the result of updating a line
* [crmGetRemoveOpportunityLineOriginal](#crmgetremoveopportunitylineoriginal) - Check the result of removing a line
* [crmGetOpportunityLineTotals](#crmgetopportunitylinetotals) - Retrieve the totals of the lines
* [crmGetOpportunityQuotePreview](#crmgetopportunityquotepreview) - Preview the quote of an opportunity
* [crmRemoveOpportunityLine](#crmremoveopportunityline) - Remove a line from an opportunity
* [crmUpdateOpportunityLine](#crmupdateopportunityline) - Update a line of an opportunity

## crmAddOpportunityLine

Add a product or service line to an opportunity.
- Send the version of the opportunity in `expected_version` and the version of its lines in `expected_line_version`. If either has changed, the answer is `409`.
- With the same `Idempotency-Key` and body, a retry returns the first result instead of repeating the change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmAddOpportunityLine" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmAddOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '56e9fc9e-f97f-463f-b66f-b46c081b1182',
    opportunity: 'b31a80bc-bb33-4336-9321-eb4b34d4f463',
    body: new Components\CrmAddOpportunityLineRequest(
        expectedVersion: 691656,
        expectedLineVersion: 588280,
        line: new Components\CrmAddOpportunityLineRequestLine(
            description: 'unknown barracks ew morbidity confute',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmAddOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmAddOpportunityLine" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="retired_active_profile_header" -->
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

$request = new Operations\CrmAddOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'ac8e30d8-46a2-42ae-b92c-9f7bb7cc3bb6',
    opportunity: '01b32af8-1f35-45a6-8d41-30c64659a1e6',
    body: new Components\CrmAddOpportunityLineRequest(
        expectedVersion: 691656,
        expectedLineVersion: 588280,
        line: new Components\CrmAddOpportunityLineRequestLine(
            description: 'unknown barracks ew morbidity confute',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmAddOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmAddOpportunityLine" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="success" -->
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

$request = new Operations\CrmAddOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '0603c3a2-7e6a-4ee9-98d6-05c30618e9c8',
    opportunity: '8a8fd4f6-3ceb-4bef-b475-5ed274f0978e',
    body: new Components\CrmAddOpportunityLineRequest(
        expectedVersion: 691656,
        expectedLineVersion: 588280,
        line: new Components\CrmAddOpportunityLineRequestLine(
            description: 'unknown barracks ew morbidity confute',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmAddOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmAddOpportunityLine" method="post" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="unsupported_api_version" -->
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

$request = new Operations\CrmAddOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9ad8d563-8e41-4090-9666-cd307fdb7c3f',
    opportunity: 'afaa472f-8de4-45a7-b5d9-e0330e08ce16',
    body: new Components\CrmAddOpportunityLineRequest(
        expectedVersion: 691656,
        expectedLineVersion: 588280,
        line: new Components\CrmAddOpportunityLineRequestLine(
            description: 'unknown barracks ew morbidity confute',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmAddOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmAddOpportunityLineRequest](../../Models/Operations/CrmAddOpportunityLineRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmAddOpportunityLineResponse](../../Models/Operations/CrmAddOpportunityLineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmReplaceOpportunityLines

Replace all the lines of an opportunity and choose where its amount comes from.
- `amount_source` is `line_items` to use the total of the lines, or `manual` to keep the amount of `manual_amount`.
- Send both versions, `expected_version` and `expected_line_version`. If either has changed, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmReplaceOpportunityLines" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmReplaceOpportunityLinesRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '6f9f2f4e-d026-4f06-b7a3-4cebb3b7d73b',
    opportunity: '0535fa12-d971-4263-817c-9223c28c0c61',
    body: new Components\CrmReplaceOpportunityLinesRequest(
        expectedVersion: 23847,
        expectedLineVersion: 477102,
        lines: [
            new Components\CrmReplaceOpportunityLinesRequestLine(
                id: 'a3fb274d-e148-4376-ab6d-eae01a40b110',
                input: new Components\Input(
                    description: 'precedent psst phooey major impractical gah heroine',
                    quantity: '<value>',
                ),
            ),
        ],
        amountSource: Components\CrmReplaceOpportunityLinesRequestAmountSource::LineItems,
        manualAmount: '<value>',
    ),
);

$response = $sdk->crmOpportunityLineItems->crmReplaceOpportunityLines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmReplaceOpportunityLines" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="retired_active_profile_header" -->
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

$request = new Operations\CrmReplaceOpportunityLinesRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'e9cff14a-6f03-4de5-8e71-f068b662ef5c',
    opportunity: '6aef1018-8b1d-4794-8f7a-475c61d541b8',
    body: new Components\CrmReplaceOpportunityLinesRequest(
        expectedVersion: 23847,
        expectedLineVersion: 477102,
        lines: [
            new Components\CrmReplaceOpportunityLinesRequestLine(
                id: 'a3fb274d-e148-4376-ab6d-eae01a40b110',
                input: new Components\Input(
                    description: 'precedent psst phooey major impractical gah heroine',
                    quantity: '<value>',
                ),
            ),
        ],
        amountSource: Components\CrmReplaceOpportunityLinesRequestAmountSource::LineItems,
        manualAmount: '<value>',
    ),
);

$response = $sdk->crmOpportunityLineItems->crmReplaceOpportunityLines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmReplaceOpportunityLines" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="success" -->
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

$request = new Operations\CrmReplaceOpportunityLinesRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'e4d90549-d189-4edb-91b4-7dda5364092b',
    opportunity: 'd94564a5-abf8-416c-b3d7-5d6853f67f1d',
    body: new Components\CrmReplaceOpportunityLinesRequest(
        expectedVersion: 23847,
        expectedLineVersion: 477102,
        lines: [
            new Components\CrmReplaceOpportunityLinesRequestLine(
                id: 'a3fb274d-e148-4376-ab6d-eae01a40b110',
                input: new Components\Input(
                    description: 'precedent psst phooey major impractical gah heroine',
                    quantity: '<value>',
                ),
            ),
        ],
        amountSource: Components\CrmReplaceOpportunityLinesRequestAmountSource::LineItems,
        manualAmount: '<value>',
    ),
);

$response = $sdk->crmOpportunityLineItems->crmReplaceOpportunityLines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmReplaceOpportunityLines" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines" example="unsupported_api_version" -->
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

$request = new Operations\CrmReplaceOpportunityLinesRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'd2f018a3-b096-4a7e-8a2d-22d0d5bc7366',
    opportunity: 'e3529260-f49a-4cbc-a4c9-fe70c0c87042',
    body: new Components\CrmReplaceOpportunityLinesRequest(
        expectedVersion: 23847,
        expectedLineVersion: 477102,
        lines: [
            new Components\CrmReplaceOpportunityLinesRequestLine(
                id: 'a3fb274d-e148-4376-ab6d-eae01a40b110',
                input: new Components\Input(
                    description: 'precedent psst phooey major impractical gah heroine',
                    quantity: '<value>',
                ),
            ),
        ],
        amountSource: Components\CrmReplaceOpportunityLinesRequestAmountSource::LineItems,
        manualAmount: '<value>',
    ),
);

$response = $sdk->crmOpportunityLineItems->crmReplaceOpportunityLines(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                    | Type                                                                                                         | Required                                                                                                     | Description                                                                                                  |
| ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                   | [Operations\CrmReplaceOpportunityLinesRequest](../../Models/Operations/CrmReplaceOpportunityLinesRequest.md) | :heavy_check_mark:                                                                                           | The request object to use for the request.                                                                   |

### Response

**[?Operations\CrmReplaceOpportunityLinesResponse](../../Models/Operations/CrmReplaceOpportunityLinesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetAddOpportunityLineOriginal

Find out what happened with a request to add a line whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetAddOpportunityLineOriginal" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/add/original" example="success" -->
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

$request = new Operations\CrmGetAddOpportunityLineOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'c595cf3a-a1a4-42f7-91e4-5c7f084d4da0',
    opportunity: '00e3ce82-9c88-4f93-b716-3166312284db',
    originalBodySha256: '<value>',
);

$response = $sdk->crmOpportunityLineItems->crmGetAddOpportunityLineOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                | Type                                                                                                                     | Required                                                                                                                 | Description                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                               | [Operations\CrmGetAddOpportunityLineOriginalRequest](../../Models/Operations/CrmGetAddOpportunityLineOriginalRequest.md) | :heavy_check_mark:                                                                                                       | The request object to use for the request.                                                                               |

### Response

**[?Operations\CrmGetAddOpportunityLineOriginalResponse](../../Models/Operations/CrmGetAddOpportunityLineOriginalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetReplaceOpportunityLinesOriginal

Find out what happened with a request to replace the lines whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetReplaceOpportunityLinesOriginal" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/replace/original" example="success" -->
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

$request = new Operations\CrmGetReplaceOpportunityLinesOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'b93c072c-e087-4277-b496-88a78b150bc7',
    opportunity: 'b803d2bd-a2ad-41ed-8d96-14be9cb7bf8e',
    originalBodySha256: '<value>',
);

$response = $sdk->crmOpportunityLineItems->crmGetReplaceOpportunityLinesOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                          | Type                                                                                                                               | Required                                                                                                                           | Description                                                                                                                        |
| ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                                         | [Operations\CrmGetReplaceOpportunityLinesOriginalRequest](../../Models/Operations/CrmGetReplaceOpportunityLinesOriginalRequest.md) | :heavy_check_mark:                                                                                                                 | The request object to use for the request.                                                                                         |

### Response

**[?Operations\CrmGetReplaceOpportunityLinesOriginalResponse](../../Models/Operations/CrmGetReplaceOpportunityLinesOriginalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetUpdateOpportunityLineOriginal

Find out what happened with a request to update a line whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetUpdateOpportunityLineOriginal" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/update/original" example="success" -->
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

$request = new Operations\CrmGetUpdateOpportunityLineOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '6c5de370-6f8a-4e65-94be-0efb1ea656ea',
    opportunity: '67253d5b-4d7d-4a06-acdc-37e0d3dc31bf',
    originalBodySha256: '<value>',
);

$response = $sdk->crmOpportunityLineItems->crmGetUpdateOpportunityLineOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\CrmGetUpdateOpportunityLineOriginalRequest](../../Models/Operations/CrmGetUpdateOpportunityLineOriginalRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\CrmGetUpdateOpportunityLineOriginalResponse](../../Models/Operations/CrmGetUpdateOpportunityLineOriginalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetRemoveOpportunityLineOriginal

Find out what happened with a request to remove a line whose answer you did not receive.
- Send the same `Idempotency-Key` and, in `original_body_sha256`, the SHA-256 of the exact body you sent.
- It only reads: it never creates, changes or retries anything.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetRemoveOpportunityLineOriginal" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/remove/original" example="success" -->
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

$request = new Operations\CrmGetRemoveOpportunityLineOriginalRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '9e9a8964-aa80-4367-8615-0632f7fb72be',
    opportunity: 'a3c5b4e2-9265-4277-bddb-65dae1e1b785',
    originalBodySha256: '<value>',
);

$response = $sdk->crmOpportunityLineItems->crmGetRemoveOpportunityLineOriginal(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                      | Type                                                                                                                           | Required                                                                                                                       | Description                                                                                                                    |
| ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                                     | [Operations\CrmGetRemoveOpportunityLineOriginalRequest](../../Models/Operations/CrmGetRemoveOpportunityLineOriginalRequest.md) | :heavy_check_mark:                                                                                                             | The request object to use for the request.                                                                                     |

### Response

**[?Operations\CrmGetRemoveOpportunityLineOriginalResponse](../../Models/Operations/CrmGetRemoveOpportunityLineOriginalResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunityLineTotals

Return the totals of the lines of an opportunity: base, taxes and total.
- Use the `preview_*` parameters to see the result of another amount source without saving it.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityLineTotals" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/totals" example="success" -->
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

$request = new Operations\CrmGetOpportunityLineTotalsRequest(
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'c5db9566-3ccf-4c4a-b0f0-bcd7486c5438',
    opportunity: '95220f3f-0f79-433a-ba61-c8dd1071faa0',
);

$response = $sdk->crmOpportunityLineItems->crmGetOpportunityLineTotals(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                      | Type                                                                                                           | Required                                                                                                       | Description                                                                                                    |
| -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                                     | [Operations\CrmGetOpportunityLineTotalsRequest](../../Models/Operations/CrmGetOpportunityLineTotalsRequest.md) | :heavy_check_mark:                                                                                             | The request object to use for the request.                                                                     |

### Response

**[?Operations\CrmGetOpportunityLineTotalsResponse](../../Models/Operations/CrmGetOpportunityLineTotalsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmGetOpportunityQuotePreview

Return the quote that the lines of an opportunity would produce.
- It only calculates: no quote is created or sent.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmGetOpportunityQuotePreview" method="get" path="/companies/{company}/crm/opportunity/{opportunity}/lines/quote-preview" example="success" -->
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



$response = $sdk->crmOpportunityLineItems->crmGetOpportunityQuotePreview(
    company: '021d8837-460d-4ff3-8523-0b1169f88b2f',
    opportunity: '2faa471f-306d-4353-b677-50be8d73f95f',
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
| `opportunity`                                                                                                                                                                                                                                                                                                                                                                | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the opportunity.                                                                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmGetOpportunityQuotePreviewResponse](../../Models/Operations/CrmGetOpportunityQuotePreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmRemoveOpportunityLine

Remove a line from an opportunity.
- Send the version of the opportunity in `expected_version` and the version of its lines in `expected_line_version`. If either has changed, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmRemoveOpportunityLine" method="delete" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmRemoveOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '19610685-1024-45fa-87e8-cd0d65c4f398',
    opportunity: 'dad90e72-3af8-4c6e-8f05-03ea99ec7d04',
    line: '7cffa613-7caa-4dc1-a294-7c591c5d6e24',
    body: new Components\CrmRemoveOpportunityLineRequest(
        expectedVersion: 653268,
        expectedLineVersion: 830900,
    ),
);

$response = $sdk->crmOpportunityLineItems->crmRemoveOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmRemoveOpportunityLine" method="delete" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmRemoveOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'fc7f1c77-081e-43a8-bde8-c912fc48c0ae',
    opportunity: '8690824f-961d-4f0b-9120-9a023266fee6',
    line: '941008f1-20bb-4232-918f-579778aa4606',
    body: new Components\CrmRemoveOpportunityLineRequest(
        expectedVersion: 653268,
        expectedLineVersion: 830900,
    ),
);

$response = $sdk->crmOpportunityLineItems->crmRemoveOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmRemoveOpportunityLine" method="delete" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="success" -->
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

$request = new Operations\CrmRemoveOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'a6c1ee42-6ef2-4fba-b8b7-8b6f39d987af',
    opportunity: 'd31f3fee-1b24-4bb7-8b9a-6e2004106f72',
    line: 'ba585303-1af9-47a7-8941-f516af383e84',
    body: new Components\CrmRemoveOpportunityLineRequest(
        expectedVersion: 653268,
        expectedLineVersion: 830900,
    ),
);

$response = $sdk->crmOpportunityLineItems->crmRemoveOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmRemoveOpportunityLine" method="delete" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="unsupported_api_version" -->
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

$request = new Operations\CrmRemoveOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: 'aacb5788-81ce-4dcb-8f84-5caabd78a95f',
    opportunity: 'e88670f6-4562-4686-a7f2-5409416efee2',
    line: 'f38d1ee6-911e-45be-95d7-b4fc8bfd1e75',
    body: new Components\CrmRemoveOpportunityLineRequest(
        expectedVersion: 653268,
        expectedLineVersion: 830900,
    ),
);

$response = $sdk->crmOpportunityLineItems->crmRemoveOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\CrmRemoveOpportunityLineRequest](../../Models/Operations/CrmRemoveOpportunityLineRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\CrmRemoveOpportunityLineResponse](../../Models/Operations/CrmRemoveOpportunityLineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmUpdateOpportunityLine

Change the quantity, price, discount or description of a line.
- Send the version of the opportunity in `expected_version` and the version of its lines in `expected_line_version`. If either has changed, the answer is `409`.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunityLine" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmUpdateOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '29ba0c99-c4b0-4f51-af14-221c8ad75eca',
    opportunity: '88438a6e-0a1d-4303-a5a0-90e76f221e1d',
    line: '4634dde2-e9d4-4130-a02c-a96fe1d25883',
    body: new Components\CrmUpdateOpportunityLineRequest(
        expectedVersion: 973414,
        expectedLineVersion: 150329,
        line: new Components\CrmUpdateOpportunityLineRequestLine(
            description: 'pish modulo ew surprisingly crossly',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmUpdateOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunityLine" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmUpdateOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '5b36bfee-6932-472e-a653-f214032c139f',
    opportunity: 'b8726021-6bd9-4f10-9606-78bc844434d2',
    line: '87e236e9-9719-4e57-b151-01edc8a42226',
    body: new Components\CrmUpdateOpportunityLineRequest(
        expectedVersion: 973414,
        expectedLineVersion: 150329,
        line: new Components\CrmUpdateOpportunityLineRequestLine(
            description: 'pish modulo ew surprisingly crossly',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmUpdateOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunityLine" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="success" -->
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

$request = new Operations\CrmUpdateOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '1e12eadd-e161-435e-832d-d96f564353e5',
    opportunity: '15cc6eb7-7492-4041-a71a-6d639b578b38',
    line: '2ec501a1-7464-4103-bacb-ab9388f3287f',
    body: new Components\CrmUpdateOpportunityLineRequest(
        expectedVersion: 973414,
        expectedLineVersion: 150329,
        line: new Components\CrmUpdateOpportunityLineRequestLine(
            description: 'pish modulo ew surprisingly crossly',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmUpdateOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmUpdateOpportunityLine" method="patch" path="/companies/{company}/crm/opportunity/{opportunity}/lines/{line}" example="unsupported_api_version" -->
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

$request = new Operations\CrmUpdateOpportunityLineRequest(
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    company: '77799f44-4fbb-41a3-8495-55c2e1070de6',
    opportunity: '100b2034-9e4d-4bde-b204-aca5f7448b69',
    line: '5fc9eef4-e4fe-442b-be08-59fdb6bd4e93',
    body: new Components\CrmUpdateOpportunityLineRequest(
        expectedVersion: 973414,
        expectedLineVersion: 150329,
        line: new Components\CrmUpdateOpportunityLineRequestLine(
            description: 'pish modulo ew surprisingly crossly',
            quantity: '<value>',
        ),
    ),
);

$response = $sdk->crmOpportunityLineItems->crmUpdateOpportunityLine(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                | Type                                                                                                     | Required                                                                                                 | Description                                                                                              |
| -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------- |
| `$request`                                                                                               | [Operations\CrmUpdateOpportunityLineRequest](../../Models/Operations/CrmUpdateOpportunityLineRequest.md) | :heavy_check_mark:                                                                                       | The request object to use for the request.                                                               |

### Response

**[?Operations\CrmUpdateOpportunityLineResponse](../../Models/Operations/CrmUpdateOpportunityLineResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
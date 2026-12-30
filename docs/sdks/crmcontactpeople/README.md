# CrmContactPeople

## Overview

### Available Operations

* [crmContactPeopleArchive](#crmcontactpeoplearchive) - Archive a contact person
* [crmContactPeopleCreate](#crmcontactpeoplecreate) - Create a contact person
* [crmContactPeopleIndex](#crmcontactpeopleindex) - List contact people
* [crmContactPeopleDuplicates](#crmcontactpeopleduplicates) - Find possible duplicates of a person
* [crmContactPeopleShow](#crmcontactpeopleshow) - Retrieve a contact person
* [crmContactPeopleUpdate](#crmcontactpeopleupdate) - Update a contact person
* [crmContactPeopleInteractions](#crmcontactpeopleinteractions) - Retrieve the interactions with a person
* [crmContactPeopleOptions](#crmcontactpeopleoptions) - List options for contact people
* [crmContactPeopleMerge](#crmcontactpeoplemerge) - Merge two people
* [crmContactPeopleNormalize](#crmcontactpeoplenormalize) - Check the data of a person
* [crmContactPeopleMergePreview](#crmcontactpeoplemergepreview) - Preview the merge of two people
* [crmContactPeopleRelationships](#crmcontactpeoplerelationships) - Set the relationships of a person

## crmContactPeopleArchive

Archive a person so they are no longer offered. Their history and relationships are kept.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleArchive" method="post" path="/companies/{company}/crm/contact-people/{person}/archive" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmContactPeopleArchiveRequest(
    company: 'd25d8e55-df06-4919-96bd-d09b3f58c60c',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '2be56682-00ad-453b-8351-0de36953ec01',
    body: new Components\ArchiveContactPersonV1Request(
        expectedVersion: 564093,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleArchive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleArchive" method="post" path="/companies/{company}/crm/contact-people/{person}/archive" example="retired_active_profile_header" -->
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

$request = new Operations\CrmContactPeopleArchiveRequest(
    company: '55db366e-d29f-430d-8f44-1bb799655106',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '14c708ac-ef84-49f4-a65f-7164ca90db01',
    body: new Components\ArchiveContactPersonV1Request(
        expectedVersion: 564093,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleArchive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleArchive" method="post" path="/companies/{company}/crm/contact-people/{person}/archive" example="success" -->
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

$request = new Operations\CrmContactPeopleArchiveRequest(
    company: '93bc9ca3-665d-462d-b5b5-6c34651893d1',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: 'd74443a3-2113-4826-9555-cac5835d92ea',
    body: new Components\ArchiveContactPersonV1Request(
        expectedVersion: 564093,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleArchive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleArchive" method="post" path="/companies/{company}/crm/contact-people/{person}/archive" example="unsupported_api_version" -->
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

$request = new Operations\CrmContactPeopleArchiveRequest(
    company: '9905468d-d242-4e5a-9311-c23a82c6304b',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: 'e3db3134-9f31-42c6-b327-9f78b4d97913',
    body: new Components\ArchiveContactPersonV1Request(
        expectedVersion: 564093,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleArchive(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\CrmContactPeopleArchiveRequest](../../Models/Operations/CrmContactPeopleArchiveRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\CrmContactPeopleArchiveResponse](../../Models/Operations/CrmContactPeopleArchiveResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleCreate

Add a person to a contact.
- Repeating the request with the same `id` and data returns the person already created, with `200`. With other data, the answer is `409`.
- The tax data and the roles of the contact do not change.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleCreate" method="post" path="/companies/{company}/crm/contact-people" example="factuarea_version_invalid_format" -->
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

$body = new Components\CreateContactPersonV1Request(
    name: '<value>',
    contactId: '1c11b3e2-0468-46e9-a74b-907451912b9a',
);

$response = $sdk->crmContactPeople->crmContactPeopleCreate(
    company: 'bac344b4-d024-45db-8cdd-61257766b426',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleCreate" method="post" path="/companies/{company}/crm/contact-people" example="retired_active_profile_header" -->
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

$body = new Components\CreateContactPersonV1Request(
    name: '<value>',
    contactId: '1c11b3e2-0468-46e9-a74b-907451912b9a',
);

$response = $sdk->crmContactPeople->crmContactPeopleCreate(
    company: 'a78d1201-81da-4200-888e-1ce6644a3d34',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleCreate" method="post" path="/companies/{company}/crm/contact-people" example="success" -->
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

$body = new Components\CreateContactPersonV1Request(
    name: '<value>',
    contactId: '1c11b3e2-0468-46e9-a74b-907451912b9a',
);

$response = $sdk->crmContactPeople->crmContactPeopleCreate(
    company: 'a23b25e0-a9b7-4a0f-b322-2493077ac669',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->twoHundredApplicationJsonObject !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleCreate" method="post" path="/companies/{company}/crm/contact-people" example="unsupported_api_version" -->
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

$body = new Components\CreateContactPersonV1Request(
    name: '<value>',
    contactId: '1c11b3e2-0468-46e9-a74b-907451912b9a',
);

$response = $sdk->crmContactPeople->crmContactPeopleCreate(
    company: 'e0a8e0ad-10d7-4095-8c44-902708e9e530',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\CreateContactPersonV1Request](../../Models/Components/CreateContactPersonV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                          | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. The company and the user come from the credential.                                                                                                                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmContactPeopleCreateResponse](../../Models/Operations/CrmContactPeopleCreateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleIndex

Return the people of your contacts, with filters, search and page pagination.
- `search` looks in the name and, if you can read them, in the emails and phones.
- The total only counts the people you can see.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmContactPeopleIndex" method="get" path="/companies/{company}/crm/contact-people" example="success" -->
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

$request = new Operations\CrmContactPeopleIndexRequest(
    company: '8405637e-a609-4092-b642-6e3adab8b828',
    factuareaVersion: LocalDate::parse('2026-06-01'),
);

$response = $sdk->crmContactPeople->crmContactPeopleIndex(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                          | Type                                                                                               | Required                                                                                           | Description                                                                                        |
| -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------------- |
| `$request`                                                                                         | [Operations\CrmContactPeopleIndexRequest](../../Models/Operations/CrmContactPeopleIndexRequest.md) | :heavy_check_mark:                                                                                 | The request object to use for the request.                                                         |

### Response

**[?Operations\CrmContactPeopleIndexResponse](../../Models/Operations/CrmContactPeopleIndexResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleDuplicates

Return the people who look like this one because they share the name, an email or a phone.
- They are suggestions: nothing is merged.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmContactPeopleDuplicates" method="get" path="/companies/{company}/crm/contact-people/{person}/duplicates" example="success" -->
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



$response = $sdk->crmContactPeople->crmContactPeopleDuplicates(
    company: 'a0bf0223-8b1f-4993-ac82-c1a663155f0b',
    person: 'e52d3000-d4b2-408d-baa9-db267fc32a63',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    page: 1

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `person`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the contact person.                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `page`                                                                                                                                                                                                                                                                                                                                                                       | *?int*                                                                                                                                                                                                                                                                                                                                                                       | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Page number, starting at 1.                                                                                                                                                                                                                                                                                                                                                  |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmContactPeopleDuplicatesResponse](../../Models/Operations/CrmContactPeopleDuplicatesResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleShow

Return a person with their contact, channels, addresses, tags and relationships.
- The identifier of a person who was merged returns the person that was kept.
- Archived people are only returned with `include_archived`.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmContactPeopleShow" method="get" path="/companies/{company}/crm/contact-people/{person}" example="success" -->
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



$response = $sdk->crmContactPeople->crmContactPeopleShow(
    company: '9907974e-a7f1-45c8-afde-db214bde197b',
    person: '82fbbffe-7b20-41f3-9660-09fd7e623c3d',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    includeArchived: false

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `person`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the contact person.                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `includeArchived`                                                                                                                                                                                                                                                                                                                                                            | *?bool*                                                                                                                                                                                                                                                                                                                                                                      | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Send `true` to include archived records.                                                                                                                                                                                                                                                                                                                                     |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmContactPeopleShowResponse](../../Models/Operations/CrmContactPeopleShowResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleUpdate

Change the data of a person.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Fields you leave out keep their value. A list replaces the current one, and `[]` empties it.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleUpdate" method="patch" path="/companies/{company}/crm/contact-people/{person}" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmContactPeopleUpdateRequest(
    company: '1b676b74-dfc0-42e8-8843-45fe32facd6d',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '69d38554-b549-4dbf-9018-f03c2e4ac9e4',
    body: new Components\UpdateContactPersonV1Request(
        expectedVersion: 912277,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleUpdate" method="patch" path="/companies/{company}/crm/contact-people/{person}" example="retired_active_profile_header" -->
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

$request = new Operations\CrmContactPeopleUpdateRequest(
    company: '6251edf3-9cc7-4706-9475-d920a6f20d9e',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '7cbb7f06-4a3f-46ba-97d1-0d6e93f7b877',
    body: new Components\UpdateContactPersonV1Request(
        expectedVersion: 912277,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleUpdate" method="patch" path="/companies/{company}/crm/contact-people/{person}" example="success" -->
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

$request = new Operations\CrmContactPeopleUpdateRequest(
    company: '21c55c22-e76a-48f5-b103-201d83fa2969',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '65950ae0-6c76-4e94-8adb-b87fc79676ae',
    body: new Components\UpdateContactPersonV1Request(
        expectedVersion: 912277,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleUpdate" method="patch" path="/companies/{company}/crm/contact-people/{person}" example="unsupported_api_version" -->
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

$request = new Operations\CrmContactPeopleUpdateRequest(
    company: 'a95bd7da-f662-41f2-aa08-67ab35cd18e8',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '6b88736e-e743-4872-98be-118d461c9eb7',
    body: new Components\UpdateContactPersonV1Request(
        expectedVersion: 912277,
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleUpdate(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                            | Type                                                                                                 | Required                                                                                             | Description                                                                                          |
| ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------- |
| `$request`                                                                                           | [Operations\CrmContactPeopleUpdateRequest](../../Models/Operations/CrmContactPeopleUpdateRequest.md) | :heavy_check_mark:                                                                                   | The request object to use for the request.                                                           |

### Response

**[?Operations\CrmContactPeopleUpdateResponse](../../Models/Operations/CrmContactPeopleUpdateResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleInteractions

Return how many calls, meetings, emails and messages you had with a person, by channel and by week, and their preferred channel.
- A channel you cannot read is left out. It is never reported as zero.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmContactPeopleInteractions" method="get" path="/companies/{company}/crm/contact-people/{person}/interactions" example="success" -->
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



$response = $sdk->crmContactPeople->crmContactPeopleInteractions(
    company: 'f8a2c8d3-08d5-4857-8f28-77de12e63a6d',
    person: 'a8e5b56e-fcac-423c-8efa-483fb7432487',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    days: 90

);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                                                                         | Required                                                                                                                                                                                                                                                                                                                                                                     | Description                                                                                                                                                                                                                                                                                                                                                                  | Example                                                                                                                                                                                                                                                                                                                                                                      |
| ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| `company`                                                                                                                                                                                                                                                                                                                                                                    | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the company. Get it from `GET /v1/me` (`data.scope[].id`).                                                                                                                                                                                                                                                                                    |                                                                                                                                                                                                                                                                                                                                                                              |
| `person`                                                                                                                                                                                                                                                                                                                                                                     | *string*                                                                                                                                                                                                                                                                                                                                                                     | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | Public identifier (UUID v7) of the contact person.                                                                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |
| `days`                                                                                                                                                                                                                                                                                                                                                                       | *?int*                                                                                                                                                                                                                                                                                                                                                                       | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Days to look back (7 to 365, default 90), rounded up to whole weeks that end with the current one.                                                                                                                                                                                                                                                                           |                                                                                                                                                                                                                                                                                                                                                                              |

### Response

**[?Operations\CrmContactPeopleInteractionsResponse](../../Models/Operations/CrmContactPeopleInteractionsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleOptions

Return the values you can use when you create or edit a person: people, contacts, countries, towns or tags.
- `kind` chooses the list.

### Example Usage

<!-- UsageSnippet language="php" operationID="crmContactPeopleOptions" method="get" path="/companies/{company}/crm/contact-people/options" example="success" -->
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

$request = new Operations\CrmContactPeopleOptionsRequest(
    company: '530b4610-37bc-4058-93ca-21191b7822b6',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    kind: Operations\CrmContactPeopleOptionsKind::Localities,
);

$response = $sdk->crmContactPeople->crmContactPeopleOptions(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                              | Type                                                                                                   | Required                                                                                               | Description                                                                                            |
| ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                             | [Operations\CrmContactPeopleOptionsRequest](../../Models/Operations/CrmContactPeopleOptionsRequest.md) | :heavy_check_mark:                                                                                     | The request object to use for the request.                                                             |

### Response

**[?Operations\CrmContactPeopleOptionsResponse](../../Models/Operations/CrmContactPeopleOptionsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleMerge

Merge `source_id` into `target_id`. This cannot be undone.
- Send the versions and the `plan_hash` of the preview, and what to keep for each difference in `resolutions`.
- The identifier of the merged person keeps working and returns the person that was kept.
- `representation_available: false` means the change was saved but you can no longer read the record. Do not repeat the request.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleMerge" method="post" path="/companies/{company}/crm/contact-people/merge" example="factuarea_version_invalid_format" -->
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

$body = new Components\MergeContactPeopleV1Request(
    sourceId: '35f49c90-05a7-48b7-8e98-fc173ec6481d',
    targetId: '9178127b-4338-4e42-90e8-3dff8f0c73f8',
    sourceVersion: 120509,
    targetVersion: 900021,
    planHash: '<value>',
    resolutions: new Components\Resolutions(),
);

$response = $sdk->crmContactPeople->crmContactPeopleMerge(
    company: '1888c613-e083-4595-ac5f-548333a5ba28',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleMerge" method="post" path="/companies/{company}/crm/contact-people/merge" example="retired_active_profile_header" -->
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

$body = new Components\MergeContactPeopleV1Request(
    sourceId: '35f49c90-05a7-48b7-8e98-fc173ec6481d',
    targetId: '9178127b-4338-4e42-90e8-3dff8f0c73f8',
    sourceVersion: 120509,
    targetVersion: 900021,
    planHash: '<value>',
    resolutions: new Components\Resolutions(),
);

$response = $sdk->crmContactPeople->crmContactPeopleMerge(
    company: '46890fde-eb2b-4cf0-8680-a36452bb2d1e',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleMerge" method="post" path="/companies/{company}/crm/contact-people/merge" example="success" -->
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

$body = new Components\MergeContactPeopleV1Request(
    sourceId: '35f49c90-05a7-48b7-8e98-fc173ec6481d',
    targetId: '9178127b-4338-4e42-90e8-3dff8f0c73f8',
    sourceVersion: 120509,
    targetVersion: 900021,
    planHash: '<value>',
    resolutions: new Components\Resolutions(),
);

$response = $sdk->crmContactPeople->crmContactPeopleMerge(
    company: 'b64874f3-9fad-4eaf-b5bf-f1f2333959c3',
    body: $body,
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleMerge" method="post" path="/companies/{company}/crm/contact-people/merge" example="unsupported_api_version" -->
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

$body = new Components\MergeContactPeopleV1Request(
    sourceId: '35f49c90-05a7-48b7-8e98-fc173ec6481d',
    targetId: '9178127b-4338-4e42-90e8-3dff8f0c73f8',
    sourceVersion: 120509,
    targetVersion: 900021,
    planHash: '<value>',
    resolutions: new Components\Resolutions(),
);

$response = $sdk->crmContactPeople->crmContactPeopleMerge(
    company: 'e9818b99-37b1-49a1-b9e4-81868f8ff54f',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                      | [Components\MergeContactPeopleV1Request](../../Models/Components/MergeContactPeopleV1Request.md)                                                                                                                                                                                                                                                                                                                                                                                                                            | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | JSON object with only the documented fields. The company and the user come from the credential.                                                                                                                                                                                                                                                                                                                                                                                                                             |                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                             |
| `idempotencyKey`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            | *?string*                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                   | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Client-generated opaque key (up to 255 characters; UUID v7 recommended) that makes retries safe: the first response is cached and replayed for repeats without re-executing the mutation. Reusing a key with a different body returns `422 idempotency_key_reused`; the values of secret fields (`password`, `secret`…) count as part of the body, so retrying with a corrected secret under the same key is a different request, never the replay of the earlier answer. See the [Idempotency guide](/guides/idempotency). | 01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b                                                                                                                                                                                                                                                                                                                                                                                                                                                                                        |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                                                                                                                                                               | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                          | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning).                                                                                                                                                | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                  |

### Response

**[?Operations\CrmContactPeopleMergeResponse](../../Models/Operations/CrmContactPeopleMergeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleNormalize

Check the data of a person before saving it and return it with a uniform format, for example phones with their country prefix.
- `conflicts` lists what is ambiguous, such as a phone without a country.
- It only checks: nothing is saved.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleNormalize" method="post" path="/companies/{company}/crm/contact-people/normalization-preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\PreviewContactNormalizationV1Request();

$response = $sdk->crmContactPeople->crmContactPeopleNormalize(
    company: '2953c42d-edf0-498b-ba52-c213610b700e',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleNormalize" method="post" path="/companies/{company}/crm/contact-people/normalization-preview" example="retired_active_profile_header" -->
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

$body = new Components\PreviewContactNormalizationV1Request();

$response = $sdk->crmContactPeople->crmContactPeopleNormalize(
    company: 'ca48c52b-2cbe-4023-9541-faeaae8c5095',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleNormalize" method="post" path="/companies/{company}/crm/contact-people/normalization-preview" example="success" -->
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

$body = new Components\PreviewContactNormalizationV1Request();

$response = $sdk->crmContactPeople->crmContactPeopleNormalize(
    company: 'adcbfca3-4cfd-4ff3-b772-f86634ddfa30',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleNormalize" method="post" path="/companies/{company}/crm/contact-people/normalization-preview" example="unsupported_api_version" -->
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

$body = new Components\PreviewContactNormalizationV1Request();

$response = $sdk->crmContactPeople->crmContactPeopleNormalize(
    company: 'bd8ec19c-cec8-4d89-ab3e-d3e3727f7ffc',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\PreviewContactNormalizationV1Request](../../Models/Components/PreviewContactNormalizationV1Request.md)                                                                                                                                                                                                                                                           | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | JSON object with only the documented fields. The company and the user come from the credential.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmContactPeopleNormalizeResponse](../../Models/Operations/CrmContactPeopleNormalizeResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleMergePreview

Return the differences between two people and the `plan_hash` you need to merge them.
- It only calculates: nothing is merged.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleMergePreview" method="post" path="/companies/{company}/crm/contact-people/merge-preview" example="factuarea_version_invalid_format" -->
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

$body = new Components\PreviewContactPeopleMergeV1Request(
    sourceId: 'e4a2dbac-29a0-48ce-bdc9-f181944eda45',
    targetId: '8934b3eb-25d5-4129-81d7-24e013bd512d',
);

$response = $sdk->crmContactPeople->crmContactPeopleMergePreview(
    company: 'b856b892-8f3e-4870-a9aa-21acd353836c',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleMergePreview" method="post" path="/companies/{company}/crm/contact-people/merge-preview" example="retired_active_profile_header" -->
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

$body = new Components\PreviewContactPeopleMergeV1Request(
    sourceId: 'e4a2dbac-29a0-48ce-bdc9-f181944eda45',
    targetId: '8934b3eb-25d5-4129-81d7-24e013bd512d',
);

$response = $sdk->crmContactPeople->crmContactPeopleMergePreview(
    company: '86cf9f7f-a6a7-4ef9-819d-62ab17afcc28',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleMergePreview" method="post" path="/companies/{company}/crm/contact-people/merge-preview" example="success" -->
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

$body = new Components\PreviewContactPeopleMergeV1Request(
    sourceId: 'e4a2dbac-29a0-48ce-bdc9-f181944eda45',
    targetId: '8934b3eb-25d5-4129-81d7-24e013bd512d',
);

$response = $sdk->crmContactPeople->crmContactPeopleMergePreview(
    company: 'e1faa482-d707-4346-a56b-50ae3b098fba',
    body: $body,
    factuareaVersion: LocalDate::parse('2026-06-01')

);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleMergePreview" method="post" path="/companies/{company}/crm/contact-people/merge-preview" example="unsupported_api_version" -->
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

$body = new Components\PreviewContactPeopleMergeV1Request(
    sourceId: 'e4a2dbac-29a0-48ce-bdc9-f181944eda45',
    targetId: '8934b3eb-25d5-4129-81d7-24e013bd512d',
);

$response = $sdk->crmContactPeople->crmContactPeopleMergePreview(
    company: 'eee4b21c-4d89-479b-b6e2-efb91ffe3491',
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
| `body`                                                                                                                                                                                                                                                                                                                                                                       | [Components\PreviewContactPeopleMergeV1Request](../../Models/Components/PreviewContactPeopleMergeV1Request.md)                                                                                                                                                                                                                                                               | :heavy_check_mark:                                                                                                                                                                                                                                                                                                                                                           | JSON object with only the documented fields. The company and the user come from the credential.                                                                                                                                                                                                                                                                              |                                                                                                                                                                                                                                                                                                                                                                              |
| `factuareaVersion`                                                                                                                                                                                                                                                                                                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                                                                           | Pin the API version (`YYYY-MM-DD`, Stripe-style date versioning) for this request; omit to use the key's pinned version, or the latest if none. Unsupported version → `400 unsupported_api_version`; malformed → `400 parameter_invalid_format`. The effective version is echoed in the `Factuarea-Version` response header. See the [Versioning guide](/guides/versioning). | 2026-06-01                                                                                                                                                                                                                                                                                                                                                                   |

### Response

**[?Operations\CrmContactPeopleMergePreviewResponse](../../Models/Operations/CrmContactPeopleMergePreviewResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |

## crmContactPeopleRelationships

Replace the relationships of a person with other people and contacts.
- Send the `expected_version` you last read. If the record has changed since then, the answer is `409`.
- Relationships missing from the list are archived.
- Loops in the hierarchy and overlapping dates are rejected.

### Example Usage: factuarea_version_invalid_format

<!-- UsageSnippet language="php" operationID="crmContactPeopleRelationships" method="patch" path="/companies/{company}/crm/contact-people/{person}/relationships" example="factuarea_version_invalid_format" -->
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

$request = new Operations\CrmContactPeopleRelationshipsRequest(
    company: '01163c01-d2b2-4b35-a3bd-f802e60f0c00',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '96fee30c-ff4f-4cfb-90fd-55f7db80c78f',
    body: new Components\ReplaceContactRelationshipsV1Request(
        expectedVersion: 518918,
        relationships: [
            new Components\ReplaceContactRelationshipsV1RequestRelationship(
                toPersonId: '3fe0367f-f314-41cd-b050-2a0c019f3072',
                kind: Components\ReplaceContactRelationshipsV1RequestKind::Represents,
            ),
        ],
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleRelationships(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: retired_active_profile_header

<!-- UsageSnippet language="php" operationID="crmContactPeopleRelationships" method="patch" path="/companies/{company}/crm/contact-people/{person}/relationships" example="retired_active_profile_header" -->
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

$request = new Operations\CrmContactPeopleRelationshipsRequest(
    company: '346bf050-35a2-4f7d-ba5b-deb7adecbd68',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: 'b52c1801-91b0-44c4-960e-bde363e2af0c',
    body: new Components\ReplaceContactRelationshipsV1Request(
        expectedVersion: 518918,
        relationships: [
            new Components\ReplaceContactRelationshipsV1RequestRelationship(
                toPersonId: '3fe0367f-f314-41cd-b050-2a0c019f3072',
                kind: Components\ReplaceContactRelationshipsV1RequestKind::Represents,
            ),
        ],
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleRelationships(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: success

<!-- UsageSnippet language="php" operationID="crmContactPeopleRelationships" method="patch" path="/companies/{company}/crm/contact-people/{person}/relationships" example="success" -->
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

$request = new Operations\CrmContactPeopleRelationshipsRequest(
    company: '355483f0-426b-44bb-89f2-59272ac16909',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '1f329595-1aaf-4e33-b078-cbc612f76f7f',
    body: new Components\ReplaceContactRelationshipsV1Request(
        expectedVersion: 518918,
        relationships: [
            new Components\ReplaceContactRelationshipsV1RequestRelationship(
                toPersonId: '3fe0367f-f314-41cd-b050-2a0c019f3072',
                kind: Components\ReplaceContactRelationshipsV1RequestKind::Represents,
            ),
        ],
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleRelationships(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```
### Example Usage: unsupported_api_version

<!-- UsageSnippet language="php" operationID="crmContactPeopleRelationships" method="patch" path="/companies/{company}/crm/contact-people/{person}/relationships" example="unsupported_api_version" -->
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

$request = new Operations\CrmContactPeopleRelationshipsRequest(
    company: 'a17526ca-b39f-451a-84cc-76ccfa1cb726',
    idempotencyKey: '01928f10-7c0e-7c4a-9b7d-2f8a6e3c1d4b',
    factuareaVersion: LocalDate::parse('2026-06-01'),
    person: '9240af01-a512-442f-9857-541eca3d2ca6',
    body: new Components\ReplaceContactRelationshipsV1Request(
        expectedVersion: 518918,
        relationships: [
            new Components\ReplaceContactRelationshipsV1RequestRelationship(
                toPersonId: '3fe0367f-f314-41cd-b050-2a0c019f3072',
                kind: Components\ReplaceContactRelationshipsV1RequestKind::Represents,
            ),
        ],
    ),
);

$response = $sdk->crmContactPeople->crmContactPeopleRelationships(
    request: $request
);

if ($response->object !== null) {
    // handle response
}
```

### Parameters

| Parameter                                                                                                          | Type                                                                                                               | Required                                                                                                           | Description                                                                                                        |
| ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------ |
| `$request`                                                                                                         | [Operations\CrmContactPeopleRelationshipsRequest](../../Models/Operations/CrmContactPeopleRelationshipsRequest.md) | :heavy_check_mark:                                                                                                 | The request object to use for the request.                                                                         |

### Response

**[?Operations\CrmContactPeopleRelationshipsResponse](../../Models/Operations/CrmContactPeopleRelationshipsResponse.md)**

### Errors

| Error Type                   | Status Code                  | Content Type                 |
| ---------------------------- | ---------------------------- | ---------------------------- |
| Errors\Error                 | 409                          | application/json             |
| Errors\Error                 | 400, 401, 403, 404, 422, 429 | application/json             |
| Errors\Error                 | 500                          | application/json             |
| Errors\APIException          | 4XX, 5XX                     | \*/\*                        |
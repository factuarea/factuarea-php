# Regenerating the Factuarea PHP SDK

This SDK is generated from a pinned OpenAPI document and assembled from two
clearly separated layers. This guide explains how to regenerate it, what is and
isn't safe to touch, and how to fall back to `openapi-generator` if Speakeasy is
ever unavailable.

---

## Layout: generated vs hand-written

| Path                     | Owner      | Regenerated? |
| ------------------------ | ---------- | ------------ |
| `src/` (except `Custom/`) | Speakeasy  | **Yes** — never edit by hand |
| `src/Custom/`            | maintainers | **No** — hand-written runtime helpers |
| `Tests/`                 | maintainers | **No** — hand-written tests |
| `spec/openapi.json`      | upstream   | replaced on spec update (pinned copy) |
| `.speakeasy/`            | Speakeasy + maintainers | workflow/overlays preserved; `gen.lock` managed |

The golden rule (design D5): **regeneration must never overwrite hand-written
code.** Speakeasy only writes files it tracks in `.speakeasy/gen.lock`. Anything
under `src/Custom/` and `Tests/` is untracked and therefore safe. The hand-written
runtime (webhook verifier, idempotency client, page iterator, client factory) lives
entirely in `src/Custom/` for this reason.

---

## The pinned spec

`spec/openapi.json` is the Factuarea public OpenAPI document (OpenAPI 3.1) in the
form the documentation portal serves it at
`https://docs.factuarea.com/api/openapi`: without `x-codeSamples` (docs-only
snippets), pretty-printed with two spaces and a final newline, and with
integer-like keys, such as response status codes, in ascending order (see
[The form of the pin](#the-form-of-the-pin)). The `0.17.0` pin is what the API
serves at `https://api.factuarea.com/v1/openapi.json` on 2026-12-30; that day the
portal still publishes the contract without the documents above the plan limit and
the prices by tier (see [`SPEC_SYNC.md`](SPEC_SYNC.md)). The pin is
committed so the SDK is reproducible from this repo alone.

| Pin | Value |
| --- | --- |
| Operations | **1348** over **1079** paths: 1262 operations under `/companies/{company}`, 75 under `/accounts/{account}`, 11 at the root |
| SHA-256 of the file | `d433e3efc5a8f2f767cf6c273a82628fa6ac1e25ec71e45952ba2326f796a409` |
| Canonical SHA-256 (keys sorted recursively, `x-codeSamples` dropped, compact JSON; the procedure of `scripts/spec-sync.mjs` in `factuarea-node`) | `45e32dd3808b471def5623c3b2bf6d7af5aedbf02146af645feab8bd4d194582` |

`src/` is generated from this pin (Speakeasy `1.814.8`, generator `2.973.9`):
**1348 typed methods, one per operation**. Against the 1168-operation contract of
`0.16.0` it adds **180 operations** and removes none: 177 of the CRM, the activities
of a company, the documents above the plan limit and the automation statistics (see
[CRM, expenses and prices contract](#crm-expenses-and-prices-contract-regenerated-0170)
and [`CHANGELOG.md`](../CHANGELOG.md)). The `0.16.0` pin added the 146 operations
of banking and treasury. The `0.15.0` pin carried the same
operations as `0.14.0`, which added 53 (self-billing, purchase receipts, the
VeriFactu XML downloads and requirement remissions, contact logos, public-link
regeneration and refunds). The `0.13.0`
pin was the final contract of the ERP release (+218 operations: orders, stock,
purchasing, returns, carriers and the storefront API). The history of the earlier
pins, in short: the `0.9.0` pin added the 50
document-template operations and 22 more (packs, promotions, product web channels,
account seats) and generated the 12 seat offer redemption operations that `0.8.0`
could not; the `0.10.0` pin dropped the legacy client events with their models; the
`0.11.0` pin added the exemption cause of the Stripe charge rules and the
rectification chain of an invoice; the `0.12.0` pin added **15 operations**
(investment goods, expense category management, the Modelo 130 filing mark and
the VAT registers) and the Stripe auto-invoicing settings for customers outside
Spain. See
[Document-template contract](#document-template-contract-regenerated) for the
signature changes and the checks that were run for that regeneration, and
[Changes already published by the API](#changes-already-published-by-the-api)
for the rest.

To update the SDK to a newer API version, replace `spec/openapi.json` with the new
pinned document and regenerate (below). Bump the version in
`.speakeasy/gen.yaml` (`php.version`) and update `CHANGELOG.md`.

---

## Regenerating with Speakeasy (primary)

Prerequisites:

- [Speakeasy CLI](https://www.speakeasy.com/docs/speakeasy-cli/getting-started)
  (`brew install speakeasy-api/homebrew-tap/speakeasy`).
- A Speakeasy API key for the `factuarea/factuarea` workspace, provided via the
  `SPEAKEASY_API_KEY` environment variable. **Never commit the key or paste it
  into any file.**

Run, from the repo root:

```bash
SPEAKEASY_API_KEY="…" speakeasy run --target all --auto-yes --skip-testing
```

This reads `.speakeasy/workflow.yaml`, applies the overlays (see below), and
regenerates `src/`, `docs/`, `composer.json`, `phpunit.xml`, etc. That command
also uploads to the Speakeasy registry: for a contract that is not published yet,
see [Generating without uploading](#generating-without-uploading). Then:

```bash
# Resolve dependencies on PHP 8.3, the minimum the SDK supports (see note).
composer update
composer test
composer stan -- src --level=5
composer stan -- src/Custom --level=8
```

### Overlay: drop `x-speakeasy-pagination`

`.speakeasy/overlays/drop-speakeasy-pagination.yaml` removes the
`x-speakeasy-pagination` extension from every operation before generation. The
public spec declares it on fourteen cursor listings, and the Speakeasy
PHP generator turns it into a `next()` closure that re-calls the request
constructor with the raw parameter name (`starting_after: $nextCursor`) while
the generated request model exposes it camelCased (`$startingAfter`); PHPStan
then fails the generation with *Unknown parameter $starting_after* (Spec Sync
run of 2026-09-09). Every other cursor-paginated listing of this SDK carries no
extension and is iterated by the hand-written page iterator in `src/Custom/`,
which already follows `next_cursor`, so dropping the extension makes the store
listings behave like the rest. Most CRM listings are paged by hand (see the
[README](../README.md#crm)). Remove the overlay (and its `overlays:` entry in
`.speakeasy/workflow.yaml`) once Speakeasy emits the camelCased argument.

### Overlay: retry status-code casing

`.speakeasy/overlays/retry-status-code-casing.yaml` lowercases each operation's
`x-speakeasy-retries.statusCodes` from `["429", "5XX"]` to `["429", "5xx"]`.

**Why:** the pinned spec declares the family code in uppercase (`5XX`, the OpenAPI
convention). The Speakeasy PHP retry runtime
(`src/Utils/Retry/RetryUtils::isRetryableResponse`, generator feature
`retries@0.1.1`) matches family codes with the case-sensitive regex
`/^[0-9]xx$/`, so an uppercase `5XX` in the generated retry-code array never
matches and **5xx responses would not be retried**. Lowercasing it via the
overlay makes backoff retries fire on 5xx as intended, **without modifying the
pinned source spec**.

Only a list that has `5XX` changes. Before `0.17.0` the overlay wrote both codes on
every operation, which would retry the ones that declare an empty list (next
section).

This is an upstream Speakeasy runtime bug; if a future Speakeasy release makes the
regex case-insensitive, remove the overlay and its `overlays:` entry in
`.speakeasy/workflow.yaml`.

### Overlay: declared no retry

`.speakeasy/overlays/declared-no-retry.yaml` removes `x-speakeasy-retries` from the
operations whose `statusCodes` is empty. 175 of the 177 CRM operations declare it so,
with `retryConnectionErrors: false`: they must not be repeated on their own. The
generator replaces an empty list with `429` and `5XX`; without the extension the
method sends the request once, as the two of FACe do. It must stay after
`retry-status-code-casing.yaml`. Remove it if the generator honours an empty list.

### Overlay: time zones as text

`.speakeasy/overlays/time-zones-as-text.yaml` removes the `enum` of the ten CRM
properties and parameters that list the 598 IANA time zones. `Etc/GMT0` and
`Etc/GMT-0` (and `GMT0` and `GMT-0`) give the same case name, and the generator
rejects the whole document for it. The property stays a plain string that the API
validates.

### Overlay: new arguments at the end

`.speakeasy/overlays/append-new-arguments.yaml` keeps released constructor
arguments where they were. The generator sorts arguments by kind (required,
optional, optional and nullable, with a default), each in the order of the
contract, so a new optional property can land before arguments that callers pass
by position. The overlay moves it to the end of its schema and marks it nullable;
its PHP type and what travels on the wire do not change. A new query parameter is
moved the same way and also needs a `null` default. When the contract moves a
published property instead, as with `reason` in the error details, that property
and the ones published after it are appended again in the published order. It
uses the `copy` action of Overlay 1.1.0, so no definition is duplicated, and its
filters make it do nothing on a contract without the property.

A new **scalar** needs no move: nullable and with a `null` default it already goes
after every published argument, and the `null` is never sent. Objects and arrays
ignore that default and have to be moved. A required property goes before the
optional ones wherever it is, so a new one also has to leave `required` when the
class has optional arguments published after it (`DeliveryNote::$recipient`,
`PurchaseInvoice::$isCommonExpense`). Its PHP type is then nullable although the API
always returns it.

Two more cases are solved there. When the new query parameters of an operation
exceed `maxMethodParams`, the generator replaces its arguments with a request
object: `x-speakeasy-max-method-params` on that operation keeps them
(`contacts->publicApiV1ContactsStats`). And when a response switches to a schema
that repeats a published one and adds a property, as with the created contact, the
property is added to the published schema and the response keeps pointing to it.

It cannot keep a published argument whose property becomes nullable: the
generator has no required nullable argument, so it moves among the optional ones.
That is the case of `AutomationRun` in `0.16.0`, and of the loan balances and the
upload link of a task in `0.17.0`. A published required property that becomes
optional moves for the same reason, like `clientId` in the documents of `0.17.0`.

`Tests/Custom/Compatibility/PublishedSignaturesTest.php` fails when a released
argument moves or disappears, also in the Spec sync run, which then opens no pull
request. For a new property, add a block like the ones in the overlay. Once a
release ships the order it gives, keep the block.

### Overlay: product options namespace

`.speakeasy/overlays/product-options-namespace.yaml` maps the new product-options
operation to `products.productOptions` for PHP generation. Speakeasy flattens
nested PHP groups into root classes: `products.options` would generate an
`Options` class that collides with its own `Utils\\Options` import and fails
PHPStan and PHP loading. The generated entry point is
`$sdk->products->productOptions`; the HTTP path, operation ID, tags and pinned
public spec remain unchanged. Keep this overlay on every spec-sync regeneration.

### Overlay: no retries on FACe

`.speakeasy/overlays/face-no-retry.yaml` removes `x-speakeasy-retries` from
`POST /companies/{company}/invoices/{invoice}/face-submissions` and
`POST /companies/{company}/face-submissions/{faceSubmission}/cancel`: a blind
retry could submit or cancel twice at FACe. It must stay after
`retry-status-code-casing.yaml` in `workflow.yaml`. The pinned contract no
longer declares `x-speakeasy-retries` on those two operations (they carry
`x-no-retry` instead), so against it both `remove` actions match nothing: the
overlay is a defensive no-op that keeps the retries off if the extension ever
comes back. The regeneration of 2026-11-04 confirmed that the Speakeasy overlay
engine accepts a `remove` with no match, so it stays.

Both generated methods carry no retry at all: they send the request once. A
dropped connection raises (the `afterError` hook rethrows it); the caller repeats
the call with the same `Idempotency-Key`, which the API answers by replaying the
first outcome. On every other operation, `Custom\Request\NoRetry::options()`
disables the status-code retries per call. A per-call
`Options::setRetryConfig()` is honoured too: with `RetryConfigNone` the request
is sent once.

### Overlay: published model names

`.speakeasy/overlays/keep-published-model-names.yaml` keeps 38 published model
classes under their names.

Two of them are the role enums of the contact imports
(`ImportBusinessContactsV1RequestTargetRole` and
`PreviewBusinessContactImportV1RequestTargetRole`). The overlay titles the items
of `target_roles[]` in both bodies; without it a regeneration renames both to
`…TargetRoles`. Those two actions have no effect on a contract that still names
the property `target_roles`.

Nine more are there because banking and treasury add inline schemas that
share a property name with schemas already published (`rows`, `bucket`, `type`…),
and Speakeasy then prefixes both sides with the parent name. The overlay sets a
`title` on each new competing schema, so the published one keeps the short name.

The `0.17.0` contract adds more titles, all on new schemas too: eight for the
interval of the seat prices, the annual window of the document overage, the rules of
the automation statistics, the stage of a contact profile and the four enums of the
role assignment, and 83 for the CRM, whose inline schemas compete for 26 published
names (`stage`, `rows`, `document_type`, `entity_type`…).
`Tests/Custom/Client/CrmBehaviourTest.php` checks the names of the enums, which
`published-signatures.txt` does not cover.

The titles go on the new schemas on purpose: `x-speakeasy-name-override` on the
published side also renames the property, and a `title` there does not win the
collision. When a later contract adds another schema competing for one of these
names, add its title here, and after every regeneration check that no file under
`src/Models/` was deleted. An action whose target does not exist is ignored, so
the overlay also applies to the previous contract. Remove it only to rename those
classes in a breaking release.

### Overlay: global security

`.speakeasy/overlays/global-security.yaml` removes the operation-level `security`
of `GET /me` and of 174 CRM operations. The contract lists there the two global
schemes plus OAuth, which this SDK does not offer, and for an operation with its own
security the generator adds a required `$security` first argument: every published
`account->publicApiV1AccountShow()` call would break and ask again for the key the
client already holds. Without it the operation uses the global security, as before.

One operation keeps its own, `crmGetOAuthCredentialContext`: it only accepts an OAuth
token, so its method takes it as an argument. Because of it the generator also writes
`src/Hooks/OAuth2Scope.php`. Remove the overlay if the SDK ever offers OAuth.

### Overlay: usage examples

`.speakeasy/overlays/usage-examples.yaml` chooses the operations shown in
`USAGE.md` and in the *SDK Example Usage* section of the README; without it the
generator shows a random one. `USAGE.md` is regenerated whole, so an example
written there by hand is lost: add the operation to the overlay. The rest of the
README, outside the generated sections, is hand-written and stays.

### Manual layer for field presence and extra headers

Every optional property of a generated request model carries `SkipWhenNull`, so
an unassigned field and a field assigned `null` both travel omitted. Where the
API treats `null` as "clear", use `Custom\Request\RequestOverrides::run()`
(`clear:` paths, `headers:`). Once Speakeasy emits a tri-state, remove it and
turn the incomplete test in `Tests/Custom/Request/PresenceWireTest.php` into a
real assertion.

### Notes on regenerated files

- **`composer.json`** is regenerated, and a hand edit does not survive it. Since
  Speakeasy 1.814.4 the generated dev dependencies pin `laravel/pint` 1.32.3, which
  requires PHP 8.3, so the SDK requires PHP 8.3. Speakeasy writes `"php": ">=8.2"`
  from its template and appends the `php: '>=8.3'` of
  `php.additionalDependencies.require` in `gen.yaml`, so `require` carries the key
  twice. Composer keeps the last value (`>=8.3`) and `composer validate` only warns
  about the duplicate. Check both lines after every run. The CI and local Docker
  commands run on PHP 8.3.
- **`phpunit.xml`** is regenerated to point its test suite at `./Tests`. The
  hand-written tests live in `Tests/` (capitalised) precisely so the regenerated
  config keeps finding them. Test generation is disabled
  (`generation.tests.generateTests: false` in `gen.yaml`).
- **`gen.yaml`** uses `versioningStrategy: manual` so the version is controlled
  explicitly (set `php.version`), instead of auto-bumping on every spec change.

---

## Document-template contract: regenerated

The regeneration that `0.8.0` left pending ran on 2026-11-04 from the pin above,
with the four overlays of `workflow.yaml`. Nothing under `src/` outside
`src/Custom/` was hand-edited. Until it ran, every Spec sync run failed: it
regenerated `src/` and the tests of `Tests/Custom/`, written against the `0.8.0`
generation, broke on the new signatures and response models.

### Regenerating a pin (maintainer with the Speakeasy key)

```bash
# 0. The pin, unchanged.
sha256sum spec/openapi.json
# 42b1c9c815400456801fe957a8b571118b7bce62d33a37398e95cbc6faa84e1a

# 1. Public methods of the generated layer BEFORE (src/*.php: neither src/Custom nor src/Hooks).
grep -o 'public function publicApi[A-Za-z0-9]*' src/*.php \
  | sed -E 's#^src/([A-Za-z0-9]+)\.php:public function #\1::#' | LC_ALL=C sort > /tmp/methods-before.txt
wc -l < /tmp/methods-before.txt      # 736

# 2. Set the release version in .speakeasy/gen.yaml (php.version) BEFORE
#    generating: the generator writes it into SDKConfiguration and the User-Agent.

# 3. Regenerate (workflow.yaml applies the four overlays in order).
SPEAKEASY_API_KEY="…" speakeasy run --target all --auto-yes --skip-testing
sha256sum spec/openapi.json          # must be unchanged by the generator

# 4. Public methods AFTER, and the diff.
grep -o 'public function publicApi[A-Za-z0-9]*' src/*.php \
  | sed -E 's#^src/([A-Za-z0-9]+)\.php:public function #\1::#' | LC_ALL=C sort > /tmp/methods-after.txt
diff /tmp/methods-before.txt /tmp/methods-after.txt

# 5. Dependencies and gates (PHP 8.3, see the note on composer.json).
composer update && composer dump-autoload -o
composer test
composer stan
vendor/bin/phpstan analyse src/Custom --level=8 --memory-limit=2g --no-progress
vendor/bin/phpstan analyse examples/document-templates.php --level=8 --memory-limit=2g --no-progress
vendor/bin/pint --test src/Custom Tests examples
git diff --stat -- src/Custom Tests examples   # manual layer untouched
```

Against the `0.8.0` generation, the diff of step 4 on 2026-11-04 was **84 added
lines and no removed line** (652 → 736 methods):

- the 50 document-template operations of the table below, each with the class of
  its group (`PdfTemplates`, `PdfCommercialIdentities`, `PdfTemplatePreviews`,
  `PdfArtifacts`, `AdministrativeRevisions`, `Invoices`, `Quotes`, `Proformas`,
  `DeliveryNotes`, `Series`) and the expected name and call shape;
- the 12 seat offer redemption operations (`EmployeeSeatOfferRedemptions`,
  `GestoriaSeatOfferRedemptions`), no longer a *Known gap*;
- the 22 operations published after the pin of the document-template contract:
  `Packs` (8) and `Images` (3, `packs.images`), `Promotions` (6),
  `Products::publicApiV1ProductsBulkChannels`, `AdditionalNifSeats` (3) and
  `EmployeeSeats::publicApiV1EmployeeSeatsUpdate`.

A method in a future diff without its operation in the contract is an upstream
problem: fix the contract, never rename in the SDK.

### What the manual layer (`src/Custom/`, protected) offers

| File | Purpose |
| --- | --- |
| `Request/RequestOverrides.php`, `Request/RequestOverridesClient.php` | Per-call extra headers (`If-Match` where the operation declares none, such as `series.update`) and explicit JSON `null` on a generated method. |
| `Response/ResponseMeta.php` | Status, `ETag`, `Retry-After` and JSON body of any typed response (`->rawResponse`) or of an `APIException` (a status the operation does not declare). |
| `Request/RawRequest.php` | Calls any operation with a plain JSON body sent unchanged (or one newer than this release) through the SDK's own authenticated client: URL, `Accept`, `User-Agent`, `Factuarea-Version`, automatic `Idempotency-Key`, active `RequestOverrides`. The company `id` is one more path parameter (`/companies/{company}/…`). No retries; never throws on an HTTP status. |
| `Request/NoRetry.php` | `Options` that disable the generated `429`/`5xx` retries per call. FACe needs none: its two methods do not retry. |
| `FactuareaClient.php`, `Idempotency/*`, `Pagination/*`, `Version/*`, `Webhooks/*` | Unchanged. |

After any regeneration these files and `Tests/Custom/` must be untouched
(`git diff --stat -- src/Custom Tests` is empty apart from intended edits).

Presence is handled by `RequestOverrides::run(clear: [...])`, which names the
exact JSON paths sent as `null`, never guesses presence and lives in the
protected layer. A presence sentinel plus a normalizer rewriting every generated
request model would fork the generator output and be overwritten by the next
regeneration, and a second local runner would only duplicate `speakeasy run` with
the committed `workflow.yaml`.

### Document-template operations (50)

The last two columns are the typed method and its call shape, **verified against
the generated layer** on 2026-11-04 (all 50 match). The rules behind them: the
method is the camelCased `operationId`; parameters plus body above
`maxMethodParams: 4` make an `Operations\…Request` object, otherwise the
arguments are positional: required body first, then required parameters, then
optional ones, in spec order. `RawRequest` still reaches any of them with a
plain JSON body (see `examples/document-templates.php` and the README).

Their payloads have generated models. A commercial-identity revision carries
`logo_dark_asset_id`, `brand_image_dark_asset_id`, `dark_background_fallback`
(`silhouette` | `plate`) and `brand_size` (`small` | `medium` | `large`). `create`
and `publish_revision` accept them, and so does the unsaved identity of a
template preview. That unsaved identity also requires its six base keys, which
may be `null`: `commercial_name`, `logo_asset_id`, `brand_image_asset_id`,
`brand_mode`, `contact_email` and `contact_phone`. A brand holds no postal
address. A template's `branding.size` also accepts `inherit`, and
`sections.notes_mode` prints the document notes with `auto` and hides them with
`no` (`yes` is still accepted and behaves like `auto`).

| Operation | `operationId` | Expected typed method | Expected call shape |
| --- | --- | --- | --- |
| `GET /companies/{company}/delivery-notes/{delivery_note}/presentation` | `public-api.v1.delivery_notes.get_presentation` | `$sdk->deliveryNotes->publicApiV1DeliveryNotesGetPresentation` | ($company, $deliveryNote, ?$factuareaVersion) |
| `PATCH /companies/{company}/delivery-notes/{delivery_note}/presentation` | `public-api.v1.delivery_notes.assign_presentation` | `$sdk->deliveryNotes->publicApiV1DeliveryNotesAssignPresentation` | `Operations\PublicApiV1DeliveryNotesAssignPresentationRequest` |
| `GET /companies/{company}/delivery-notes/{delivery_note}/presentation-history` | `public-api.v1.delivery_notes.list_presentations` | `$sdk->deliveryNotes->publicApiV1DeliveryNotesListPresentations` | `Operations\PublicApiV1DeliveryNotesListPresentationsRequest` |
| `POST /companies/{company}/delivery-notes/{delivery_note}/presentation-revisions` | `public-api.v1.delivery_notes.revise_presentation` | `$sdk->deliveryNotes->publicApiV1DeliveryNotesRevisePresentation` | `Operations\PublicApiV1DeliveryNotesRevisePresentationRequest` |
| `GET /companies/{company}/invoices/{invoice}/administrative-revisions` | `public-api.v1.invoices.administrative_revisions.index` | `$sdk->invoices->administrativeRevisions->publicApiV1InvoicesAdministrativeRevisionsIndex` | ($company, $invoice, ?$factuareaVersion) |
| `POST /companies/{company}/invoices/{invoice}/administrative-revisions` | `public-api.v1.invoices.administrative_revisions.store` | `$sdk->invoices->administrativeRevisions->publicApiV1InvoicesAdministrativeRevisionsStore` | `Operations\PublicApiV1InvoicesAdministrativeRevisionsStoreRequest` |
| `GET /companies/{company}/invoices/{invoice}/presentation` | `public-api.v1.invoices.get_presentation` | `$sdk->invoices->publicApiV1InvoicesGetPresentation` | ($company, $invoice, ?$factuareaVersion) |
| `PATCH /companies/{company}/invoices/{invoice}/presentation` | `public-api.v1.invoices.assign_presentation` | `$sdk->invoices->publicApiV1InvoicesAssignPresentation` | `Operations\PublicApiV1InvoicesAssignPresentationRequest` |
| `GET /companies/{company}/invoices/{invoice}/presentation-history` | `public-api.v1.invoices.list_presentations` | `$sdk->invoices->publicApiV1InvoicesListPresentations` | `Operations\PublicApiV1InvoicesListPresentationsRequest` |
| `POST /companies/{company}/invoices/{invoice}/presentation-revisions` | `public-api.v1.invoices.revise_presentation` | `$sdk->invoices->publicApiV1InvoicesRevisePresentation` | `Operations\PublicApiV1InvoicesRevisePresentationRequest` |
| `POST /companies/{company}/pdf-artifacts` | `public-api.v1.pdf_artifacts.prepare` | `$sdk->pdfArtifacts->publicApiV1PdfArtifactsPrepare` | ($body, $company, $idempotencyKey, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-artifacts/{artifact}` | `public-api.v1.pdf_artifacts.show` | `$sdk->pdfArtifacts->publicApiV1PdfArtifactsShow` | ($company, $artifact, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-artifacts/{artifact}/download` | `public-api.v1.pdf_artifacts.download` | `$sdk->pdfArtifacts->publicApiV1PdfArtifactsDownload` | ($company, $artifact, ?$ifNoneMatch, ?$factuareaVersion) |
| `POST /companies/{company}/pdf-artifacts/{artifact}/render` | `public-api.v1.pdf_artifacts.render` | `$sdk->pdfArtifacts->publicApiV1PdfArtifactsRender` | `Operations\PublicApiV1PdfArtifactsRenderRequest` |
| `GET /companies/{company}/pdf-commercial-identities` | `public-api.v1.pdf_commercial_identities.list` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesList` | `Operations\PublicApiV1PdfCommercialIdentitiesListRequest` |
| `POST /companies/{company}/pdf-commercial-identities` | `public-api.v1.pdf_commercial_identities.create` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesCreate` | ($body, $company, ?$idempotencyKey, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-commercial-identities/{identity}` | `public-api.v1.pdf_commercial_identities.find` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesFind` | ($company, $identity, ?$factuareaVersion) |
| `PATCH /companies/{company}/pdf-commercial-identities/{identity}` | `public-api.v1.pdf_commercial_identities.update` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesUpdate` | `Operations\PublicApiV1PdfCommercialIdentitiesUpdateRequest` |
| `POST /companies/{company}/pdf-commercial-identities/{identity}/archive` | `public-api.v1.pdf_commercial_identities.archive` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesArchive` | `Operations\PublicApiV1PdfCommercialIdentitiesArchiveRequest` |
| `GET /companies/{company}/pdf-commercial-identities/{identity}/impact` | `public-api.v1.pdf_commercial_identities.impact` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesImpact` | ($company, $identity, $action, ?$factuareaVersion) |
| `POST /companies/{company}/pdf-commercial-identities/{identity}/restore` | `public-api.v1.pdf_commercial_identities.restore` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRestore` | `Operations\PublicApiV1PdfCommercialIdentitiesRestoreRequest` |
| `POST /companies/{company}/pdf-commercial-identities/{identity}/revisions` | `public-api.v1.pdf_commercial_identities.publish_revision` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesPublishRevision` | `Operations\PublicApiV1PdfCommercialIdentitiesPublishRevisionRequest` |
| `GET /companies/{company}/pdf-commercial-identities/{identity}/revisions/{revision}` | `public-api.v1.pdf_commercial_identities.revision` | `$sdk->pdfCommercialIdentities->publicApiV1PdfCommercialIdentitiesRevision` | ($company, $identity, $revision, ?$factuareaVersion) |
| `POST /companies/{company}/pdf-template-previews` | `public-api.v1.pdf_template_previews.create` | `$sdk->pdfTemplatePreviews->publicApiV1PdfTemplatePreviewsCreate` | ($body, $company, $idempotencyKey, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-templates` | `public-api.v1.pdf_templates.list` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesList` | `Operations\PublicApiV1PdfTemplatesListRequest` |
| `POST /companies/{company}/pdf-templates` | `public-api.v1.pdf_templates.create` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesCreate` | ($body, $company, ?$idempotencyKey, ?$factuareaVersion) |
| `POST /companies/{company}/pdf-templates/assets` | `public-api.v1.pdf_templates.asset_upload` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesAssetUpload` | ($body, $company, $idempotencyKey, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-templates/assets/{asset}` | `public-api.v1.pdf_templates.asset_get` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesAssetGet` | ($company, $asset, ?$factuareaVersion) |
| `GET /companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}` | `public-api.v1.pdf_templates.contact_default_get` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultGet` | `Operations\PublicApiV1PdfTemplatesContactDefaultGetRequest` |
| `PATCH /companies/{company}/pdf-templates/contact-defaults/{contact}/{document_type}/{purpose}` | `public-api.v1.pdf_templates.contact_default_set` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesContactDefaultSet` | `Operations\PublicApiV1PdfTemplatesContactDefaultSetRequest` |
| `GET /companies/{company}/pdf-templates/defaults` | `public-api.v1.pdf_templates.defaults_get` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsGet` | ($company, ?$factuareaVersion) |
| `PATCH /companies/{company}/pdf-templates/defaults` | `public-api.v1.pdf_templates.defaults_set` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesDefaultsSet` | `Operations\PublicApiV1PdfTemplatesDefaultsSetRequest` |
| `GET /companies/{company}/pdf-templates/{template}` | `public-api.v1.pdf_templates.find` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesFind` | ($company, $template, ?$factuareaVersion) |
| `PATCH /companies/{company}/pdf-templates/{template}` | `public-api.v1.pdf_templates.update` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesUpdate` | `Operations\PublicApiV1PdfTemplatesUpdateRequest` |
| `POST /companies/{company}/pdf-templates/{template}/archive` | `public-api.v1.pdf_templates.archive` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesArchive` | `Operations\PublicApiV1PdfTemplatesArchiveRequest` |
| `POST /companies/{company}/pdf-templates/{template}/duplicate` | `public-api.v1.pdf_templates.duplicate` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesDuplicate` | `Operations\PublicApiV1PdfTemplatesDuplicateRequest` |
| `GET /companies/{company}/pdf-templates/{template}/impact` | `public-api.v1.pdf_templates.impact` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesImpact` | ($company, $template, $action, ?$factuareaVersion) |
| `POST /companies/{company}/pdf-templates/{template}/restore` | `public-api.v1.pdf_templates.restore` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesRestore` | `Operations\PublicApiV1PdfTemplatesRestoreRequest` |
| `POST /companies/{company}/pdf-templates/{template}/revisions` | `public-api.v1.pdf_templates.publish_revision` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesPublishRevision` | `Operations\PublicApiV1PdfTemplatesPublishRevisionRequest` |
| `GET /companies/{company}/pdf-templates/{template}/revisions/{revision}` | `public-api.v1.pdf_templates.revision` | `$sdk->pdfTemplates->publicApiV1PdfTemplatesRevision` | ($company, $template, $revision, ?$factuareaVersion) |
| `GET /companies/{company}/proformas/{proforma}/presentation` | `public-api.v1.proformas.get_presentation` | `$sdk->proformas->publicApiV1ProformasGetPresentation` | ($company, $proforma, ?$factuareaVersion) |
| `PATCH /companies/{company}/proformas/{proforma}/presentation` | `public-api.v1.proformas.assign_presentation` | `$sdk->proformas->publicApiV1ProformasAssignPresentation` | `Operations\PublicApiV1ProformasAssignPresentationRequest` |
| `GET /companies/{company}/proformas/{proforma}/presentation-history` | `public-api.v1.proformas.list_presentations` | `$sdk->proformas->publicApiV1ProformasListPresentations` | `Operations\PublicApiV1ProformasListPresentationsRequest` |
| `POST /companies/{company}/proformas/{proforma}/presentation-revisions` | `public-api.v1.proformas.revise_presentation` | `$sdk->proformas->publicApiV1ProformasRevisePresentation` | `Operations\PublicApiV1ProformasRevisePresentationRequest` |
| `GET /companies/{company}/quotes/{quote}/presentation` | `public-api.v1.quotes.get_presentation` | `$sdk->quotes->publicApiV1QuotesGetPresentation` | ($company, $quote, ?$factuareaVersion) |
| `PATCH /companies/{company}/quotes/{quote}/presentation` | `public-api.v1.quotes.assign_presentation` | `$sdk->quotes->publicApiV1QuotesAssignPresentation` | `Operations\PublicApiV1QuotesAssignPresentationRequest` |
| `GET /companies/{company}/quotes/{quote}/presentation-history` | `public-api.v1.quotes.list_presentations` | `$sdk->quotes->publicApiV1QuotesListPresentations` | `Operations\PublicApiV1QuotesListPresentationsRequest` |
| `POST /companies/{company}/quotes/{quote}/presentation-revisions` | `public-api.v1.quotes.revise_presentation` | `$sdk->quotes->publicApiV1QuotesRevisePresentation` | `Operations\PublicApiV1QuotesRevisePresentationRequest` |
| `GET /companies/{company}/series/{series}/pdf-template` | `public-api.v1.series.get_pdf_template` | `$sdk->series->publicApiV1SeriesGetPdfTemplate` | ($company, $series, ?$factuareaVersion) |
| `PATCH /companies/{company}/series/{series}/pdf-template` | `public-api.v1.series.assign_pdf_template` | `$sdk->series->publicApiV1SeriesAssignPdfTemplate` | `Operations\PublicApiV1SeriesAssignPdfTemplateRequest` |

### Existing methods whose signature changed (15)

The contract adds a request body or a parameter to operations that already had a
typed method, which breaks positional callers (record it in the release notes).
Measured by comparing every `public function publicApi…(…)` of the `0.8.0`
generation with this one:

- **Positional → request object** (`Operations\…Request`), because the operation
  gains an optional request body: `Invoices::publicApiV1InvoicesIssue`,
  `InvoicesFaceSubmissions::publicApiV1InvoicesFaceSubmissionsSubmit` and the four
  `…Duplicate` methods of `Invoices`, `Quotes`, `Proformas` and `DeliveryNotes`.
- **Positional → request object**, because the operation gains the
  `If-None-Match` header: `Quotes::publicApiV1QuotesPdf`,
  `Proformas::publicApiV1ProformasPdf` and `DeliveryNotes::publicApiV1DeliveryNotesPdf`
  (`Invoices::publicApiV1InvoicesPdf` already took a request object, which gains
  `ifNoneMatch`).
- **Positional → request object**, because the operation gains query or header
  parameters published after the document-template pin:
  `Products::publicApiV1ProductsShow` (`ifNoneMatch`, `date`, `view`) and
  `EmployeeSeats::publicApiV1EmployeeSeatsPreview` (`contractedSeats`).
- **A new optional argument before `$factuareaVersion`**:
  `Invoices::publicApiV1InvoicesFacturae` (`?string $submissionId`),
  `TaxCatalog::publicApiV1TaxCatalogShow` (`?string $ifNoneMatch`, first argument),
  `Products::publicApiV1ProductsSearch` (`?string $date`) and
  `EmployeeSeats::publicApiV1EmployeeSeatsCancel`
  (`?Components\CancelEmployeeSeatAddonV1Request $body`).

No other method changes its signature. `Quotes::publicApiV1QuotesAccept` and
`Proformas::publicApiV1ProformasAccept` already take a request object: the pin
only adds two optional fields, `presentation_precondition` and
`expected_presentation_uuid` (the retained capture that was reviewed; if it is no
longer the current one the acceptance is refused with `409` and nothing is
written), to `Components\AcceptQuoteRequest` and `Components\AcceptProformaRequest`.

The request bodies of `issue`, `duplicate` and FACe `submit`, the `If-None-Match`
of the downloads and the tax catalog, and the `submission_id` of Facturae have
typed parameters: they no longer need `RawRequest` or `RequestOverrides`.

The 44 existing operations whose request body gained fields carry them in their
generated request models: the presentation preconditions
(`presentation_precondition(s)`, `expected_selection_version`,
`expected_source_token`, `expected_presentation_uuid`, …) of `send`, `issue`,
`duplicate`, `convert`, `sign`, the bulk actions and `quotes`/`proformas`
`accept`; `pdf_template_id` on documents and series; payment terms and recurring
presentation policies on `create`/`update`; the administrative centres, business
references, invoicing period and legal literals of `invoices.create`;
`dir3_proponent` of the customer profile; and the public link `publish` action.
To send one of them as an explicit `null` (for example
`expected_template_revision_id`, or `include_non_invoiced_charges` of
`quarterly.download_zip`), use `RequestOverrides::run(clear: [...])`: the
generated models omit `null`. The generated `pdf_link` method accepts both
`202` bodies of the contract (with and without `pdf_path`) in `->oneOf`.

### Statuses of the changed operations

- `202` JSON from the four `.../pdf` downloads (invoices, quotes, proformas,
  delivery notes) is a typed response: `bytes` is `null`,
  `->object->data->pdfOutputState` says where the render is (`prepared`,
  `queued`, `processing`) and `Retry-After` how long to wait
  (`ResponseMeta::fromResponse($response->rawResponse)->retryAfter`). The PDF is
  still rendering, or a failed render that can be retried was claimed again
  (`failed_render_claimed_again`).
- `200` from FACe submit is a typed response
  (`->twoHundredApplicationJsonObject`): the replay of an already accepted
  submission. A new one is a `201` (`->twoHundredAndOneApplicationJsonObject`).
- `428`, `409`, `410`, `412`, `422`, `500`, `502`, `503` on the changed operations
  raise `ErrorThrowable` when the operation declares them (`->container->error`
  and `->container->rawResponse`) and `APIException` otherwise (generic 4XX/5XX
  branch, read it with `ResponseMeta::fromException()`); the status and body are
  available in both. `idempotency_key_reused` is a
  `422`. Many document writes and downloads declare `409`
  `pdf_presentation_conflict` and `pdf_presentation_context_changed`: reread the
  presentation and retry with its current state. `invoices.create`,
  `invoices.issue`, `invoices.schedule` and `invoices.reschedule` declare `422`
  `invoice_due_date_not_last_instalment`: with instalments the invoice falls due
  on the last one, and issuing or scheduling it with another `due_on` (or none)
  is refused.
- `500` with `pdf_original_unavailable`, `pdf_original_corrupt` or
  `pdf_original_layout_unavailable` on the PDF operations (downloads, `pdf-link`,
  presentation revisions, previews, artifact `prepare`, `render` and `download`):
  the stored original cannot be served. `pdf_original_layout_unavailable` means
  the original is intact but this API version no longer serves its layout; it is
  a platform failure, so retrying does not help: contact support.
- `503 pdf_artifact_not_ready` with `Retry-After` on the four `.../pdf` downloads,
  `pdf-link`, previews, `prepare` and `render`: another request is still preparing
  the same PDF and nothing was created. The generated download methods retry it
  with their 5XX backoff; `RawRequest` never retries, so read
  `ResponseMeta::fromResponse($response)->retryAfter` and repeat the same request
  with the same `Idempotency-Key`.

### Overlays against the pin

`workflow.yaml` applies, in this order: `retry-status-code-casing.yaml`,
`product-options-namespace.yaml`, `drop-speakeasy-pagination.yaml`,
`face-no-retry.yaml`. Matched nodes in the pinned spec:

| Overlay | Target | Matches |
| --- | --- | --- |
| `retry-status-code-casing.yaml` | `$.paths[*][*].x-speakeasy-retries` (and its `statusCodes`) | 967 of 969 operations (the two FACe operations declare none) |
| `product-options-namespace.yaml` | `GET /companies/{company}/products/{product}/options` and `GET /companies/{company}/storefront/products/{product}/options` | 2 |
| `drop-speakeasy-pagination.yaml` | `$.paths[*][*].x-speakeasy-pagination` | 1 (`GET /companies/{company}/stores`) |
| `face-no-retry.yaml` | `x-speakeasy-retries` of the two FACe operations | 0 (the operations exist; the extension does not, see above) |

No new overlay was needed. The new groups are `pdfTemplates`,
`pdfCommercialIdentities`, `pdfTemplatePreviews`, `pdfArtifacts`, `packs`,
`promotions`, `additionalNifSeats`, the seat offer redemptions and the nested
`invoices.administrativeRevisions` and `packs.images`, which Speakeasy flattens
into `AdministrativeRevisions` and `Images` classes. None clashes with a short
name the generated classes import: PHP loads them and PHPStan passes. Check for
a clash after every regeneration that adds a group, as happened with
`products.options`.

### Changes already published by the API

The regeneration also picks up API changes that were already live in production
when `0.8.0` was generated. They are not part of the document-template contract:

- Connected Stripe accounts: `ConnectedAccount` gains `fee_expenses_enabled`,
  `fee_expenses_tax_treatment` and `fee_expenses_since` (always present in the
  response; the last two may be `null`), `UpdateConnectedAccountRequest` accepts
  them, and `connection_method` gains the value `platform`. Turning on
  `subscription_autoinvoicing_enabled` for a `platform` account is a `422`
  `parameter_invalid_value` with subcode
  `platform_account_subscriptions_owned_by_billing`.
- Payouts: `StripePayout.composition` gains `refunds_total`,
  `standalone_fee_total` and `other_total`, also in the `payout.reconciled` event.
- `PurchaseInvoice`: the descriptions of `total` and `taxes_total` cover
  self-assessed VAT.

The `ConnectionMethod` enum of `0.8.0` had no `platform` case, so `0.8.0` cannot
deserialize a connected account linked as `platform`; the regenerated enum can.
Every other change of the contract since the document-template pin (packs,
promotions, products on the web, `pack_group` on document lines, price list
filters, seat previews) is listed in the `[Unreleased]` entry of `CHANGELOG.md`.

### After the regeneration

State of the follow-ups on 2026-11-04:

- (a) Done for `issue`, the downloads and FACe: `examples/document-templates.php`
  and the README use their typed methods. Templates, presentations and
  artifacts keep `RawRequest` in the example, which stays as the escape hatch for
  bodies sent unchanged.
- (b) Done where the generation changed the behaviour:
  `Tests/Custom/Client/DocumentTemplateContractTest.php` measures `issue`, FACe,
  the downloads, `pdf_link` and the typed `202`/`503` through the generated
  methods, with the same wire assertions; the `RawRequest` flows stay.
- (c) Done: the two FACe methods carry no retry, and the docs no longer ask for
  `NoRetry` on them.
- (d) Pending: the incomplete test in `Tests/Custom/Request/PresenceWireTest.php`,
  until Speakeasy emits a tri-state.
- (e) Still applies: the generated enums are strict (`from()`; an unknown value
  fails as `PropertyMissingException`). FACe `status` is an enum (`prepared`,
  `transmission_uncertain`, `submitted`, `registered_rcf`, `accounted`, `paid`,
  `rejected`, `cancellation_requested`, `cancelled`, `error`), so a status added
  later breaks a deserialization until the SDK is regenerated.
- (f) Done in `0.9.0`: `php.version` set in `.speakeasy/gen.yaml`, the SDK
  regenerated so its version and the User-Agent report it, and the changelog
  entry released as `[0.9.0]`.

### Client flow coverage (CE01-CE25)

`Tests/Custom/Client/DocumentTemplateContractTest.php` covers, with a mocked
transport, the wire (method, path, query, headers, body, `null` versus omitted
versus `[]`), the `ETag`/`If-Match`/`If-None-Match` round trips, `Idempotency-Key`,
the `202`/`304`/`503`/`409`/`410`/`428` handling and the FACe single call for:
CE01-CE06, CE08, CE09, CE11, CE12, CE14-CE17, CE21-CE25 (the document-template
operations through `RawRequest`, the existing ones through their generated
methods). Not repeated, with the reason:

- CE02, CE07, CE10, CE13: server rules (brand fields, example/draft authority,
  line UUIDs, recurrence policies) over the same request shapes already measured
  (`RawRequest` sends the body unchanged; nothing in the SDK interprets it).
- CE18, CE19: public links and the Stripe return are browser URLs, not SDK
  operations; the SDK builds no URL of its own.
- CE20: `sign` keeps its generated model; its `forget` counterpart (CE21) is
  covered. Roles, tenants, privacy and quota outcomes (the 401/403/404 matrix per
  actor) are server behaviour: the SDK test only proves each status surfaces once.
- CE23 partial rows and CE25 paging by cursor: the SDK relays the headers and
  bytes; there is no client-side aggregation.

## ERP contract: regenerated (0.13.0)

The `0.13.0` pin (969 operations, see [The pinned spec](#the-pinned-spec)) was
regenerated locally with Speakeasy `1.813.0` (the version `workflow.lock` records;
generator `2.969.4`), with the four overlays of `workflow.yaml` in order:

```bash
speakeasy run --target all --auto-yes --skip-testing --pinned
```

- **Result:** 969 typed methods, one per operation. 52 root resource classes, 897
  component models and 682 operation models are added; 24 classes are replaced by
  renamed ones (the list is in the `0.13.0` entry of [`CHANGELOG.md`](../CHANGELOG.md)).
  `src/Custom/`, `Tests/` and `examples/` are untouched, and none of them
  references a class that disappeared.
- **Overlays:** no new one. The nested groups the ERP adds (`storefront.products.*`,
  `salesOrders.lines`, `stockTransfers.preparation`, `purchaseInvoices.match` and the
  others) flatten into root classes without clashing with a short name the
  generated classes import; the `Options` class of `products.options` is still
  avoided by `product-options-namespace.yaml`, which now also covers the storefront
  listing (check `src/Options.php` does not exist).
- **Files the generator no longer tracks.** The generator removes only the files
  its previous `gen.lock` tracked. After merging `main` into a branch, compare the
  tree with the new `gen.lock` and delete by hand what the contract stopped
  producing and nothing references (here `Components\Delivery` and
  `Components\Selection` of the PDF preview, renamed to `PdfPreviewFormDelivery`
  and `PdfPreviewFormSelection`).
- **Host PHP.** The `composer update` that the generator runs after writing the
  files stops when the host PHP itself is flagged by `roave/security-advisories`
  (`dev-latest` conflicts with the PHP versions that carry an open advisory).
  Running it with the platform requirement of `php` ignored resolves it; `vendor/`
  and `composer.lock` are not committed, so this changes nothing in the repository.

---

## Banking and treasury contract: regenerated (0.16.0)

The `0.16.0` pin (1168 operations, see [The pinned spec](#the-pinned-spec)) was
regenerated locally with Speakeasy `1.814.8` (generator `2.973.9`) and the six
overlays of `workflow.yaml` in order.

- **Result:** 1168 typed methods, one per operation: 146 added, none removed. 32
  resource classes (31 root properties and `bankLoans->installments`), 572
  component models and 486 operation models are added. No class or method is
  removed or renamed. `src/Custom/`, `src/Hooks/` and `examples/` are untouched.
  The only released constructor that changes is that of `AutomationRun` (see
  [`CHANGELOG.md`](../CHANGELOG.md)).
- **Nested groups:** `bankLoans.installments` flattens into `Installments`. No new
  group clashes with a short name the generated classes import, and
  `src/Options.php` still does not exist.
- **Replaced classes:** none, thanks to
  [the overlay of published names](#overlay-published-model-names). Without it the
  generator renames these:

| Published class, kept | Name without the overlay |
| --- | --- |
| `Components\BlockedReasonEnum` | `PurchaseOrderReceivingPlanBlockedReason` |
| `Components\Bucket` | `ErrorBucket` |
| `Components\ErrorCode` | `InvoiceWithCheckoutBlocksErrorCode` |
| `Components\Evidence` | `PurchaseScanExtractedFieldEvidence` |
| `Components\Row` | `BusinessContactImportPreviewRow` |
| `Components\Scenario` | `ScenarioEnum` |
| `Components\Skipped` | `ProductStockBulkUpdateResultSkipped` |
| `Components\StageEnum` | `StorefrontOrderTrackingShipmentStage` |
| `Operations\Type` | `PublicApiV1WarehousesListType` |
| `Components\ImportBusinessContactsV1RequestTargetRole` | `ImportBusinessContactsV1RequestTargetRoles` |
| `Components\PreviewBusinessContactImportV1RequestTargetRole` | `PreviewBusinessContactImportV1RequestTargetRoles` |

- **Overlays:** none new since `0.15.0`; `keep-published-model-names.yaml` and
  `append-new-arguments.yaml` grow. Matched nodes in this pin:

| Overlay | Matches |
| --- | --- |
| `retry-status-code-casing.yaml` | 1166 of 1168 operations (the two FACe operations declare no retries) |
| `product-options-namespace.yaml` | 2 |
| `drop-speakeasy-pagination.yaml` | 1 |
| `face-no-retry.yaml` | 0 |
| `keep-published-model-names.yaml` | 17 actions, one schema each |
| `append-new-arguments.yaml` | the two contact bodies, the `pending_supporting_document` filter and seven properties of the error details |

- **Files the generator does not track:** compared with the new `gen.lock`, the
  only leftovers are `Components\CreateChildApiKeyV1RequestScope`,
  `Components\Total`, `Operations\Meta` and their docs, untracked since `0.13.0`
  and left as they are.
- **Unstable output:** `CreatePdfTemplatePreviewRequest2` types its fields with the
  `…4` or the `…6` enums, and its class and its doc page change independently
  from one run to the next. Run again until both match the committed version.

### The form of the pin

The portal serves the document after parsing it in JavaScript, which moves
integer-like keys to ascending order. The generator keeps the order of the
document (`maintainOpenAPIOrder`), so pinning an export that lists `201` before
`200` swaps the `…Body1`/`…Body2` classes, and the next Spec sync swaps them
back. Write the pin from an export like this:

```bash
node -e 'const fs = require("node:fs"); fs.writeFileSync("spec/openapi.json", JSON.stringify(JSON.parse(fs.readFileSync(process.argv[1], "utf8")), null, 2) + "\n")' /path/to/export.json
```

### Generating without uploading

`speakeasy run` uploads the pinned document and the code samples to the
`registry` locations of `workflow.yaml`, plus a lint report and an API change
report. For a contract that is not published yet, generate in a throwaway copy:

1. Copy the repository, `.git` included, to a temporary directory.
2. In the copy's `.speakeasy/workflow.yaml`, remove both `registry` blocks and give
   `codeSamples` a local file, `output: code-samples.local.yaml` (the CLI requires
   one of the two).
3. Run it with the Speakeasy version recorded in `.speakeasy/gen.lock`:

   ```bash
   speakeasy run --target all --auto-yes --skip-testing \
     --minimal --skip-upload-spec --skip-compile --pinned
   ```

4. Bring the result back, deletions included, without `workflow.yaml`,
   `workflow.lock` or the code samples file.

`--skip-upload-spec` on its own only skips the document: the code samples and both
reports are still uploaded. The CLI still sends its usual telemetry, which holds no
copy of the document. An older CLI is not equivalent: `1.813.4` generates a runtime
that no longer retries connection errors.

### PHP 8.3 container

The host needs neither PHP nor Composer. Build the image once:

```bash
docker build -t factuarea-php-sdk-php83:local - <<'DOCKERFILE'
FROM php:8.3-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
DOCKERFILE
```

Then, from the repo root:

```bash
run() { docker run --rm -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD":/app -w /app factuarea-php-sdk-php83:local "$@"; }

run composer update
run ./vendor/bin/phpunit Tests/Custom/Client/BankingTreasuryContractTest.php
run ./vendor/bin/phpunit Tests/Custom/Client/BankingTreasuryWireTest.php
run composer test
run ./vendor/bin/phpstan analyse src --level=5 --memory-limit=2g --no-progress
run ./vendor/bin/phpstan analyse src/Custom --level=8 --memory-limit=2g --no-progress
run ./vendor/bin/phpstan analyse examples/document-templates.php --level=8 --memory-limit=2g --no-progress
run ./vendor/bin/pint --test src/Custom Tests examples
```

The compile step is skipped during generation, so also load every class under
`src/` (a short script calling `class_exists`, `enum_exists` and
`interface_exists` on each) to catch a name clash.

### Tests

- `Tests/Custom/Client/BankingTreasuryContractTest.php` pins by hand the banking
  and treasury resources and methods, the mandatory idempotency key of the
  irreversible operations, the filters and body fields and the new webhook events.
- `Tests/Custom/Client/BankingTreasuryWireTest.php` pins what travels on the wire:
  uploads, downloads, decimal amounts, explicit nulls and lists in uploads.
- `Tests/Custom/PurchaseScans/PurchaseScansUploadTest.php` decodes the whole
  pinned document, which no longer fits in 128 MB. It lifts `memory_limit` only
  while it reads it; `phpunit.xml` is regenerated, so a limit set there would be
  lost.

---

## CRM, expenses and prices contract: regenerated (0.17.0)

The `0.17.0` pin (1348 operations, see [The pinned spec](#the-pinned-spec)) was
regenerated locally with Speakeasy `1.814.8` (generator `2.973.9`) and the ten
overlays of `workflow.yaml` in order, [without uploading](#generating-without-uploading).

- **Result:** 1348 typed methods, one per operation: 180 added, none removed. 25
  resource classes, 992 component models and 722 operation models are added, and no
  class or method is removed or renamed. `src/Custom/` and `examples/` are untouched,
  and `src/Hooks/` gains `OAuth2Scope.php`.
- **Method names:** most CRM methods do not start with `publicApi`, because their
  `operationId` does not (`crmListOpportunities`, `getPipeline`). A count that greps
  `publicApi` misses 160 of them.
- **Nested groups:** `automations.stats` flattens into `Stats`, which clashes with
  no short name the generated classes import. `src/Options.php` still does not
  exist.
- **Operation security:** `GET /me` and the CRM now declare their own, and the
  generator adds a required `$security` argument to those methods. See
  [the overlay](#overlay-global-security).
- **Replaced classes:** none, thanks to the overlays. Without them the generator
  renames these:

| Published class, kept | Name without the overlay |
| --- | --- |
| `Components\ByRule` | `AutomationUsageByRule` |
| `Components\Interval` | `SeatOfferPackageLossInterval` |
| `Components\StageEnum` | `StorefrontOrderTrackingShipmentStage` |
| `Components\Window` | `ReturnWindow` |
| `Components\CustomerProfileOperationRegime`, `CustomerProfilePaymentMethod`, `SupplierProfileOperationRegime`, `SupplierProfilePaymentMethod` | the same with the prefix `CreateBusinessContactV1Request` |
| `Components\Coordinates`, `FinancialSummary`, `Sales`, `Purchases`, `LatestActivity`, `LatestActivityType` | the same with the prefix `BusinessContact` |
| `Components\BlockedReasonEnum`, `BlockerEnum`, `BoardStatus`, `Bucket`, `BySource`, `Category`, `Change`, `Counts`, `Coverage`, `DocumentType`, `ErrorCode`, `GroupEnum`, `History`, `ItemStatus`, `Member`, `PreviousStatus`, `Row`, `TargetKind` | the same with the name of the parent schema as prefix (`ErrorBucket`, `TaskCounts`…) |
| `Operations\Counts`, `EntityType`, `File`, `Mode`, `SortOrder`, `SourceType`, `Type` | the same with the name of the operation as prefix |

- **Arguments that move:** eleven signatures, listed in
  [`CHANGELOG.md`](../CHANGELOG.md). In all of them the contract makes a published
  value optional or nullable, or the method takes new filters, which always go
  before `$options`.
- **Expenses:** the new arguments go at the end of `PurchaseInvoice`,
  `PurchaseInvoiceLine`, the bodies that create and update an expense, their lines
  and the filters of the list. Without the overlay the generator moves the published
  arguments of those seven constructors.
- **Overlays:** `global-security.yaml`, `declared-no-retry.yaml`,
  `time-zones-as-text.yaml` and `usage-examples.yaml` are new;
  `retry-status-code-casing.yaml` leaves the empty lists alone, and
  `keep-published-model-names.yaml` and `append-new-arguments.yaml` grow. All the
  actions added for this contract find their target. In a contract without these
  properties they do nothing, except the block that gives an imported row its
  welcome discount: remove it if that field ever disappears.
- **Models against the contract:** the 1398 examples of successful responses in the
  pin are read by the generated models.
- **Tests:** `Tests/Custom/Client/SeatPricingAndDocumentOverageTest.php` pins how
  the new fields are read, the filters that travel and the calls the overlays keep
  working; `ExpenseActivitiesTest.php`, the activities, the deducted share of the VAT,
  the filters and the rejections; and `CrmBehaviourTest.php`, what the overlays give
  to the CRM: the credential, no retries, time zones as text and the published names.

---

## Fallback: openapi-generator

If Speakeasy is unavailable, the SDK can be regenerated with the open-source
[OpenAPI Generator](https://openapi-generator.tech/) `php` target. The output
shape differs (Guzzle-coupled, less idiomatic), so this is an emergency path; the
hand-written `src/Custom/` layer is generator-independent and keeps working.

1. Generate into a scratch directory (Docker, no host install required):

   ```bash
   docker run --rm -v "$PWD":/local openapitools/openapi-generator-cli generate \
     -i /local/spec/openapi.json \
     -g php \
     -o /local/.openapi-generator-out \
     --additional-properties=invokerPackage=Factuarea\\Sdk,packageName=factuarea/factuarea-php,composerVendorName=factuarea,composerPackageName=factuarea-php,variableNamingConvention=camelCase
   ```

2. Review the generated client surface and reconcile method names against the
   [SDK method naming contract](sdks/) (`operationId → method`). OpenAPI
   Generator names methods differently from Speakeasy, so consumers' call sites
   would change — treat a generator switch as a **major** SemVer bump and
   document it in `CHANGELOG.md`.

3. Keep `src/Custom/` intact and re-point its imports if the generated namespace
   for `Security`, hooks or the client builder changes. The custom helpers depend
   only on:
   - PSR-7 `RequestInterface` / `ResponseInterface` (idempotency client, page iterator),
   - PHP's `hash_hmac` / `hash_equals` (webhook verifier),
   so most of the runtime survives a generator change untouched. Only
   `src/Custom/FactuareaClient.php` (which references the generated builder and
   `Security`) needs adjusting.

4. Run `composer test`, `composer stan -- src --level=5` and `composer stan -- src/Custom --level=8` before publishing. The generated `phpstan.neon` declares no level, so a bare `composer stan` stops with «No rules detected»; CI passes the level on the command line.

Because the spec carries vendor-neutral metadata (`x-speakeasy-*` are ignored by
other generators; pagination/retry semantics are also implemented in
`src/Custom/`), the SDK remains regenerable by any OpenAPI generator.

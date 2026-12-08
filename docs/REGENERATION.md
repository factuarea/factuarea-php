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

`spec/openapi.json` is a copy of the Factuarea public OpenAPI document (OpenAPI
3.1) published at `https://docs.factuarea.com/api/openapi`, with no `x-codeSamples`
(docs-only snippets) and pretty-printed, the way the Spec sync workflow pins it. The
`0.14.0` pin is the contract of TicketBAI and the LROE of Batuz, copied byte for
byte from `backend/api.json` of the private repository, which is the document the
portal publishes with that release. It is committed so the SDK is reproducible from
this repo alone.

| Pin | Value |
| --- | --- |
| Operations | **1028** over **823** paths: 943 operations under `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root |
| SHA-256 of the file | `4e9fe52723a7222b50ba0e8d2a08154db1ff01bf6d2672feeea7beb5705df236` |
| Canonical SHA-256 (keys sorted recursively, `x-codeSamples` dropped, compact JSON; the procedure of `scripts/spec-sync.mjs` in `factuarea-node`) | `9841959961590cfaa761d827303b97bbe0e2ae958256996ce7c41d5655ca01e8` |

`src/` is generated from this pin (Speakeasy `1.813.4`, generator `2.969.7`):
**1028 typed methods, one per operation**, the 12 seat offer redemption operations
included. Against the 969-operation contract of `0.13.0` it adds **59 operations**
and removes none: the 42 of TicketBAI and the LROE of Batuz (`ticketbai`, `lroe` and
`invoices->publicApiV1InvoicesTicketbaiGet`) and 17 the contract already carried
and the SDK did not have (contact logos, public link regeneration, the XML
downloads of VeriFactu and the remissions of NO VERI*FACTU records in response to
a requirement); see the
[TicketBAI and LROE contract](#ticketbai-and-lroe-contract-regenerated-0140)
section and [`CHANGELOG.md`](../CHANGELOG.md). The `0.13.0` pin added **218
operations** and removed none: sales orders, purchase orders, warehouses and stock,
goods receipts, stock transfers, reservations, returns, carriers and shipments, the
storefront API with its publishable keys, the 20 bulk import operations of the
four importable families, the matching of purchase invoices and the conversion of
quotes and proformas into sales orders.
The history of the earlier pins, in short: the `0.9.0` pin added the 50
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
regenerates `src/`, `docs/`, `composer.json`, `phpunit.xml`, etc. Then:

```bash
# Resolve dependencies on PHP 8.2 so dev deps stay 8.2-compatible (see note).
composer update
composer test
composer stan -- src --level=5
composer stan -- src/Custom --level=8
```

### Overlay: drop `x-speakeasy-pagination`

`.speakeasy/overlays/drop-speakeasy-pagination.yaml` removes the
`x-speakeasy-pagination` extension from every operation before generation. The
public spec declares it only on the e-commerce store listings, and the Speakeasy
PHP generator turns it into a `next()` closure that re-calls the request
constructor with the raw parameter name (`starting_after: $nextCursor`) while
the generated request model exposes it camelCased (`$startingAfter`); PHPStan
then fails the generation with *Unknown parameter $starting_after* (Spec Sync
run of 2026-09-09). Every other cursor-paginated listing of this SDK carries no
extension and is iterated by the hand-written page iterator in `src/Custom/`,
which already follows `next_cursor`, so dropping the extension makes the store
listings behave like the rest. Remove the overlay (and its `overlays:` entry in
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

This is an upstream Speakeasy runtime bug; if a future Speakeasy release makes the
regex case-insensitive, remove the overlay and its `overlays:` entry in
`.speakeasy/workflow.yaml`.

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
disables the status-code retries per call (the generated code ignores a per-call
`Options::setRetryConfig()`: its `else` branch rebuilds the default backoff, so
only `retryCodes` is honoured).

### Manual layer for field presence and extra headers

Every optional property of a generated request model carries `SkipWhenNull`, so
an unassigned field and a field assigned `null` both travel omitted. Where the
API treats `null` as "clear", use `Custom\Request\RequestOverrides::run()`
(`clear:` paths, `headers:`). Once Speakeasy emits a tri-state, remove it and
turn the incomplete test in `Tests/Custom/Request/PresenceWireTest.php` into a
real assertion.

### Notes on regenerated files

- **`composer.json`** is regenerated. Dev dependencies (`phpunit/phpunit`) allow
  PHPUnit 11/12/13; resolving on a **PHP 8.2** runtime naturally selects PHPUnit
  11 (8.2-compatible). The CI and local Docker commands run on PHP 8.2 for this
  reason — no hand-edit of `composer.json` is needed.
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

# 5. Dependencies and gates (PHP 8.2, see the note on composer.json).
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
| `retry-status-code-casing.yaml` | `$.paths[*][*].x-speakeasy-retries` (and its `statusCodes`) | 1026 of 1028 operations (the two FACe operations declare none) |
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

## TicketBAI and LROE contract: regenerated (0.14.0)

The `0.14.0` pin (1028 operations, see [The pinned spec](#the-pinned-spec)) was
regenerated locally with Speakeasy `1.813.4` (the version `workflow.lock` records;
generator `2.969.7`), with the four overlays of `workflow.yaml` in order. The CLI
ran with the session of the maintainer's machine (workspace `factuarea/factuarea`);
no key was typed, written or logged:

```bash
speakeasy run --target all --auto-yes --skip-testing
```

- **Result:** 1028 typed methods, one per operation: the camelCased `operationId` of
  every operation of the pin is one public method, and no method exists without its
  operation (measured with the `grep` of step 1 and 4 above, and by comparing the
  `operationId` list of the spec with the method names). 59 methods are added and
  none disappears: the 19 of `ticketbai`, the 22 of `lroe`,
  `invoices->publicApiV1InvoicesTicketbaiGet` and the 17 the contract already
  carried. 16 resource classes are new (`Ticketbai`, `TicketbaiRecords`,
  `TicketbaiSettings`, `TicketbaiChain`, `Authorization`, `Corrections`, `Lroe`,
  `Profile`, `Chapters`, `Epigraphs`, `Entries`, `Submissions`, `Reconciliations`,
  `CashReceiptsProposals`, `Logo`, `RequirementRemissions`), 728 component models
  and 179 operation models are added, and nine classes are replaced by renamed ones
  (the list is in the `0.14.0` entry of [`CHANGELOG.md`](../CHANGELOG.md)).
  `src/Custom/` and `examples/` are untouched, and none of them references a class
  that disappeared; `Tests/` changes only where a test needed the new pin (below).
- **Nested groups and name resolution.** The generator flattens nested groups into
  root classes and, when two groups end in the same word, prefixes the parent.
  `ticketbai.records` and `ticketbai.settings` collide with `verifactu.records` and
  `verifactu.settings`, so the four are `TicketbaiRecords`, `TicketbaiSettings`,
  `VerifactuRecords` and `VerifactuSettings`: the generic `Records` and `Settings`
  of `0.13.0` are gone, `$sdk->verifactu->records` and `$sdk->verifactu->settings`
  keep their names and their methods. Six component models and one operation model
  with a generic name (`Activity`, `Counts`, `DocumentType`, `PurchaseKind`,
  `RecordType`, `Summary`, `Operations\SourceType`) were prefixed with their parent
  for the same reason: the LROE and the requirement remissions bring inline models
  of the same short name (`…Activity`, `…Counts`, `…PurchaseKind`, `…RecordType`,
  `…SourceType`, `…Summary`). A caller that type-hints one of those classes has to
  adapt: they are in *Changed — breaking* of the changelog.
- **Overlays:** no new one. No new group ends in `options` (the clash with
  `Utils\Options` that `product-options-namespace.yaml` avoids): `src/Options.php`
  does not exist, and all 8,009 classes under `src/` load through the autoloader
  (`class_exists`/`enum_exists` on every file). Check this again after every
  regeneration that adds a group.
- **One class whose numbering is not stable.** The body of
  `pdfTemplatePreviews->publicApiV1PdfTemplatePreviewsCreate` is a `oneOf` of seven
  members that the generator folds into the classes `CreatePdfTemplatePreviewRequest1`,
  `…12`, `…13`, `…2`, `…14` and `…A4`, and which source `…Request2` stands for changes
  between documents whose structure is identical: three exports of this change gave
  `PdfPreviewPresentationRevisionSource` with the enums `…6` (the first and the last
  one), then `PdfPreviewPersistedDraftSource` with the enums `…4` as in `0.13.0` (the
  one in between, whose only difference with the first was prose). The pin committed
  is the last export, so the class is **re-pointed with respect to `0.13.0`** and the
  changelog says so; if a later export flips it back, the entry has to go. Compare
  that class with the previous tag after every regeneration (`0.10.0` and `0.12.0`
  re-pointed it too). It cannot be pinned from this repo: the file is generated.
- **Typed `changes` of a correction.** `CreateTicketBaiCorrectionV1Request::$changes`
  is `Components\Changes` (the generator's name for the closed object of the
  contract, with the 13 keys a record can change and typed lists for `recipients`,
  `lines` and `breakdownDetails`). A `subsanacion_anulacion` sends none.
- **Files the generator does not track.** `Components\CreateChildApiKeyV1RequestScope`,
  `Components\Total` and `Operations\Meta` are in `src/` and `docs/Models/` but in no
  `gen.lock` (they were already untracked by the `0.13.0` generation): nothing
  references them and this regeneration left them as they were.
- **PHP 8.2 without a host PHP.** The maintainer's machine has no `php` or
  `composer`; the dependencies are resolved and the gates run in a PHP 8.2 container
  (the CI resolves on 8.2, 8.3 and 8.4; 8.2 selects the PHPUnit 11 that the three
  support):

  ```bash
  docker build -t factuarea-php-sdk-php82 - <<'EOF'
  FROM php:8.2-cli
  RUN apt-get update && apt-get install -y --no-install-recommends git unzip libzip-dev \
      && docker-php-ext-install zip && rm -rf /var/lib/apt/lists/*
  COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
  EOF
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 composer update
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 composer test
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 \
    ./vendor/bin/phpstan analyse src --level=5 --memory-limit=2g --no-progress
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 \
    ./vendor/bin/phpstan analyse src/Custom --level=8 --memory-limit=2g --no-progress
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 \
    ./vendor/bin/phpstan analyse examples/document-templates.php --level=8 --memory-limit=2g --no-progress
  docker run --rm -v "$PWD":/app -w /app factuarea-php-sdk-php82 \
    ./vendor/bin/pint --test src/Custom Tests examples
  ```

  `composer stan` alone reports *No rules detected* because `phpstan.neon` is
  generated without a level: pass `--level` as above, which is how the CI runs it.
- **A test that read the whole spec.** `PurchaseScansUploadTest` decodes
  `spec/openapi.json` to take one example from it. Decoded as an array the 34 MB
  document peaks at 122 MB (114 MB with the `0.13.0` pin), which exceeds PHP's default
  128 MB `memory_limit` once PHPUnit holds its own memory, so the test lifts the limit
  only while it reads the example and puts it back. If the pin grows again, the
  fix is the same, not a bigger `memory_limit` in `phpunit.xml` (which Speakeasy
  regenerates).
- **New test.** `Tests/Custom/Client/TicketbaiLroeContractTest.php` fixes by hand the
  42 methods of `ticketbai` and `lroe` and the 17 the contract already carried (class
  reached by each property chain and method name), and sends the calls whose request
  has something to get wrong: the typed `changes` object of a correction, the
  multipart body of the authorization, the `DELETE` with its reason in the query, the
  `Idempotency-Key` of the irreversible operations (and, by reflection, that it is
  required, not optional, on `lroe->entries->…Exclude` and
  `lroe->cashReceiptsProposals->…Accept`) and the `202` that queues a job.
  Verbs and paths of the rest come from the pin and are measured by the method count.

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

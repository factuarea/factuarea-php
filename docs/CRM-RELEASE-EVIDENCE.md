# CRM release evidence (PHP SDK)

Closes task 3.1 of `crm-php-sdk-delivery` as far as it can be closed without the
Speakeasy key. Nothing is published. Status: **document in place, generated layer
pending regeneration** (publication phase, CI with `SPEAKEASY_API_KEY`).

| Item | Value |
|---|---|
| Base commit (`main` of this repo) | `b65b394532` |
| Branch | `feat/epic-crm-axis-sync` (local, not pushed) |
| Phase commit | the one that adds this file: `git log -1 --format=%H -- docs/CRM-RELEASE-EVIDENCE.md` |
| Frozen document | `spec/openapi.json`, copied from `backend/api.json` of the main repo, indented to 2 |
| Canonical digest | `fda57836698a6175dfa37d24aa0f8535e63b2ba0a1c9394f883a5ccf54c18af5` (`canonicalize` of `factuarea-node/scripts/spec-sync.mjs`: no `x-codeSamples`, sorted keys, compact JSON, sha256). Equal to `evidence/export/openapi-final.sha256` of `crm-developer-surfaces-sync`. |
| Operations in the document | 1144 over 944 paths, of which 408 CRM (32 of the 33 capabilities contribute a `v1` operation; `customer-portal` is excluded by design) |
| Package version | `0.9.0` in `.speakeasy/gen.lock` (`releaseVersion`); `composer.json` carries no `version`. The next version is set by the publication phase. |
| Speakeasy | `gen.lock` pins `speakeasyVersion 1.806.0`, `generationVersion 2.956.1`; `workflow.yaml` uses `latest` with four overlays |

## Sandbox install test

Run on 2026-11-15 on PHP 8.4.24 / Composer 2.8.9 from an empty directory outside
the repo, with a `path` repository (`symlink: false`) pointing at this worktree and
`require: factuarea/factuarea-php:*@dev`:

- `composer install` resolved 20 packages and generated the autoloader.
- `class_exists('Factuarea\Sdk\Factuarea')` returned true.
- This install carries the SDK of `main` (no CRM yet): the CRM layer is not part of
  it until the regeneration below. Repeat this test after regenerating.

## Local checks before regeneration

- `Tests/Custom` and `Tests/Workflows`: 134 tests, 395 assertions, OK (1 incomplete,
  already in `main`).
- `Tests/Crm/CrmGeneratedHttpTest.php` (new): 6 tests, RED by design. They fail with
  "SDK has no generated group `crm…`" until the CRM layer exists. They read the 408
  operations from `spec/openapi.json`, so no CRM method name is hand-written.
- `tools/list-public-methods.php` writes the public methods by reflection;
  `method-names-before.txt` was taken from the `main` layer (748 methods).

## Recipe (publication phase, CI)

```
cd <repo root, branch feat/epic-crm-axis-sync>
php tools/list-public-methods.php > /tmp/before.txt                       # already captured as evidence
SPEAKEASY_API_KEY=… speakeasy run --target all --auto-yes --skip-testing
composer update && php tools/list-public-methods.php > /tmp/after.txt
diff /tmp/before.txt /tmp/after.txt                                       # only additions of CRM operations
speakeasy run --target all --auto-yes --skip-testing && git status --short # second run: no diff
composer test && composer stan
```

Then repeat the sandbox install test above, fill in the phase commit and the version
here, and publish only with its own authorization.

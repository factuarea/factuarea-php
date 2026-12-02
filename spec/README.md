# OpenAPI spec (pinned)

`openapi.json` is a copy of the Factuarea public OpenAPI document, **pinned** to
commit `a01bacfd1d` of the private `factuarea` repository (the merge of the ERP
release into `develop`; `php artisan public-api:export-spec --api=public-api`),
copied byte for byte.

- OpenAPI **3.1.2**, **969** operations over **774** paths (884 operations under
  `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root).
  SHA-256 `a98bde4ca6f0655ac5881f9001486aa22561a0770818997e9416f3a7a6430ee4`.
- Canonical fingerprint
  `48bc6beea682ea62900693aa13aef0569ab5e9e359d6642854ae39b741ed6c37` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace).
- `src/` is the generation of this pin: **969 typed methods, one per operation**,
  the 12 seat offer redemption operations included. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

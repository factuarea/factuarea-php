# OpenAPI spec (pinned)

`openapi.json` is a copy of the Factuarea public OpenAPI document, **pinned** to
the contract of the private `factuarea` repository that adds TicketBAI and the
LROE of Batuz (`php artisan public-api:export-spec --api=public-api`; not
released yet), copied byte for byte from `backend/api.json`.

- OpenAPI **3.1.2**, **1028** operations over **823** paths (943 operations under
  `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root).
  SHA-256 `4e9fe52723a7222b50ba0e8d2a08154db1ff01bf6d2672feeea7beb5705df236`.
- Canonical fingerprint
  `9841959961590cfaa761d827303b97bbe0e2ae958256996ce7c41d5655ca01e8` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace; the
  procedure of `scripts/spec-sync.mjs` in `factuarea-node`).
- `src/` is the generation of this pin: **1028 typed methods, one per operation**,
  the 12 seat offer redemption operations included. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

# OpenAPI spec (pinned)

`openapi.json` is a copy of the Factuarea public OpenAPI document published at
`https://docs.factuarea.com/api/openapi` on 2026-12-19 (production `v1.18.48`),
pretty-printed and without `x-codeSamples`, the way the Spec sync workflow pins it.

- OpenAPI **3.1.2**, **1022** operations over **815** paths (937 operations under
  `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root).
  SHA-256 `60a0cbcc542d0d897db233915b004e2c2619ef71ad262136d55722dfcfdc8c77`.
- Canonical fingerprint
  `af90e4a07d3402cf677df11c50fd54c46d779a8ce5cc7422fd0e57e4a9fc33e0` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace).
- `src/` is the generation of this pin: **1022 typed methods, one per operation**. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

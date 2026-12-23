# OpenAPI spec (pinned)

`openapi.json` is a copy of the Factuarea public OpenAPI document published at
`https://docs.factuarea.com/api/openapi` on 2026-12-23,
pretty-printed and without `x-codeSamples`, the way the Spec sync workflow pins it.

- OpenAPI **3.1.2**, **1022** operations over **815** paths (937 operations under
  `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root).
  SHA-256 `181ccf8164d3bca17c7562c3f944b03df4a4874f84e3d1ca4ec1ac9e77b8046b`.
- Canonical fingerprint
  `10e489175514db4805fd8b89bd1248d0a7660534ba41f23bec57de6815cd4a38` (keys sorted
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

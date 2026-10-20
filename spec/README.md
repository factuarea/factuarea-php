# OpenAPI spec (pinned)

`openapi.json` is a copy of the Factuarea public OpenAPI document, **pinned** to
commit `02f9cf1388` of the `feat/epic-erp-omnichannel` branch of the private
`factuarea` repository (the frozen contract, `backend/api.json`).

- OpenAPI **3.1.0**, **851** operations over **687** paths (839 generated; the 12 seat offer redemption operations use the JSON Schema `not` keyword, which the generator does not support).
- Canonical fingerprint `8b60f85a1ce019af80c1d577cff7cbea37ee09c1c5565f6a383c890631e8fbf1` (keys sorted recursively, `x-codeSamples` dropped, serialised without whitespace).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

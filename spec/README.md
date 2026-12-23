# OpenAPI spec (pinned)

`openapi.json` is the final contract of banking and treasury of the Factuarea
public API, in the form the documentation portal serves it at
`https://docs.factuarea.com/api/openapi`: pretty-printed, without `x-codeSamples`
and with integer-like keys in ascending order, the way the Spec sync workflow pins
it. Until the portal publishes it, that URL serves the previous contract.

- OpenAPI **3.1.2**, **1168** operations over **924** paths (1083 operations under
  `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root).
  SHA-256 `6fa5b4aea3090ccb89f9e1e05ba84998251f090e90a8712569ba98529ce206f6`.
- Canonical fingerprint
  `b2e1882ee6f8a8e4e7ddc9b6c52d8d0872dba167a3f382438e5ec13c0c2b2f16` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace).
- `src/` is the generation of this pin: **1168 typed methods, one per operation**. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

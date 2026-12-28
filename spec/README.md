# OpenAPI spec (pinned)

`openapi.json` is the contract of the Factuarea public API with the documents
above the plan limit and the seat prices by tier, in the form the documentation
portal serves it at
`https://docs.factuarea.com/api/openapi`: pretty-printed, without `x-codeSamples`
and with integer-like keys in ascending order, the way the Spec sync workflow pins
it. Until the portal publishes it, that URL serves the previous contract.

- OpenAPI **3.1.2**, **1170** operations over **926** paths (1084 operations under
  `/companies/{company}`, 75 under `/accounts/{account}`, 11 at the root).
  SHA-256 `f677bc214b139d800cc63dbb36ae5ea0a6663498170abb350a4002bec6232ed4`.
- Canonical fingerprint
  `cdf1fd9447259df92e2c69b2ff1110a51d74381ef36a728f5d085d484c169374` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace).
- `src/` is the generation of this pin: **1170 typed methods, one per operation**. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

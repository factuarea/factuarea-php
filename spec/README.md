# OpenAPI spec (pinned)

`openapi.json` is the contract of the Factuarea public API with the documents
above the plan limit and the seat prices by tier, in the form the documentation
portal serves it at
`https://docs.factuarea.com/api/openapi`: pretty-printed, without `x-codeSamples`
and with integer-like keys in ascending order, the way the Spec sync workflow pins
it. Until the portal publishes it, that URL serves the previous contract.

- OpenAPI **3.1.2**, **1170** operations over **926** paths (1084 operations under
  `/companies/{company}`, 75 under `/accounts/{account}`, 11 at the root).
  SHA-256 `2978c92b236f185a130a2bf56c4f9bd0411ab234103c128766538c6cf861bd02`.
- Canonical fingerprint
  `6efb16cd7b656c65a24f827cc43e6b7697c8d848082b2cd851880da2cc5d684b` (keys sorted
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

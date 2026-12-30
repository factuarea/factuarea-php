# OpenAPI spec (pinned)

`openapi.json` is the contract of the Factuarea public API that production serves on
2026-12-30 (`https://api.factuarea.com/v1/openapi.json`), in the form the
documentation portal uses at `https://docs.factuarea.com/api/openapi`:
pretty-printed, without `x-codeSamples` and with integer-like keys in ascending
order, the way the Spec sync workflow pins it. Until the portal publishes it, that
URL serves a contract without the documents above the plan limit and the prices by
tier.

- OpenAPI **3.1.2**, **1348** operations over **1079** paths (1262 operations under
  `/companies/{company}`, 75 under `/accounts/{account}`, 11 at the root).
  SHA-256 `d433e3efc5a8f2f767cf6c273a82628fa6ac1e25ec71e45952ba2326f796a409`.
- Canonical fingerprint
  `45e32dd3808b471def5623c3b2bf6d7af5aedbf02146af645feab8bd4d194582` (keys sorted
  recursively, `x-codeSamples` dropped, serialised without whitespace).
- `src/` is the generation of this pin: **1348 typed methods, one per operation**. See
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).
- Committed here so the SDK is fully reproducible from this repository alone.
- The SDK is generated from this file. To move to a newer API version, replace
  this file with the new pinned document and follow
  [`../docs/REGENERATION.md`](../docs/REGENERATION.md).

Do not hand-edit this file. Generation-time adjustments are expressed as
overlays in [`../.speakeasy/overlays/`](../.speakeasy/overlays/), which keep the
pinned source byte-stable.

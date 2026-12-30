# Versioning

The Factuarea PHP SDK follows [Semantic Versioning](https://semver.org/) and
pins the API version it was generated against. This document explains the two
version numbers in play and how they map to each other (design D6).

---

## Two versions

| Version                 | What it is                                                                 | Format       |
| ----------------------- | ------------------------------------------------------------------------- | ------------ |
| **SDK version**         | The Composer/Packagist version of `factuarea/factuarea-php`               | SemVer `x.y.z` |
| **`Factuarea-Version`** | The date-based API version this SDK release targets (Stripe-style header) | `YYYY-MM-DD` |

The API is served at a flat `/v1` plus an optional `Factuarea-Version` request
header. **Every SDK release pins one `Factuarea-Version` and sends it on every
request** (`src/Custom/Version/FactuareaVersionHook.php`). This means the API's
behaviour is frozen for an integrator until they upgrade the SDK — upgrading is
explicit and opt-in, never a surprise from a server-side change.

The current default is **`2026-10-01`** — the API version whose contract the
generated models describe, exposed as `FactuareaVersionHook::DEFAULT_VERSION`.
The pinned value must be one of the versions the API accepts: an unknown one is
rejected with 400 `unsupported_api_version`. Releases up to `0.4.1` pinned
`2026-06-04`, which the API never accepted.

### Request versions newer than the pin

The API accepts `2026-06-01`, `2026-09-01`, `2026-10-01` and `2026-11-01` as
request versions. The newest one, `2026-11-01`, changes one observable value:
the `paused` status of an online store. A request sent with an earlier version
reads a paused store as `active`; a request sent with `2026-11-01` reads it as
`paused` (`Components\StoreStatus::Paused`). The SDK's default pin
(`FactuareaVersionHook::DEFAULT_VERSION`, `2026-10-01`) does not change with
this release. To read the `paused` status, set `Factuarea-Version: 2026-11-01`
on the client or on the call, as described below.

### Overriding the pinned version

A caller can send a different `Factuarea-Version` (e.g. to try a newer API
behaviour without upgrading the SDK). The hook never overwrites an explicit
header, so any per-call or per-client header you set wins.

---

## SemVer rules for the SDK

| Bump      | When                                                                                                                  |
| --------- | ------------------------------------------------------------------------------------------------------------------- |
| **major** | A breaking change to the SDK's public surface (renamed/removed method, changed signature), **or** a bump of the default `Factuarea-Version` that changes observable behaviour. |
| **minor** | New operations / resources / features that are backwards compatible.                                                 |
| **patch** | Bug fixes, doc fixes, dependency bumps with no surface change.                                                       |

`1.0.0` is reserved for the **API's GA event** (no fixed date). Until then the
SDK stays on `0.x`, which signals that the surface may still change.

**While the SDK is in `0.x`, a breaking change is released as a `minor`, not a
major.** Spending the major on a routine withdrawal would make the GA
indistinguishable from it. What a breaking release owes its readers instead is
the [`CHANGELOG.md`](../CHANGELOG.md) entry naming, for every operation removed
or renamed, its concrete replacement.

---

## `Factuarea-Version` ↔ SDK-version mapping

| SDK version | `Factuarea-Version` | Notes                          |
| ----------- | ------------------- | ------------------------------ |
| `0.1.0`     | `2026-06-04`        | Initial pre-GA release.        |
| `0.2.0`     | `2026-06-04`        | Spec sync: +183/−4 operations. |
| `0.4.1`     | `2026-06-04`        | Reviewed scanner contract and Expenses/Invoices documentation. |
| `0.5.0`     | `2026-10-01`        | Tasks and projects: +81 operations (80 of Tasks, Projects, Task labels, Task timers, Users, Notifications and Agenda, plus `invoices.issue`). |
| `0.6.0`     | `2026-10-01`        | Unattended checkout, VeriFactu representation and series update: +7 operations (contact imports, VeriFactu representation, blocked-record retry, `series.update`). |
| `0.7.0`     | `2026-10-01`        | Transport control document (DeCA), Stripe charge rules and employee batches: +41 operations in the spec, 29 generated (17 of Transport documents, 6 of Stripe charge rules and non-invoiced charges, 6 of Employee batches; the 12 seat offer redemption operations are not generated). |
| `0.8.0`     | `2026-10-01`        | Company axis: every company resource under `/v1/companies/{company}/…`; +57/−5 operations, 652 generated (the 12 seat offer redemption operations are not generated). |
| `0.9.0`     | `2026-10-01`        | Document templates, packs, promotions, products on the web and account seats: +72/−0 operations, all 736 generated (the 12 seat offer redemption operations included). |
| `0.10.0`    | `2026-10-01`        | Legacy client events retired and contact types aligned with the contract: +0/−0 operations, all 736 generated; 19 generated classes removed and 4 renamed. |
| `0.11.0`    | `2026-10-01`        | Rectification chain of an invoice (`superseded_by`, `credited_amount`, `inherited_paid_amount`) and the exemption cause of the Stripe charge rules: +0/−0 operations, all 736 generated; 2 classes added, none removed, 1 request class of the PDF template preview re-pointed. |
| `0.12.0`    | `2026-10-01`        | Investment goods, expense category management, the Modelo 130 filing mark, the VAT registers and the Stripe auto-invoicing settings for customers outside Spain: +15/−0 operations, all 751 generated; 3 resource classes and 98 model classes added, none removed, 2 renamed, 1 request class of the PDF template preview re-pointed back. |
| `0.13.0`    | `2026-10-01`        | Orders, stock, purchasing, returns, carriers and storefront (the ERP release): +218/−0 operations, 969 over 774 paths, all 969 generated; 52 resource classes and 1,579 model classes added, 24 classes replaced by renamed ones, 42 webhook events and 33 API key scopes added. |
| `0.14.0`    | `2026-10-01`        | Self-billing, purchase receipts and the VeriFactu XML: +53/−0 operations, 1022 over 815 paths, all 1022 generated; 8 resource classes and 326 model classes added, 5 enums renamed, 6 webhook events and 2 API key scopes added; PHP 8.3 minimum. |
| `0.15.0`    | `2026-10-01`        | Contact imports send every role and contacts can confirm a shared tax ID: +0/−0 operations, 1022 over 815 paths, all 1022 generated; no class added or removed and no released argument moves. |
| `0.16.0`    | `2026-10-01`        | Banking and treasury: +146/−0 operations, 1168 over 924 paths, all 1168 generated; 32 resource classes and 1,058 model classes added, none removed or renamed, 43 webhook events and 17 API key scopes added; the constructor of `AutomationRun` changes. |
| `0.17.0`    | `2026-10-01`        | CRM, activities and deducted VAT of an expense, documents above the plan limit, seat prices by tier, the welcome discount of managed accounts and the automation statistics: +180/−0 operations, 1348 over 1079 paths, all 1348 generated; 25 resource classes and 1,714 model classes added, none removed or renamed, 21 webhook events, 1 account webhook event and 79 API key scopes added and 3 test events withdrawn; `clientId` and the contact `name` become optional and move in four request constructors. |

When a new spec is pinned (see [`SPEC_SYNC.md`](SPEC_SYNC.md)):

1. Bump `php.version` in `.speakeasy/gen.yaml`.
2. If the API's `Factuarea-Version` advanced, update
   `FactuareaVersionHook::DEFAULT_VERSION` and decide the SemVer bump by whether
   the new version changes observable behaviour (breaking) or only adds surface
   — which in `0.x` is a `minor` either way, with the behaviour change called out
   in the changelog.
3. Add a row to this table and a section to [`CHANGELOG.md`](../CHANGELOG.md).
4. Tag `vX.Y.Z`; the [release workflow](../.github/workflows/release.yml) verifies
   the tag matches `gen.yaml` before publishing.

# NotActionableCode

Stable code of why a `to_resolve` line cannot be ordered: no active offer, several preferred offers, an offer whose unit or price cannot be read, an offer whose supplier is not a contact, or a VAT rate that cannot be resolved. `null` when the line can be ordered. `not_actionable_reason` carries the same reason in Spanish.


## Values

| Name                | Value               |
| ------------------- | ------------------- |
| `NoActiveOffer`     | no_active_offer     |
| `AmbiguousOffers`   | ambiguous_offers    |
| `UnreadableOffer`   | unreadable_offer    |
| `NoSupplierContact` | no_supplier_contact |
| `TaxRateUnresolved` | tax_rate_unresolved |
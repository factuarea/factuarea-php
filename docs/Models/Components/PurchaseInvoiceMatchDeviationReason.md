# PurchaseInvoiceMatchDeviationReason

Typed reason. `price_*` compare against the agreed cost per base unit and `quantity_above` against what is still invoiceable (received minus what the other matched invoices already invoiced); `line_not_ordered` means the invoice brings an item the order does not contain. Invoicing LESS than what is invoiceable is not a deviation — the rest stays invoiceable for another invoice —, so `quantity_below` and `line_not_invoiced` are no longer produced and stay in the closed set only for matches settled before.


## Values

| Name              | Value             |
| ----------------- | ----------------- |
| `PriceAbove`      | price_above       |
| `PriceBelow`      | price_below       |
| `QuantityAbove`   | quantity_above    |
| `QuantityBelow`   | quantity_below    |
| `LineNotOrdered`  | line_not_ordered  |
| `LineNotInvoiced` | line_not_invoiced |
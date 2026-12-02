# CoversReturnedLines

How much of what is being returned this invoice contains, measured against the quantity that arrives (or, before the reception, the requested one): `all` when it holds every returned line, `some` when it holds part of them and `none` when it holds none. Refunding against an invoice that does not hold the goods, while another candidate does, is rejected with `corrective_target_invoice_not_covering`.


## Values

| Name   | Value  |
| ------ | ------ |
| `All`  | all    |
| `Some` | some   |
| `None` | none   |
# VeriFactuRecordChainScope

Chain the record belongs to: `company` (every record of a sales invoice) or `issuer` (a record of a SUPPLIER, generated when your company issues an invoice on the supplier's behalf; it chains on its own chain, never on the one of your company). The tax ID of the supplier is never published here.


## Values

| Name      | Value     |
| --------- | --------- |
| `Company` | company   |
| `Issuer`  | issuer    |
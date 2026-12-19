# BulkCreateInvoicesV1RequestOperationRegime

VAT operation regime of the invoice: `general`, `intracomunitaria`, `importacion_exportacion` or `isp` (reverse charge, art. 84.Uno.2 LIVA). Optional: when omitted or `null` it is derived from the lines (all lines exempt `E5` give `intracomunitaria`, all `E2` give `importacion_exportacion`, all lines with the reverse-charge tax `S2` give `isp`; otherwise `general`). A regime that requires zero VAT (`intracomunitaria`, `importacion_exportacion`, `isp`) is rejected with 422 `exemption_cause_contradicts_taxed_lines` when a line is taxed. A reverse-charge invoice (`isp`) never goes out with VAT: issuing it, creating it already issued or scheduling it while a line is taxed answers that same 422 (a draft saved by the web application can carry that combination until then), and the way out is to set those lines to 0 % or to change the regime to `general`. `intracomunitaria` is rejected with 422 `intracommunity_regime_outside_vat_territory` when the issuer is in the Canary Islands, Ceuta or Melilla or the lines carry IGIC or IPSI.


## Values

| Name                     | Value                    |
| ------------------------ | ------------------------ |
| `General`                | general                  |
| `Intracomunitaria`       | intracomunitaria         |
| `ImportacionExportacion` | importacion_exportacion  |
| `Isp`                    | isp                      |
# UpdateInvoiceRequestOperationRegime

VAT operation regime: `general`, `intracomunitaria`, `importacion_exportacion` or `isp`. Changing it outside draft returns 422 `invoice_not_editable_in_current_state`; `null` recomputes it from the final lines; omitted keeps it, except that replacing the lines of a draft whose regime is `general` or no longer fits recomputes it. A regime that requires zero VAT is rejected with 422 `exemption_cause_contradicts_taxed_lines` when a line is taxed. A reverse-charge invoice (`isp`) that still carries VAT on a line (a draft saved by the web application) cannot be issued or scheduled: the same 422 answers until its lines are at 0 % or its regime is `general`. `intracomunitaria` is rejected with 422 `intracommunity_regime_outside_vat_territory` from the Canary Islands, Ceuta, Melilla or with IGIC/IPSI.


## Values

| Name                     | Value                    |
| ------------------------ | ------------------------ |
| `General`                | general                  |
| `Intracomunitaria`       | intracomunitaria         |
| `ImportacionExportacion` | importacion_exportacion  |
| `Isp`                    | isp                      |
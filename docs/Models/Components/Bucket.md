# Bucket

Tax bucket of the advance invoice the 422 refers to, on `advance_invoice_not_deductible` (reason `bucket_not_found`), `advance_deduction_exceeds_pending` and `advance_deduction_makes_bucket_negative`: the combination of fiscal attributes that groups lines.


## Fields

| Field                                                       | Type                                                        | Required                                                    | Description                                                 |
| ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- |
| `vatRate`                                                   | *float*                                                     | :heavy_check_mark:                                          | VAT percentage of the bucket.                               |
| `surchargeRate`                                             | *float*                                                     | :heavy_check_mark:                                          | Equivalence surcharge percentage of the bucket.             |
| `retentionRate`                                             | *float*                                                     | :heavy_check_mark:                                          | IRPF withholding percentage of the bucket.                  |
| `regimeKey`                                                 | *string*                                                    | :heavy_check_mark:                                          | VeriFactu regime key of the bucket, or `null`.              |
| `exemptionReason`                                           | *string*                                                    | :heavy_check_mark:                                          | Exemption or non-subjection cause of the bucket, or `null`. |
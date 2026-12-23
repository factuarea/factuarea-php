# AnnulSelfBilledInvoiceRequest

Annul a self-billed invoice that is issued, accepted or rejected. IRREVERSIBLE, so an `Idempotency-Key` is required. `reason` is required (1 to 500 characters). The invoice keeps its number and is marked as annulled, and its expense is cancelled; if that expense has a bank payment in progress, the request is rejected with 422 `business_rule_violation` and subcode `expense_payment_in_progress`, and if its quarter has already been filed, with 422 `purchase_invoice_fiscal_period_filed`; nothing changes. Any other key is rejected with 400 `parameter_unknown`.


## Fields

| Field                                               | Type                                                | Required                                            | Description                                         |
| --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- | --------------------------------------------------- |
| `reason`                                            | *string*                                            | :heavy_check_mark:                                  | Reason for the annulment, from 1 to 500 characters. |
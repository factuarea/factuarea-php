# VoidPurchaseReceiptV1Request

Void an issued purchase receipt. IRREVERSIBLE, so an `Idempotency-Key` is required. `reason` is required (1 to 500 characters). The receipt keeps its number and is marked as voided, and its expense is cancelled; if the quarter of that expense has already been filed, the request is rejected with 422 `purchase_invoice_fiscal_period_filed` and nothing changes. Any other key is rejected with 400 `parameter_unknown`.


## Fields

| Field                                                                             | Type                                                                              | Required                                                                          | Description                                                                       |
| --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- | --------------------------------------------------------------------------------- |
| `reason`                                                                          | *string*                                                                          | :heavy_check_mark:                                                                | Reason for voiding the receipt, 1 to 500 characters. It is stored on the receipt. |
# IssuePurchaseReceiptV1Request

Issue a draft purchase receipt. IRREVERSIBLE, so an `Idempotency-Key` is required: issuing consumes the next number of the receipt series and creates the matching expense. `issue_date` is optional (`YYYY-MM-DD`, today or earlier) and defaults to today. The receipt must have at least one line, the identity of the seller checked (`identity_verified`) and the declaration that the seller is a private individual (`seller_declares_private`); otherwise it is rejected with 422 `seller_identity_not_verified` or `document_has_no_lines`. Any other key is rejected with 400 `parameter_unknown`.


## Fields

| Field                                                                      | Type                                                                       | Required                                                                   | Description                                                                |
| -------------------------------------------------------------------------- | -------------------------------------------------------------------------- | -------------------------------------------------------------------------- | -------------------------------------------------------------------------- |
| `issueDate`                                                                | [\DateTime](https://www.php.net/manual/en/class.datetime.php)              | :heavy_minus_sign:                                                         | Issue date as `YYYY-MM-DD`, today or earlier. When omitted, today is used. |
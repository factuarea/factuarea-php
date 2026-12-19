# RevokeSelfBillingAgreementRequest

Revoke an active self-billing agreement. IRREVERSIBLE, so an `Idempotency-Key` is required. `reason` is required (1 to 500 characters). No new invoice can be issued under the agreement afterwards, the invoices already issued do not change and the supplier can be given a new agreement. A revoked agreement returns 422 `invalid_status_transition`.


## Fields

| Field                                                | Type                                                 | Required                                             | Description                                          |
| ---------------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------- | ---------------------------------------------------- |
| `reason`                                             | *string*                                             | :heavy_check_mark:                                   | Reason for the revocation, from 1 to 500 characters. |
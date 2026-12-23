# RevokeSepaMandateRequest

Revoke a mandate. The body is optional: `reason` is free text of up to 255 characters. A revoked mandate can no longer be used in a batch. The operation is irreversible, so send an `Idempotency-Key` header; revoking a mandate that is already revoked answers 200 with the mandate and writes nothing.


## Fields

| Field                                                               | Type                                                                | Required                                                            | Description                                                         |
| ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- | ------------------------------------------------------------------- |
| `reason`                                                            | *?string*                                                           | :heavy_minus_sign:                                                  | Free-text reason of the revocation, up to 255 characters. Optional. |
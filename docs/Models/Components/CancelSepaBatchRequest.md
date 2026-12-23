# CancelSepaBatchRequest

Cancel a batch. The body is optional: `reason` is free text of up to 255 characters. The operation is irreversible, so send an `Idempotency-Key` header; its items are released so that their invoices or expenses can join another batch.


## Fields

| Field                                                                 | Type                                                                  | Required                                                              | Description                                                           |
| --------------------------------------------------------------------- | --------------------------------------------------------------------- | --------------------------------------------------------------------- | --------------------------------------------------------------------- |
| `reason`                                                              | *?string*                                                             | :heavy_minus_sign:                                                    | Free text reason of the cancellation, up to 255 characters; optional. |
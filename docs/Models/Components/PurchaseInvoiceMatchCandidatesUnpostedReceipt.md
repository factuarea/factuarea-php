# PurchaseInvoiceMatchCandidatesUnpostedReceipt

The most recent goods receipt of the order that is not posted yet, or `null`. Its goods do not count until it is posted.


## Fields

| Field                                             | Type                                              | Required                                          | Description                                       |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `id`                                              | *string*                                          | :heavy_check_mark:                                | Opaque identifier (UUID v7) of the goods receipt. |
| `number`                                          | *string*                                          | :heavy_check_mark:                                | Number of the goods receipt.                      |
# PurchaseOrderActivityInvoice

`purchase_invoice.*`: the supplier invoice. Omitted when it cannot be named.


## Fields

| Field                                             | Type                                              | Required                                          | Description                                       |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `id`                                              | *string*                                          | :heavy_check_mark:                                | Public id (UUID v7).                              |
| `number`                                          | *string*                                          | :heavy_check_mark:                                | Number of the document; `null` while it has none. |
# PurchaseOrderActivityPurchaseOrder

`purchase_invoice.match_*`, `.linked_to_order` and `.unlinked_from_order`: the purchase order of the event (this one: the activity only carries the invoice events that happened with it). Omitted when it cannot be named.


## Fields

| Field                                             | Type                                              | Required                                          | Description                                       |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `id`                                              | *string*                                          | :heavy_check_mark:                                | Public id (UUID v7).                              |
| `number`                                          | *string*                                          | :heavy_check_mark:                                | Number of the document; `null` while it has none. |
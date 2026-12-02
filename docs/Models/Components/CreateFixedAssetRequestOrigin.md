# CreateFixedAssetRequestOrigin

Expense line the asset originates from. Optional: without it the asset is created on its own, and `amortizable_value` is required. A line can have only one asset (422 `fixed_asset_origin_line_taken`); an expense or line that does not exist in your company is rejected with 422 `fixed_asset_origin_invalid`.


## Fields

| Field                                                                                           | Type                                                                                            | Required                                                                                        | Description                                                                                     |
| ----------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------- |
| `purchaseInvoiceId`                                                                             | *?string*                                                                                       | :heavy_minus_sign:                                                                              | Identifier (UUID v7) of the expense, from your company. Sent together with `origin.line_index`. |
| `lineIndex`                                                                                     | *?int*                                                                                          | :heavy_minus_sign:                                                                              | Zero-based position of the line in the expense ("line 1 of 3" is `0`), from 0 to 65535.         |
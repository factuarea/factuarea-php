# PurchaseReceiptSellerIdDocument

Identity document of the seller. Every member is `null` until the document is known. Webhook payloads carry the number masked, keeping only its last four characters.


## Fields

| Field                                                                                        | Type                                                                                         | Required                                                                                     | Description                                                                                  |
| -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- | -------------------------------------------------------------------------------------------- |
| `type`                                                                                       | [Components\PurchaseReceiptSellerType](../../Models/Components/PurchaseReceiptSellerType.md) | :heavy_check_mark:                                                                           | Document type. For `dni` and `nie` the control letter is checked.                            |
| `number`                                                                                     | *string*                                                                                     | :heavy_check_mark:                                                                           | Document number, uppercase and without spaces.                                               |
| `country`                                                                                    | *string*                                                                                     | :heavy_check_mark:                                                                           | ISO 3166-1 alpha-2 country that issued the document (`ES` for `dni` and `nie`).              |
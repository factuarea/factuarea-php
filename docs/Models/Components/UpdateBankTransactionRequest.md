# UpdateBankTransactionRequest


## Fields

| Field                                                                                     | Type                                                                                      | Required                                                                                  | Description                                                                               |
| ----------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------- |
| `notes`                                                                                   | *?string*                                                                                 | :heavy_minus_sign:                                                                        | Free note of the movement, up to 2,000 characters; null or empty clears the previous one. |
| `tags`                                                                                    | array<*string*>                                                                           | :heavy_minus_sign:                                                                        | Tags of the movement (up to 30); an empty list clears the previous ones.                  |
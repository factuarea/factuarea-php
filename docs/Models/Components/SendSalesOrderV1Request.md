# SendSalesOrderV1Request

Send the confirmation of a sales order to its buyer by email, with the printable document attached. `to` is the list of recipient addresses, `cc` and `bcc` are optional lists, `subject` (up to 200 characters) and `body` (up to 5000) override the defaults of the template. Every list validates its entries as email addresses, and none of them is checked against your contacts: sending the document to an address that is not on file is a legitimate case. NO language field is accepted — the language of the message is sealed from the issuing company, so the same document always leaves in the same language whatever the caller asks. The answer is 202 with an acknowledgement that the email was accepted and QUEUED, never that it was delivered. When `to` is omitted the order falls back to the email of its buyer; an order with no buyer email and no `to` is rejected with 422 and the missing parameter named. Up to 10 distinct addresses in total across `to`, `cc` and `bcc`, ignoring letter case and counting the recipient taken from the document when `to` is omitted. Above that the request is rejected with 422 `too_many_recipients` and nothing is sent.


## Fields

| Field               | Type                | Required            | Description         |
| ------------------- | ------------------- | ------------------- | ------------------- |
| `to`                | array<*string*>     | :heavy_minus_sign:  | N/A                 |
| `cc`                | array<*string*>     | :heavy_minus_sign:  | N/A                 |
| `bcc`               | array<*string*>     | :heavy_minus_sign:  | N/A                 |
| `subject`           | *?string*           | :heavy_minus_sign:  | N/A                 |
| `body`              | *?string*           | :heavy_minus_sign:  | N/A                 |
| `includePublicLink` | *?bool*             | :heavy_minus_sign:  | N/A                 |
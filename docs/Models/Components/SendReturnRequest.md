# SendReturnRequest

Sending the sheet of a return by email.

Every field is optional. The body names who receives the sheet (`to`, `cc`,
`bcc`) and, if wanted, the subject and the text of the message. The sheet of
the return is attached to the email by the company's own mail circuit, and
the language of the message is the one of the issuing company: there is no
language field.

## `to` is a list, and it may be left out

When `to` is missing or empty, the recipient is taken from the return itself:
the buyer of the sales order the return comes from and, if that order has no
email, the email on the customer's record. If no address can be found by that
route, the request is refused as a missing `to` parameter, so the caller knows
exactly what to add. The address is never stored: only the fact that the
sheet was sent, and to how many recipients, is recorded.

## What this body does not settle

Whether the return can be sent at this point is not decided here. A return
that is still requested, or that was rejected, is refused with the business
rule violation `return_not_sendable`, and that refusal takes precedence over a
missing recipient. Sending does not change the state of the return.

## Idempotency key

Sending an email cannot be taken back, so this operation belongs to the email
sending family and asks for an `Idempotency-Key` header. Send a unique key per
operation and repeat exactly the same key when you retry, so an answer lost on
the wire never becomes a second email. The header is demanded by the
admission chain before the body is validated, so this class declares no rule
for it.


## Fields

| Field              | Type               | Required           | Description        |
| ------------------ | ------------------ | ------------------ | ------------------ |
| `to`               | array<*string*>    | :heavy_minus_sign: | N/A                |
| `cc`               | array<*string*>    | :heavy_minus_sign: | N/A                |
| `bcc`              | array<*string*>    | :heavy_minus_sign: | N/A                |
| `subject`          | *?string*          | :heavy_minus_sign: | N/A                |
| `message`          | *?string*          | :heavy_minus_sign: | N/A                |
# RejectReturnRequest

Rejecting a return.

The body carries the reason for the rejection, `rejection_reason`, and — only
when that reason is a manual decision — a free note, `rejection_note`.

## The reason belongs to a closed catalog of three values

`window_expired` and `exceeds_delivered` are the two rejections the platform
decides on its own: the first when the return window of the company has
already closed, the second when what is asked back is more than what the
origin document delivered. `manual_decision` is the merchant turning the
return down.

The three are accepted here on purpose. A rejection decided by a policy and a
rejection decided by a person are then recorded in the same vocabulary, so
rejected returns can be counted by cause without reading any free text.
Anything outside the catalog is refused naming the field.

## The note is admitted ONLY with the manual decision

The two automatic reasons already carry their own explanation — the window
that applied and its closing date, or the quantity still returnable — and
writing a second one over them would publish two accounts of the same fact
with no way to tell which of them governs. The manual decision is the
opposite case: there is no automatic text, and without the note nobody can
reconstruct afterwards why the return was turned down. A blank note is read
as no note at all, never as an error.

## `notify_buyer`

Optional. When true, the customer receives an email with the reason of the
rejection (never the internal note). It defaults to FALSE on this API: a
missing or `null` value sends nothing. Only a return that was requested or
authorized can notify.

## What this body does not settle

Whether the return can be rejected at this point is not decided here. A
return whose goods have already been received is refused as a business rule
violation, because the merchandise is in the warehouse and no operation of
this API takes it back out. Repeating that check in the form would give two
copies of the same state machine, and the second copy is the one that falls
behind.

## Idempotency key

Rejecting is declared irreversible — a rejected return is a terminal state
and nothing moves after it — so this operation asks for an idempotency key
header whenever the policy of the credential in use requires one. Send a
unique key per operation and repeat exactly the same key when you retry, so
an answer lost on the wire never becomes a second rejection.


## Fields

| Field                                                                                                                                                                                                                                                                                                                    | Type                                                                                                                                                                                                                                                                                                                     | Required                                                                                                                                                                                                                                                                                                                 | Description                                                                                                                                                                                                                                                                                                              |
| ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------ |
| `rejectionReason`                                                                                                                                                                                                                                                                                                        | [Components\RejectReturnRequestRejectionReason](../../Models/Components/RejectReturnRequestRejectionReason.md)                                                                                                                                                                                                           | :heavy_check_mark:                                                                                                                                                                                                                                                                                                       | Why the return is turned down: `window_expired` (the period for returning it had passed), `exceeds_delivered` (it asks for more than was delivered) or `manual_decision` (somebody decided so). The first two are the two automatic reasons; only the third is a judgement call, and only the third admits a note.       |
| `rejectionNote`                                                                                                                                                                                                                                                                                                          | *?string*                                                                                                                                                                                                                                                                                                                | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                       | Free note explaining the rejection, up to 1000 characters. Admitted ONLY when the reason is `manual_decision`: with an automatic reason the note would explain something the reason already states, and it is rejected naming the field instead of being silently dropped. An empty note is the same as not sending one. |
| `notifyBuyer`                                                                                                                                                                                                                                                                                                            | *?bool*                                                                                                                                                                                                                                                                                                                  | :heavy_minus_sign:                                                                                                                                                                                                                                                                                                       | Whether the customer is emailed the reason of the rejection (never the note); defaults to false                                                                                                                                                                                                                          |
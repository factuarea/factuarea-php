# ApproveReturnRequest

Approving a return.

The body is optional and carries a single field, `send_sheet`. Neither the
series nor the date can be chosen: the numbering generator resolves the series
and the server clock sets the date.

## `send_sheet`

When true (the default), the customer is told that the return was authorized
and receives the return sheet attached. Send `false` to approve without
sending anything. A missing or `null` value counts as true, never as a request
to stay silent.

## Idempotency key

Approving is declared irreversible — the series number it consumes is never
released — so this operation asks for an idempotency key header whenever the
policy of the credential in use requires one. Send a unique key per operation
and repeat exactly the same key when you retry, so an answer lost on the wire
never spends a second number.


## Fields

| Field                                                                                                 | Type                                                                                                  | Required                                                                                              | Description                                                                                           |
| ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------- |
| `sendSheet`                                                                                           | *?bool*                                                                                               | :heavy_minus_sign:                                                                                    | Whether the customer is told about the authorization with the return sheet attached; defaults to true |
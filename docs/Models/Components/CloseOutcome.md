# CloseOutcome

Status the order would end in if it were closed now with something pending: `billed` when what was received is already fully matched, `received` otherwise. Only published while the order is `partially_received`; `null` in any other status.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Received` | received   |
| `Billed`   | billed     |
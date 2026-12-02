# ReorderSuggestionStatus

What the line needs: `to_order` (it can be ordered now), `already_on_order` (an OPEN order of the same supplier already covers it; accepting leaves it out) or `to_resolve` (it cannot be ordered until something is fixed, see `not_actionable_code`).


## Values

| Name             | Value            |
| ---------------- | ---------------- |
| `ToOrder`        | to_order         |
| `AlreadyOnOrder` | already_on_order |
| `ToResolve`      | to_resolve       |
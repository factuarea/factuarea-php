# StoreStatus

Store status. `active` while connected; `paused` while the merchant has paused it: its webhooks are acknowledged and ignored, reconciliation and the pushes to the store stop, and its links, warehouse mapping and settings are kept, so resuming recovers what was missed; `disconnected` after disconnecting. A paused store is published as `paused` from API version `2026-11-01` and as `active` with earlier versions.


## Values

| Name           | Value          |
| -------------- | -------------- |
| `Active`       | active         |
| `Paused`       | paused         |
| `Disconnected` | disconnected   |
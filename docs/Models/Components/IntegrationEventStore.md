# IntegrationEventStore

Store the event came from, as `{id, name}`, or `null` when the event is not from a store or the store was disconnected.


## Fields

| Field                                     | Type                                      | Required                                  | Description                               |
| ----------------------------------------- | ----------------------------------------- | ----------------------------------------- | ----------------------------------------- |
| `id`                                      | *string*                                  | :heavy_check_mark:                        | Opaque identifier (UUID v7) of the store. |
| `name`                                    | *string*                                  | :heavy_check_mark:                        | Name of the store.                        |
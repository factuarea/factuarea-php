# ConvertSalesOrderToDeliveryNotesRequest

Body of the batch serving of a sales order: one delivery note per warehouse,
all created together or none at all.

```json
{
  "groups": [
    {
      "warehouse_id": "0199aa00-0000-7000-8000-0000000000a1",
      "series_id": "0199aa00-0000-7000-8000-0000000000f1",
      "lines": { "0199aa00-0000-7000-8000-000000000001": "3.0000" }
    }
  ]
}
```

Each group becomes ONE delivery note shipped from its warehouse. `lines` maps
the public identifier of an order line to the quantity served from that
warehouse, so a single line can be split across groups. A line key that is
not a public identifier is rejected, never read as a list position.

Rules that need the order in front (a line of another order, a quantity above
what is pending, the same warehouse twice) are decided by the order and
rejected as business rule violations with `param` set to
`groups.N.lines.<line id>`, before any delivery note or number is created.
The operation is IRREVERSIBLE: it consumes one number per delivery note.


## Fields

| Field                                                                                                                                     | Type                                                                                                                                      | Required                                                                                                                                  | Description                                                                                                                               |
| ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------------------------------------- |
| `groups`                                                                                                                                  | array<[Components\ConvertSalesOrderToDeliveryNotesRequestGroup](../../Models/Components/ConvertSalesOrderToDeliveryNotesRequestGroup.md)> | :heavy_check_mark:                                                                                                                        | Serving groups, from 1 to 10. Each group creates one delivery note.                                                                       |
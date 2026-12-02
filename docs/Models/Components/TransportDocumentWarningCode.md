# TransportDocumentWarningCode

`incomplete_parties`: the carrier or shipper has no tax ID. `origin_missing`: the delivery note has no warehouse, so the shipment has no origin. `origin_not_supported` / `destination_not_supported`: the warehouse is archived, of type `transit` or outside Spain, so that address was left empty. `own_fleet_source`: the delivery note of the shipment is handed to one of your own-fleet carriers (`is_own_fleet`); carriage with your own vehicles does not need a DeCA, so its carrier was not proposed (`param` names the shipment, e.g. `shipments.1`).


## Values

| Name                      | Value                     |
| ------------------------- | ------------------------- |
| `IncompleteParties`       | incomplete_parties        |
| `OriginMissing`           | origin_missing            |
| `OriginNotSupported`      | origin_not_supported      |
| `DestinationNotSupported` | destination_not_supported |
| `OwnFleetSource`          | own_fleet_source          |
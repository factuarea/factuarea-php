# LastLocation

The last known location of the item in this warehouse: where the latest stock movement with a location left it or, failing that, where the latest posted goods receipt put it. It is a hint for picking, not a balance per location. Always present; `null` when no movement or receipt in this warehouse names a location.


## Fields

| Field                                                      | Type                                                       | Required                                                   | Description                                                |
| ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- | ---------------------------------------------------------- |
| `id`                                                       | *string*                                                   | :heavy_check_mark:                                         | Opaque identifier of the warehouse location.               |
| `code`                                                     | *string*                                                   | :heavy_check_mark:                                         | Short code of the location, as printed on the shelf label. |
| `name`                                                     | *string*                                                   | :heavy_check_mark:                                         | Name of the location.                                      |
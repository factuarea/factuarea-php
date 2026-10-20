# PickingListLineLocation

Location of the LAST stock movement of the item in the warehouse of the delivery note, as a hint of where to pick it from, or `null` when the delivery note has no warehouse or the item never moved with a location.


## Fields

| Field                 | Type                  | Required              | Description           |
| --------------------- | --------------------- | --------------------- | --------------------- |
| `code`                | *string*              | :heavy_check_mark:    | Code of the location. |
| `name`                | *string*              | :heavy_check_mark:    | Name of the location. |
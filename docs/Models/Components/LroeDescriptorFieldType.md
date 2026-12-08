# LroeDescriptorFieldType

Type of the field. A `decimal` travels as a string with a dot, a `date` as `YYYY-MM-DD`, a `document` as `{type, tax_id?, id_type?, country_code?, id?, name}`.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `String`   | string     |
| `Integer`  | integer    |
| `Decimal`  | decimal    |
| `Date`     | date       |
| `Boolean`  | boolean    |
| `Enum`     | enum       |
| `Document` | document   |
| `Group`    | group      |
| `List`     | list       |
| `Choice`   | choice     |
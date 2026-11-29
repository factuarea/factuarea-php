# PreviouslyAmortized

What was amortized before the asset entered Factuarea, or `null` when there is nothing. It is sent on write as `already_amortized_amount` and `already_amortized_until`.


## Fields

| Field                                                            | Type                                                             | Required                                                         | Description                                                      |
| ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- | ---------------------------------------------------------------- |
| `amount`                                                         | *string*                                                         | :heavy_check_mark:                                               | Amount already amortized, as a decimal string with two decimals. |
| `untilYear`                                                      | *int*                                                            | :heavy_check_mark:                                               | Year up to whose 31 December that amount reaches.                |
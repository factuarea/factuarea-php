# ConfirmSepaMandateB2bRequest

Record that the debtor confirmed a B2B mandate at their bank. `confirmed_on` is required: a real `YYYY-MM-DD` date that is not in the future. A B2B mandate cannot be collected until it is confirmed (422 `sepa_mandate_b2b_unconfirmed`); a Core mandate does not need it.


## Fields

| Field                                                                                                       | Type                                                                                                        | Required                                                                                                    | Description                                                                                                 |
| ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- | ----------------------------------------------------------------------------------------------------------- |
| `confirmedOn`                                                                                               | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                               | :heavy_check_mark:                                                                                          | Day the debtor confirmed the B2B mandate at their bank, a real `YYYY-MM-DD` date that is not in the future. |
# RecordSepaMandateEvidenceRequest

Record that a mandate was signed outside the signature link: `signed_on` (a real `YYYY-MM-DD` date, not in the future) and `signed_place` are required. The mandate becomes `active` with `evidence_kind` `recorded`. The signed document itself is uploaded from the web application, not through this operation: any other key, a `document` file among them, is rejected with 400 `parameter_unknown`.


## Fields

| Field                                                                           | Type                                                                            | Required                                                                        | Description                                                                     |
| ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- | ------------------------------------------------------------------------------- |
| `signedOn`                                                                      | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                   | :heavy_check_mark:                                                              | Day the mandate was signed, a real `YYYY-MM-DD` date that is not in the future. |
| `signedPlace`                                                                   | *string*                                                                        | :heavy_check_mark:                                                              | Place where the mandate was signed, 1 to 100 characters.                        |
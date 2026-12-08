# LastSubmission

The last submission, or `null` if there is none.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `recordId`                                                    | *string*                                                      | :heavy_check_mark:                                            | UUID v7 of the record.                                        |
| `invoiceNumber`                                               | *string*                                                      | :heavy_check_mark:                                            | Invoice number of the record.                                 |
| `status`                                                      | *string*                                                      | :heavy_check_mark:                                            | Status of the record.                                         |
| `submittedAt`                                                 | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | When it was submitted.                                        |
| `durationMs`                                                  | *int*                                                         | :heavy_check_mark:                                            | Duration of the last attempt in milliseconds, or `null`.      |
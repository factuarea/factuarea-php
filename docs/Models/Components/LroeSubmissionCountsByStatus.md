# LroeSubmissionCountsByStatus

Number of submissions of the company per state: the `counts_by_status` key of the envelope of `GET /v1/companies/{company}/lroe/submissions`, always with the six states (a state that has none is `0`). It counts every submission of the `model` and `fiscal_year` filters of the list, not only the ones of the page: `chapter`, `status` and `search` narrow the list but not these counts.


## Fields

| Field                                         | Type                                          | Required                                      | Description                                   | Example                                       |
| --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- | --------------------------------------------- |
| `prepared`                                    | *int*                                         | :heavy_check_mark:                            | Submissions in the state `prepared`.          | 0                                             |
| `sent`                                        | *int*                                         | :heavy_check_mark:                            | Submissions in the state `sent`.              | 0                                             |
| `correct`                                     | *int*                                         | :heavy_check_mark:                            | Submissions in the state `correct`.           | 3                                             |
| `partiallyCorrect`                            | *int*                                         | :heavy_check_mark:                            | Submissions in the state `partially_correct`. | 1                                             |
| `incorrect`                                   | *int*                                         | :heavy_check_mark:                            | Submissions in the state `incorrect`.         | 0                                             |
| `transportError`                              | *int*                                         | :heavy_check_mark:                            | Submissions in the state `transport_error`.   | 1                                             |
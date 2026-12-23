# PublicApiV1BankDetectionFindingsListSummary

Open findings of the company. Only with `include_summary=true`.


## Fields

| Field                                            | Type                                             | Required                                         | Description                                      |
| ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ | ------------------------------------------------ |
| `openTotal`                                      | *int*                                            | :heavy_check_mark:                               | Findings still to review.                        |
| `byKind`                                         | array<string, *int*>                             | :heavy_check_mark:                               | Open findings by kind (`{}` when there is none). |
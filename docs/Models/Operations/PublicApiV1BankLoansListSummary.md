# PublicApiV1BankLoansListSummary

Figures of all the loans of the company. Only with `include_summary=true`.


## Fields

| Field                                                              | Type                                                               | Required                                                           | Description                                                        |
| ------------------------------------------------------------------ | ------------------------------------------------------------------ | ------------------------------------------------------------------ | ------------------------------------------------------------------ |
| `activeCount`                                                      | *int*                                                              | :heavy_check_mark:                                                 | Active loans.                                                      |
| `outstandingPrincipal`                                             | *string*                                                           | :heavy_check_mark:                                                 | Outstanding principal of the active loans, as a decimal string.    |
| `nextMonth`                                                        | [Operations\NextMonth](../../Models/Operations/NextMonth.md)       | :heavy_check_mark:                                                 | Installments due in the next calendar month.                       |
| `nextCharge`                                                       | [Operations\NextCharge](../../Models/Operations/NextCharge.md)     | :heavy_check_mark:                                                 | The next installment to be charged; `null` when there is none.     |
| `interestYear`                                                     | [Operations\InterestYear](../../Models/Operations/InterestYear.md) | :heavy_check_mark:                                                 | Interest of the current year.                                      |
| `creditLines`                                                      | [Operations\CreditLines](../../Models/Operations/CreditLines.md)   | :heavy_check_mark:                                                 | Credit lines.                                                      |
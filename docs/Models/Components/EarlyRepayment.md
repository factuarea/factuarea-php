# EarlyRepayment

Simulation of an early repayment; `null` in the rest of the previews.


## Fields

| Field                                                       | Type                                                        | Required                                                    | Description                                                 |
| ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- | ----------------------------------------------------------- |
| `installmentNumber`                                         | *int*                                                       | :heavy_check_mark:                                          | Number of the installment the extra principal is paid with. |
| `extraPrincipal`                                            | *string*                                                    | :heavy_check_mark:                                          | Extra principal, as a decimal string.                       |
| `modes`                                                     | [Components\Modes](../../Models/Components/Modes.md)        | :heavy_check_mark:                                          | The two modes of recalculation.                             |
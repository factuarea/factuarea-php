# SplitBankTransactionRequest


## Fields

| Field                                                                                    | Type                                                                                     | Required                                                                                 | Description                                                                              |
| ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------- |
| `parts`                                                                                  | array<[Components\Part](../../Models/Components/Part.md)>                                | :heavy_check_mark:                                                                       | Parts the movement is split into, from 2 to 50; the new split replaces the previous one. |
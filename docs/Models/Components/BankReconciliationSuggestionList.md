# BankReconciliationSuggestionList

The open reconciliation suggestions of a bank movement, best first, under `data`. There is no cursor: `limit` caps the rows.


## Fields

| Field                                                                                                     | Type                                                                                                      | Required                                                                                                  | Description                                                                                               |
| --------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------- | --------------------------------------------------------------------------------------------------------- |
| `data`                                                                                                    | array<[Components\BankReconciliationSuggestion](../../Models/Components/BankReconciliationSuggestion.md)> | :heavy_check_mark:                                                                                        | Suggestions of the movement.                                                                              |
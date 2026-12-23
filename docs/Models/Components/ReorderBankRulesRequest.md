# ReorderBankRulesRequest

Replace the order of the bank rules. `rule_ids` lists EVERY rule of the company exactly once, in the new order: a list that misses a rule, repeats one or names a rule of another company answers 422 `bank_rule_invalid` on `rule_ids`.


## Fields

| Field                                                                                                                     | Type                                                                                                                      | Required                                                                                                                  | Description                                                                                                               |
| ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- | ------------------------------------------------------------------------------------------------------------------------- |
| `ruleIds`                                                                                                                 | array<*string*>                                                                                                           | :heavy_check_mark:                                                                                                        | Id of EVERY rule of the company, in the new order and with no repeats: from 1 up to the configured cap (1000 by default). |
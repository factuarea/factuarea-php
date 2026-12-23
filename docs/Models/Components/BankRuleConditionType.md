# BankRuleConditionType

Kind of condition: `description_contains` and `counterparty_contains` (text, case and accents ignored), `counterparty_iban_equals` (the IBAN of the counterparty), `amount_equals` (the amount of the movement, ignoring the sign), `amount_between` (a range of that amount), `direction_is` (`debit` or `credit`), `date_between` (a range of booking dates) or `account_is` (a treasury account of the company).


## Values

| Name                     | Value                    |
| ------------------------ | ------------------------ |
| `DescriptionContains`    | description_contains     |
| `CounterpartyContains`   | counterparty_contains    |
| `CounterpartyIbanEquals` | counterparty_iban_equals |
| `AmountEquals`           | amount_equals            |
| `AmountBetween`          | amount_between           |
| `DirectionIs`            | direction_is             |
| `DateBetween`            | date_between             |
| `AccountIs`              | account_is               |
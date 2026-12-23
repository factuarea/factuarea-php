# UpdateBankLoanInstallmentRequestKind

Kind of the installment: `regular` returns it to the normal French-method installment, `atypical` takes the `amount` you send (and derives the parts from it) and `grace` charges only interest. At least one key of the body is required.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Regular`  | regular    |
| `Atypical` | atypical   |
| `Grace`    | grace      |
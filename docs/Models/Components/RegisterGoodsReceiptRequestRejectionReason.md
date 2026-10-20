# RegisterGoodsReceiptRequestRejectionReason

Reason of the rejection, from a closed catalogue: `damaged`, `wrong_item`, `expired` or `other`. Required whenever `rejected_quantity` is sent; any other value is rejected naming this field of the line. It is ignored when the line rejects nothing.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Damaged`   | damaged     |
| `WrongItem` | wrong_item  |
| `Expired`   | expired     |
| `Other`     | other       |
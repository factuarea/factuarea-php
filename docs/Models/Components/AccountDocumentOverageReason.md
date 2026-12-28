# AccountDocumentOverageReason

Why documents above the limit are not charged; `mode_off` when `mode` is `off`. Null when `mode` is `billable` or when another account pays.


## Values

| Name                 | Value                |
| -------------------- | -------------------- |
| `ModeOff`            | mode_off             |
| `NoFixedLimit`       | no_fixed_limit       |
| `Sandbox`            | sandbox              |
| `NoPaidSubscription` | no_paid_subscription |
| `Trialing`           | trialing             |
| `FreeGrant`          | free_grant           |
| `NoPaymentMethod`    | no_payment_method    |
| `PaymentIssue`       | payment_issue        |
| `BillingNotLive`     | billing_not_live     |
| `ReadFailed`         | read_failed          |
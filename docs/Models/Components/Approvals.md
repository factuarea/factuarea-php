# Approvals

Approvals the order needs and has received, without personal data. A single payment needs one, the confirmation of whoever orders it; a batch needs at least two, from different people.


## Fields

| Field                                                                | Type                                                                 | Required                                                             | Description                                                          |
| -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- | -------------------------------------------------------------------- |
| `required`                                                           | *int*                                                                | :heavy_check_mark:                                                   | Approvals the order needs before it goes to the bank.                |
| `received`                                                           | *int*                                                                | :heavy_check_mark:                                                   | Approvals received, the confirmation of whoever ordered it included. |
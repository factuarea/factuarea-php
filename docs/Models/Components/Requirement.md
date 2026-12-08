# Requirement


## Fields

| Field                                                                          | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `key`                                                                          | [Components\TicketBaiConfigKey](../../Models/Components/TicketBaiConfigKey.md) | :heavy_check_mark:                                                             | Requirement.                                                                   |
| `met`                                                                          | *bool*                                                                         | :heavy_check_mark:                                                             | Whether it is met.                                                             |
| `detail`                                                                       | *string*                                                                       | :heavy_check_mark:                                                             | Why it is not met, when the key has a reason to give; otherwise `null`.        |
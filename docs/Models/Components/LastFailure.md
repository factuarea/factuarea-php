# LastFailure

The last failure, or `null` when the last synchronization succeeded.


## Fields

| Field                                                                          | Type                                                                           | Required                                                                       | Description                                                                    |
| ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ | ------------------------------------------------------------------------------ |
| `code`                                                                         | [Components\BankConnectionCode](../../Models/Components/BankConnectionCode.md) | :heavy_check_mark:                                                             | Code of the failure, from a closed catalog.                                    |
| `rawCode`                                                                      | *string*                                                                       | :heavy_check_mark:                                                             | Code the provider reported, for support purposes.                              |
| `at`                                                                           | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                  | :heavy_check_mark:                                                             | When the failure happened.                                                     |
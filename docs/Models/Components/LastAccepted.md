# LastAccepted

What Batuz last accepted for the entry, to show «what was sent» next to the current content; `null` when it never accepted it.


## Fields

| Field                                                         | Type                                                          | Required                                                      | Description                                                   |
| ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- | ------------------------------------------------------------- |
| `data`                                                        | array<string, *mixed*>                                        | :heavy_check_mark:                                            | Content that was accepted, always a JSON object.              |
| `supplement`                                                  | array<string, *mixed*>                                        | :heavy_check_mark:                                            | Supplement that was accepted, always a JSON object.           |
| `acceptedAt`                                                  | [\DateTime](https://www.php.net/manual/en/class.datetime.php) | :heavy_check_mark:                                            | When Batuz accepted it.                                       |
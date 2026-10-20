# ShortClose

The short close of the order — the written reason and the moment it was closed — or `null` when the order was not closed short. It is set once and never changes: closing again keeps the original reason.


## Fields

| Field                                                                                                      | Type                                                                                                       | Required                                                                                                   | Description                                                                                                |
| ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------------------------------- |
| `reason`                                                                                                   | *string*                                                                                                   | :heavy_check_mark:                                                                                         | Why what was still pending will not arrive, as written by whoever closed the order (up to 500 characters). |
| `closedAt`                                                                                                 | [\DateTime](https://www.php.net/manual/en/class.datetime.php)                                              | :heavy_check_mark:                                                                                         | When the order was closed short (ISO 8601).                                                                |
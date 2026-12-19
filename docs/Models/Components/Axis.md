# Axis

Axis the request was made on, derived from the path prefix: `company` for `/v1/companies/{company}/…` and `account` for `/v1/accounts/{account}/…`. `null` when the path belongs to neither. Calls made through the assistant transport (`source` = `mcp`) always carry `company`: the transport always acts on one effective company.


## Values

| Name      | Value     |
| --------- | --------- |
| `Company` | company   |
| `Account` | account   |
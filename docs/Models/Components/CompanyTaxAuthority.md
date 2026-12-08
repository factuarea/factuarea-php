# CompanyTaxAuthority

Competent tax authority of the company once confirmed, or `null` while it has not been confirmed. It is never the one suggested by the postal code. Set it when registering the tax ID or when updating it; `navarra` is reserved and rejected with 422, and while TicketBAI is active a change is rejected with 422 `tax_authority_locked_by_ticketbai`.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Aeat`     | aeat       |
| `Araba`    | araba      |
| `Bizkaia`  | bizkaia    |
| `Gipuzkoa` | gipuzkoa   |
| `Navarra`  | navarra    |
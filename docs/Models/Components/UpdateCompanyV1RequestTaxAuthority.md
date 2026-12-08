# UpdateCompanyV1RequestTaxAuthority

Competent tax authority of the company: `aeat`, `araba`, `bizkaia` or `gipuzkoa` (`navarra` is reserved and returns 422). Omitted or `""`, it keeps its current value. While TicketBAI is active, a change returns 422 `tax_authority_locked_by_ticketbai`.


## Values

| Name       | Value      |
| ---------- | ---------- |
| `Aeat`     | aeat       |
| `Araba`    | araba      |
| `Bizkaia`  | bizkaia    |
| `Gipuzkoa` | gipuzkoa   |
| `Navarra`  | navarra    |
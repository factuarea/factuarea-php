# VeriFactuRecordEnvironment

AEAT environment the record is submitted to: `production` (the real AEAT) or `sandbox` (the AEAT pre-production test environment). It is the environment of your company, the same as `environment` in `GET /v1/companies/{company}/verifactu/config`: on the production API, `production` with live keys and `sandbox` in test mode (`fact_test_` keys).


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Production` | production   |
| `Sandbox`    | sandbox      |
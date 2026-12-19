# VeriFactuConfigEnvironment

AEAT environment your records are submitted to: `production` (the real AEAT) or `sandbox` (the AEAT pre-production test environment). On the production API it is always `production` with live keys and always `sandbox` in test mode (`fact_test_` keys): test-mode records go to the AEAT test environment and never to the real AEAT, and live records never to the test environment.


## Values

| Name         | Value        |
| ------------ | ------------ |
| `Production` | production   |
| `Sandbox`    | sandbox      |
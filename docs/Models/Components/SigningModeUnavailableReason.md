# SigningModeUnavailableReason

Why it cannot be used: `authorization_missing` (third party without a submission authorization), `third_party_disabled` (this instance does not offer it in the territory) or `certificate_missing` (no usable certificate of yours); `null` when available.


## Values

| Name                   | Value                  |
| ---------------------- | ---------------------- |
| `AuthorizationMissing` | authorization_missing  |
| `ThirdPartyDisabled`   | third_party_disabled   |
| `CertificateMissing`   | certificate_missing    |
# CompanyCertificateSource

Where the certificate comes from for your company. `own`: uploaded to this company. `inherited`: only in the certificate in use (`GET /v1/companies/{company}/verifactu/certificates/active`) of a test-mode company (`fact_test_` keys) that has no active certificate of its own — it is the active certificate of its live company, read on every use, so test mode signs and remits to the AEAT test environment with it without uploading anything. Upload and activate a certificate in test mode to use your own instead; revoke it to inherit again.


## Values

| Name        | Value       |
| ----------- | ----------- |
| `Own`       | own         |
| `Inherited` | inherited   |
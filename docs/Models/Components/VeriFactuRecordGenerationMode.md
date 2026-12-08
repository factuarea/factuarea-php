# VeriFactuRecordGenerationMode

VeriFactu mode the record was generated in, which is fixed for the life of the record and is NOT the current mode of your company: `verifactu` (sent to AEAT automatically) or `no_verifactu` (signed and stored, and sent only through a requirement remission). A company that switches mode keeps the mode of its earlier records. `null` only for a record the instance cannot classify.


## Values

| Name          | Value         |
| ------------- | ------------- |
| `Verifactu`   | verifactu     |
| `NoVerifactu` | no_verifactu  |
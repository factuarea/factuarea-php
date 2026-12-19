# FindSelfBilledInvoiceByExternalIdRequest

Look up a self-billed invoice by the identifier your integration assigned to it. It is a read-only `POST`: `external_id` (1 to 100 characters) goes in the JSON body, and nothing is created or changed. Without a match the response is 404 `resource_not_found`; an `external_id` of another company never matches. Any other key is rejected with 400 `parameter_unknown`.


## Fields

| Field                                                                              | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `externalId`                                                                       | *string*                                                                           | :heavy_check_mark:                                                                 | The identifier your integration assigned to the invoice, from 1 to 100 characters. |
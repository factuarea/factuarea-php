# SalesOrderSource

Credential the answer came through, or `null` when it is not known.


## Fields

| Field                                                                              | Type                                                                               | Required                                                                           | Description                                                                        |
| ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- | ---------------------------------------------------------------------------------- |
| `type`                                                                             | [Components\MarketingConsentType](../../Models/Components/MarketingConsentType.md) | :heavy_check_mark:                                                                 | Always `storefront_key`: the answer came through a storefront.                     |
| `id`                                                                               | *string*                                                                           | :heavy_check_mark:                                                                 | Public identifier of the publishable storefront key the request came through.      |
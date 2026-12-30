# WebhookEventPayload

The event envelope delivered to a webhook endpoint, discriminated by `type`. Each variant carries the typed `data` payload for its event type.


## Supported Types

### `Components\WebhookEventPayloadInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceCreated
*/
Components\WebhookEventPayloadInvoiceCreated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceAutoCreated
*/
Components\WebhookEventPayloadInvoiceAutoCreated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceCorrectiveAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceCorrectiveAutoCreated
*/
Components\WebhookEventPayloadInvoiceCorrectiveAutoCreated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceSubscriptionAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceSubscriptionAutoCreated
*/
Components\WebhookEventPayloadInvoiceSubscriptionAutoCreated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceUpdated
*/
Components\WebhookEventPayloadInvoiceUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceIssued
*/
Components\WebhookEventPayloadInvoiceIssued $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceSent
*/
Components\WebhookEventPayloadInvoiceSent $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceMarkedSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceMarkedSent
*/
Components\WebhookEventPayloadInvoiceMarkedSent $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceUnsent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceUnsent
*/
Components\WebhookEventPayloadInvoiceUnsent $value = /* values here */
```

### `Components\WebhookEventPayloadInvoicePaid`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoicePaid
*/
Components\WebhookEventPayloadInvoicePaid $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceCancelled
*/
Components\WebhookEventPayloadInvoiceCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceAnnulled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceAnnulled
*/
Components\WebhookEventPayloadInvoiceAnnulled $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceOverdue
*/
Components\WebhookEventPayloadInvoiceOverdue $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceDeleted
*/
Components\WebhookEventPayloadInvoiceDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceNumberAssigned
*/
Components\WebhookEventPayloadInvoiceNumberAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceRectified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceRectified
*/
Components\WebhookEventPayloadInvoiceRectified $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceEmailSent
*/
Components\WebhookEventPayloadInvoiceEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceEmailFailed
*/
Components\WebhookEventPayloadInvoiceEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadInvoicePaymentReminderSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoicePaymentReminderSent
*/
Components\WebhookEventPayloadInvoicePaymentReminderSent $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceSimplifiedCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceSimplifiedCreated
*/
Components\WebhookEventPayloadInvoiceSimplifiedCreated $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceSimplifiedSubstituted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceSimplifiedSubstituted
*/
Components\WebhookEventPayloadInvoiceSimplifiedSubstituted $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceSubstitutedByComplete`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceSubstitutedByComplete
*/
Components\WebhookEventPayloadInvoiceSubstitutedByComplete $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceVerifactuSubmitted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceVerifactuSubmitted
*/
Components\WebhookEventPayloadInvoiceVerifactuSubmitted $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceVerifactuFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceVerifactuFailed
*/
Components\WebhookEventPayloadInvoiceVerifactuFailed $value = /* values here */
```

### `Components\WebhookEventPayloadInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadInvoiceMetadataChanged
*/
Components\WebhookEventPayloadInvoiceMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteCreated
*/
Components\WebhookEventPayloadQuoteCreated $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteUpdated
*/
Components\WebhookEventPayloadQuoteUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteDeleted
*/
Components\WebhookEventPayloadQuoteDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteApproved
*/
Components\WebhookEventPayloadQuoteApproved $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteRejected
*/
Components\WebhookEventPayloadQuoteRejected $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteConverted
*/
Components\WebhookEventPayloadQuoteConverted $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteExpired
*/
Components\WebhookEventPayloadQuoteExpired $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteMarkedAsPending`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteMarkedAsPending
*/
Components\WebhookEventPayloadQuoteMarkedAsPending $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteCancelled
*/
Components\WebhookEventPayloadQuoteCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteNumberAssigned
*/
Components\WebhookEventPayloadQuoteNumberAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteMetadataChanged
*/
Components\WebhookEventPayloadQuoteMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteEmailSent
*/
Components\WebhookEventPayloadQuoteEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadQuoteEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadQuoteEmailFailed
*/
Components\WebhookEventPayloadQuoteEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadProformaCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaCreated
*/
Components\WebhookEventPayloadProformaCreated $value = /* values here */
```

### `Components\WebhookEventPayloadProformaUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaUpdated
*/
Components\WebhookEventPayloadProformaUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadProformaDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaDeleted
*/
Components\WebhookEventPayloadProformaDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadProformaAccepted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaAccepted
*/
Components\WebhookEventPayloadProformaAccepted $value = /* values here */
```

### `Components\WebhookEventPayloadProformaRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaRejected
*/
Components\WebhookEventPayloadProformaRejected $value = /* values here */
```

### `Components\WebhookEventPayloadProformaCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaCancelled
*/
Components\WebhookEventPayloadProformaCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadProformaExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaExpired
*/
Components\WebhookEventPayloadProformaExpired $value = /* values here */
```

### `Components\WebhookEventPayloadProformaConvertedToInvoice`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaConvertedToInvoice
*/
Components\WebhookEventPayloadProformaConvertedToInvoice $value = /* values here */
```

### `Components\WebhookEventPayloadProformaNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaNumberAssigned
*/
Components\WebhookEventPayloadProformaNumberAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadProformaMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaMetadataChanged
*/
Components\WebhookEventPayloadProformaMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadProformaEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaEmailSent
*/
Components\WebhookEventPayloadProformaEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadProformaEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProformaEmailFailed
*/
Components\WebhookEventPayloadProformaEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteCreated
*/
Components\WebhookEventPayloadDeliveryNoteCreated $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteUpdated
*/
Components\WebhookEventPayloadDeliveryNoteUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteStatusChanged
*/
Components\WebhookEventPayloadDeliveryNoteStatusChanged $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteSigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteSigned
*/
Components\WebhookEventPayloadDeliveryNoteSigned $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteConverted
*/
Components\WebhookEventPayloadDeliveryNoteConverted $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteEmailSent
*/
Components\WebhookEventPayloadDeliveryNoteEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadDeliveryNoteEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadDeliveryNoteEmailFailed
*/
Components\WebhookEventPayloadDeliveryNoteEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentCreated
*/
Components\WebhookEventPayloadTransportDocumentCreated $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentUpdated
*/
Components\WebhookEventPayloadTransportDocumentUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentIssued
*/
Components\WebhookEventPayloadTransportDocumentIssued $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentModified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentModified
*/
Components\WebhookEventPayloadTransportDocumentModified $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentClosed
*/
Components\WebhookEventPayloadTransportDocumentClosed $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentReopened`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentReopened
*/
Components\WebhookEventPayloadTransportDocumentReopened $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentCancelled
*/
Components\WebhookEventPayloadTransportDocumentCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentSuperseded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentSuperseded
*/
Components\WebhookEventPayloadTransportDocumentSuperseded $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentEmailSent
*/
Components\WebhookEventPayloadTransportDocumentEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadTransportDocumentEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTransportDocumentEmailFailed
*/
Components\WebhookEventPayloadTransportDocumentEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoiceCreated
*/
Components\WebhookEventPayloadPurchaseInvoiceCreated $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoiceUpdated
*/
Components\WebhookEventPayloadPurchaseInvoiceUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoicePaid`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoicePaid
*/
Components\WebhookEventPayloadPurchaseInvoicePaid $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoiceCancelled
*/
Components\WebhookEventPayloadPurchaseInvoiceCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoiceMetadataChanged
*/
Components\WebhookEventPayloadPurchaseInvoiceMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoicePaymentRegistered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoicePaymentRegistered
*/
Components\WebhookEventPayloadPurchaseInvoicePaymentRegistered $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseInvoicePaymentReverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseInvoicePaymentReverted
*/
Components\WebhookEventPayloadPurchaseInvoicePaymentReverted $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceCreated
*/
Components\WebhookEventPayloadRecurringInvoiceCreated $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceActivated
*/
Components\WebhookEventPayloadRecurringInvoiceActivated $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoicePaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoicePaused
*/
Components\WebhookEventPayloadRecurringInvoicePaused $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceUpdated
*/
Components\WebhookEventPayloadRecurringInvoiceUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceDeleted
*/
Components\WebhookEventPayloadRecurringInvoiceDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceCompleted
*/
Components\WebhookEventPayloadRecurringInvoiceCompleted $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceExecuted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceExecuted
*/
Components\WebhookEventPayloadRecurringInvoiceExecuted $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceFailed
*/
Components\WebhookEventPayloadRecurringInvoiceFailed $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceMetadataChanged
*/
Components\WebhookEventPayloadRecurringInvoiceMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadRecurringInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadRecurringInvoiceCancelled
*/
Components\WebhookEventPayloadRecurringInvoiceCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadContactCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactCreated
*/
Components\WebhookEventPayloadContactCreated $value = /* values here */
```

### `Components\WebhookEventPayloadContactUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactUpdated
*/
Components\WebhookEventPayloadContactUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadContactArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactArchived
*/
Components\WebhookEventPayloadContactArchived $value = /* values here */
```

### `Components\WebhookEventPayloadContactRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRestored
*/
Components\WebhookEventPayloadContactRestored $value = /* values here */
```

### `Components\WebhookEventPayloadContactDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactDeleted
*/
Components\WebhookEventPayloadContactDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadContactRoleAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRoleAssigned
*/
Components\WebhookEventPayloadContactRoleAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadContactRoleActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRoleActivated
*/
Components\WebhookEventPayloadContactRoleActivated $value = /* values here */
```

### `Components\WebhookEventPayloadContactRoleDeactivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRoleDeactivated
*/
Components\WebhookEventPayloadContactRoleDeactivated $value = /* values here */
```

### `Components\WebhookEventPayloadContactRoleRemoved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRoleRemoved
*/
Components\WebhookEventPayloadContactRoleRemoved $value = /* values here */
```

### `Components\WebhookEventPayloadContactCustomerProfileUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactCustomerProfileUpdated
*/
Components\WebhookEventPayloadContactCustomerProfileUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadContactSupplierProfileUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactSupplierProfileUpdated
*/
Components\WebhookEventPayloadContactSupplierProfileUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadProductCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProductCreated
*/
Components\WebhookEventPayloadProductCreated $value = /* values here */
```

### `Components\WebhookEventPayloadProductUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProductUpdated
*/
Components\WebhookEventPayloadProductUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadProductReplaced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProductReplaced
*/
Components\WebhookEventPayloadProductReplaced $value = /* values here */
```

### `Components\WebhookEventPayloadProductDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProductDeleted
*/
Components\WebhookEventPayloadProductDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPaymentReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPaymentReceived
*/
Components\WebhookEventPayloadPaymentReceived $value = /* values here */
```

### `Components\WebhookEventPayloadPaymentReversed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPaymentReversed
*/
Components\WebhookEventPayloadPaymentReversed $value = /* values here */
```

### `Components\WebhookEventPayloadTaxMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaxMetadataChanged
*/
Components\WebhookEventPayloadTaxMetadataChanged $value = /* values here */
```

### `Components\WebhookEventPayloadTaxValidityChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaxValidityChanged
*/
Components\WebhookEventPayloadTaxValidityChanged $value = /* values here */
```

### `Components\WebhookEventPayloadTaxExternalReferenceChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaxExternalReferenceChanged
*/
Components\WebhookEventPayloadTaxExternalReferenceChanged $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesCreated
*/
Components\WebhookEventPayloadSeriesCreated $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesUpdated
*/
Components\WebhookEventPayloadSeriesUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesDeleted
*/
Components\WebhookEventPayloadSeriesDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesArchived
*/
Components\WebhookEventPayloadSeriesArchived $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesUnarchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesUnarchived
*/
Components\WebhookEventPayloadSeriesUnarchived $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesMarkedAsDefault`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesMarkedAsDefault
*/
Components\WebhookEventPayloadSeriesMarkedAsDefault $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesDemotedFromDefault`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesDemotedFromDefault
*/
Components\WebhookEventPayloadSeriesDemotedFromDefault $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesYearReset`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesYearReset
*/
Components\WebhookEventPayloadSeriesYearReset $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesMonthReset`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesMonthReset
*/
Components\WebhookEventPayloadSeriesMonthReset $value = /* values here */
```

### `Components\WebhookEventPayloadSeriesNumberConsumed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSeriesNumberConsumed
*/
Components\WebhookEventPayloadSeriesNumberConsumed $value = /* values here */
```

### `Components\WebhookEventPayloadFacturaeFaceSubmitted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFacturaeFaceSubmitted
*/
Components\WebhookEventPayloadFacturaeFaceSubmitted $value = /* values here */
```

### `Components\WebhookEventPayloadFacturaeFaceStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFacturaeFaceStatusChanged
*/
Components\WebhookEventPayloadFacturaeFaceStatusChanged $value = /* values here */
```

### `Components\WebhookEventPayloadFacturaeFaceCancellationRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFacturaeFaceCancellationRequested
*/
Components\WebhookEventPayloadFacturaeFaceCancellationRequested $value = /* values here */
```

### `Components\WebhookEventPayloadPayoutReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPayoutReconciled
*/
Components\WebhookEventPayloadPayoutReconciled $value = /* values here */
```

### `Components\WebhookEventPayloadEmployeeCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadEmployeeCreated
*/
Components\WebhookEventPayloadEmployeeCreated $value = /* values here */
```

### `Components\WebhookEventPayloadEmployeeUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadEmployeeUpdated
*/
Components\WebhookEventPayloadEmployeeUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadEmployeeDeactivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadEmployeeDeactivated
*/
Components\WebhookEventPayloadEmployeeDeactivated $value = /* values here */
```

### `Components\WebhookEventPayloadEmployeeInvited`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadEmployeeInvited
*/
Components\WebhookEventPayloadEmployeeInvited $value = /* values here */
```

### `Components\WebhookEventPayloadTimeEntryRecorded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTimeEntryRecorded
*/
Components\WebhookEventPayloadTimeEntryRecorded $value = /* values here */
```

### `Components\WebhookEventPayloadTimeEntryCorrected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTimeEntryCorrected
*/
Components\WebhookEventPayloadTimeEntryCorrected $value = /* values here */
```

### `Components\WebhookEventPayloadAbsenceRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAbsenceRequested
*/
Components\WebhookEventPayloadAbsenceRequested $value = /* values here */
```

### `Components\WebhookEventPayloadAbsenceApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAbsenceApproved
*/
Components\WebhookEventPayloadAbsenceApproved $value = /* values here */
```

### `Components\WebhookEventPayloadAbsenceRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAbsenceRejected
*/
Components\WebhookEventPayloadAbsenceRejected $value = /* values here */
```

### `Components\WebhookEventPayloadMonthlyRegisterClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadMonthlyRegisterClosed
*/
Components\WebhookEventPayloadMonthlyRegisterClosed $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRuleActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRuleActivated
*/
Components\WebhookEventPayloadAutomationRuleActivated $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRulePaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRulePaused
*/
Components\WebhookEventPayloadAutomationRulePaused $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRuleAutoPaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRuleAutoPaused
*/
Components\WebhookEventPayloadAutomationRuleAutoPaused $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRunStarted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRunStarted
*/
Components\WebhookEventPayloadAutomationRunStarted $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRunCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRunCompleted
*/
Components\WebhookEventPayloadAutomationRunCompleted $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRunFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRunFailed
*/
Components\WebhookEventPayloadAutomationRunFailed $value = /* values here */
```

### `Components\WebhookEventPayloadAutomationRunStepDeadLettered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadAutomationRunStepDeadLettered
*/
Components\WebhookEventPayloadAutomationRunStepDeadLettered $value = /* values here */
```

### `Components\WebhookEventPayloadOrderReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadOrderReceived
*/
Components\WebhookEventPayloadOrderReceived $value = /* values here */
```

### `Components\WebhookEventPayloadOrderInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadOrderInvoiced
*/
Components\WebhookEventPayloadOrderInvoiced $value = /* values here */
```

### `Components\WebhookEventPayloadOrderRefunded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadOrderRefunded
*/
Components\WebhookEventPayloadOrderRefunded $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderCreated
*/
Components\WebhookEventPayloadSalesOrderCreated $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderUpdated
*/
Components\WebhookEventPayloadSalesOrderUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderConfirmed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderConfirmed
*/
Components\WebhookEventPayloadSalesOrderConfirmed $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderPartiallyServed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderPartiallyServed
*/
Components\WebhookEventPayloadSalesOrderPartiallyServed $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderServed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderServed
*/
Components\WebhookEventPayloadSalesOrderServed $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderPartiallyInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderPartiallyInvoiced
*/
Components\WebhookEventPayloadSalesOrderPartiallyInvoiced $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderInvoiced
*/
Components\WebhookEventPayloadSalesOrderInvoiced $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderCancelled
*/
Components\WebhookEventPayloadSalesOrderCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderClosed
*/
Components\WebhookEventPayloadSalesOrderClosed $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderEmailSent
*/
Components\WebhookEventPayloadSalesOrderEmailSent $value = /* values here */
```

### `Components\WebhookEventPayloadSalesOrderEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSalesOrderEmailFailed
*/
Components\WebhookEventPayloadSalesOrderEmailFailed $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderCreated
*/
Components\WebhookEventPayloadPurchaseOrderCreated $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderSent
*/
Components\WebhookEventPayloadPurchaseOrderSent $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderConfirmed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderConfirmed
*/
Components\WebhookEventPayloadPurchaseOrderConfirmed $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderPartiallyReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderPartiallyReceived
*/
Components\WebhookEventPayloadPurchaseOrderPartiallyReceived $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderReceived
*/
Components\WebhookEventPayloadPurchaseOrderReceived $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderBilled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderBilled
*/
Components\WebhookEventPayloadPurchaseOrderBilled $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderCancelled
*/
Components\WebhookEventPayloadPurchaseOrderCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseOrderOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseOrderOverdue
*/
Components\WebhookEventPayloadPurchaseOrderOverdue $value = /* values here */
```

### `Components\WebhookEventPayloadGoodsReceiptCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadGoodsReceiptCreated
*/
Components\WebhookEventPayloadGoodsReceiptCreated $value = /* values here */
```

### `Components\WebhookEventPayloadGoodsReceiptPosted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadGoodsReceiptPosted
*/
Components\WebhookEventPayloadGoodsReceiptPosted $value = /* values here */
```

### `Components\WebhookEventPayloadGoodsReceiptCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadGoodsReceiptCancelled
*/
Components\WebhookEventPayloadGoodsReceiptCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadWarehouseCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadWarehouseCreated
*/
Components\WebhookEventPayloadWarehouseCreated $value = /* values here */
```

### `Components\WebhookEventPayloadWarehouseUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadWarehouseUpdated
*/
Components\WebhookEventPayloadWarehouseUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadWarehouseArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadWarehouseArchived
*/
Components\WebhookEventPayloadWarehouseArchived $value = /* values here */
```

### `Components\WebhookEventPayloadStockReservationCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockReservationCreated
*/
Components\WebhookEventPayloadStockReservationCreated $value = /* values here */
```

### `Components\WebhookEventPayloadStockReservationReleased`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockReservationReleased
*/
Components\WebhookEventPayloadStockReservationReleased $value = /* values here */
```

### `Components\WebhookEventPayloadStockReservationConsumed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockReservationConsumed
*/
Components\WebhookEventPayloadStockReservationConsumed $value = /* values here */
```

### `Components\WebhookEventPayloadStockTransferDispatched`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockTransferDispatched
*/
Components\WebhookEventPayloadStockTransferDispatched $value = /* values here */
```

### `Components\WebhookEventPayloadStockTransferReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockTransferReceived
*/
Components\WebhookEventPayloadStockTransferReceived $value = /* values here */
```

### `Components\WebhookEventPayloadStockTransferCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadStockTransferCancelled
*/
Components\WebhookEventPayloadStockTransferCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadFulfilmentPrepared`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFulfilmentPrepared
*/
Components\WebhookEventPayloadFulfilmentPrepared $value = /* values here */
```

### `Components\WebhookEventPayloadFulfilmentHandedOver`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFulfilmentHandedOver
*/
Components\WebhookEventPayloadFulfilmentHandedOver $value = /* values here */
```

### `Components\WebhookEventPayloadFulfilmentInTransit`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFulfilmentInTransit
*/
Components\WebhookEventPayloadFulfilmentInTransit $value = /* values here */
```

### `Components\WebhookEventPayloadFulfilmentDelivered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFulfilmentDelivered
*/
Components\WebhookEventPayloadFulfilmentDelivered $value = /* values here */
```

### `Components\WebhookEventPayloadFulfilmentFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFulfilmentFailed
*/
Components\WebhookEventPayloadFulfilmentFailed $value = /* values here */
```

### `Components\WebhookEventPayloadReturnRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadReturnRequested
*/
Components\WebhookEventPayloadReturnRequested $value = /* values here */
```

### `Components\WebhookEventPayloadReturnApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadReturnApproved
*/
Components\WebhookEventPayloadReturnApproved $value = /* values here */
```

### `Components\WebhookEventPayloadReturnReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadReturnReceived
*/
Components\WebhookEventPayloadReturnReceived $value = /* values here */
```

### `Components\WebhookEventPayloadReturnRefunded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadReturnRefunded
*/
Components\WebhookEventPayloadReturnRefunded $value = /* values here */
```

### `Components\WebhookEventPayloadReturnRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadReturnRejected
*/
Components\WebhookEventPayloadReturnRejected $value = /* values here */
```

### `Components\WebhookEventPayloadTaskCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskCreated
*/
Components\WebhookEventPayloadTaskCreated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskUpdated
*/
Components\WebhookEventPayloadTaskUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskDeleted
*/
Components\WebhookEventPayloadTaskDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadTaskStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskStatusChanged
*/
Components\WebhookEventPayloadTaskStatusChanged $value = /* values here */
```

### `Components\WebhookEventPayloadTaskCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskCompleted
*/
Components\WebhookEventPayloadTaskCompleted $value = /* values here */
```

### `Components\WebhookEventPayloadTaskAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskAssigned
*/
Components\WebhookEventPayloadTaskAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadTaskUnassigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskUnassigned
*/
Components\WebhookEventPayloadTaskUnassigned $value = /* values here */
```

### `Components\WebhookEventPayloadTaskMoved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskMoved
*/
Components\WebhookEventPayloadTaskMoved $value = /* values here */
```

### `Components\WebhookEventPayloadTaskDueSoon`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskDueSoon
*/
Components\WebhookEventPayloadTaskDueSoon $value = /* values here */
```

### `Components\WebhookEventPayloadTaskOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskOverdue
*/
Components\WebhookEventPayloadTaskOverdue $value = /* values here */
```

### `Components\WebhookEventPayloadTaskCommentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskCommentCreated
*/
Components\WebhookEventPayloadTaskCommentCreated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskCommentUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskCommentUpdated
*/
Components\WebhookEventPayloadTaskCommentUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskCommentDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskCommentDeleted
*/
Components\WebhookEventPayloadTaskCommentDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadTaskTimeEntryCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskTimeEntryCreated
*/
Components\WebhookEventPayloadTaskTimeEntryCreated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskTimeEntryUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskTimeEntryUpdated
*/
Components\WebhookEventPayloadTaskTimeEntryUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadTaskTimeEntryDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskTimeEntryDeleted
*/
Components\WebhookEventPayloadTaskTimeEntryDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadTaskTimeEntryInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaskTimeEntryInvoiced
*/
Components\WebhookEventPayloadTaskTimeEntryInvoiced $value = /* values here */
```

### `Components\WebhookEventPayloadProjectCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProjectCreated
*/
Components\WebhookEventPayloadProjectCreated $value = /* values here */
```

### `Components\WebhookEventPayloadProjectUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProjectUpdated
*/
Components\WebhookEventPayloadProjectUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadProjectArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProjectArchived
*/
Components\WebhookEventPayloadProjectArchived $value = /* values here */
```

### `Components\WebhookEventPayloadProjectDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadProjectDeleted
*/
Components\WebhookEventPayloadProjectDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPackCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPackCreated
*/
Components\WebhookEventPayloadPackCreated $value = /* values here */
```

### `Components\WebhookEventPayloadPackUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPackUpdated
*/
Components\WebhookEventPayloadPackUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadPackArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPackArchived
*/
Components\WebhookEventPayloadPackArchived $value = /* values here */
```

### `Components\WebhookEventPayloadPackRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPackRestored
*/
Components\WebhookEventPayloadPackRestored $value = /* values here */
```

### `Components\WebhookEventPayloadPackDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPackDeleted
*/
Components\WebhookEventPayloadPackDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionCreated
*/
Components\WebhookEventPayloadPromotionCreated $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionUpdated
*/
Components\WebhookEventPayloadPromotionUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionStarted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionStarted
*/
Components\WebhookEventPayloadPromotionStarted $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionEnded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionEnded
*/
Components\WebhookEventPayloadPromotionEnded $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionCancelled
*/
Components\WebhookEventPayloadPromotionCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadPromotionDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPromotionDeleted
*/
Components\WebhookEventPayloadPromotionDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPriceListCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPriceListCreated
*/
Components\WebhookEventPayloadPriceListCreated $value = /* values here */
```

### `Components\WebhookEventPayloadPriceListUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPriceListUpdated
*/
Components\WebhookEventPayloadPriceListUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadPriceListDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPriceListDeleted
*/
Components\WebhookEventPayloadPriceListDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPriceListItemUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPriceListItemUpdated
*/
Components\WebhookEventPayloadPriceListItemUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadPriceListItemDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPriceListItemDeleted
*/
Components\WebhookEventPayloadPriceListItemDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseReceiptIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseReceiptIssued
*/
Components\WebhookEventPayloadPurchaseReceiptIssued $value = /* values here */
```

### `Components\WebhookEventPayloadPurchaseReceiptVoided`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPurchaseReceiptVoided
*/
Components\WebhookEventPayloadPurchaseReceiptVoided $value = /* values here */
```

### `Components\WebhookEventPayloadSelfBilledInvoiceIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSelfBilledInvoiceIssued
*/
Components\WebhookEventPayloadSelfBilledInvoiceIssued $value = /* values here */
```

### `Components\WebhookEventPayloadSelfBilledInvoiceAccepted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSelfBilledInvoiceAccepted
*/
Components\WebhookEventPayloadSelfBilledInvoiceAccepted $value = /* values here */
```

### `Components\WebhookEventPayloadSelfBilledInvoiceRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSelfBilledInvoiceRejected
*/
Components\WebhookEventPayloadSelfBilledInvoiceRejected $value = /* values here */
```

### `Components\WebhookEventPayloadSelfBilledInvoiceAnnulled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSelfBilledInvoiceAnnulled
*/
Components\WebhookEventPayloadSelfBilledInvoiceAnnulled $value = /* values here */
```

### `Components\WebhookEventPayloadBankAccountCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankAccountCreated
*/
Components\WebhookEventPayloadBankAccountCreated $value = /* values here */
```

### `Components\WebhookEventPayloadBankAccountUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankAccountUpdated
*/
Components\WebhookEventPayloadBankAccountUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadBankAccountArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankAccountArchived
*/
Components\WebhookEventPayloadBankAccountArchived $value = /* values here */
```

### `Components\WebhookEventPayloadBankAccountDefaultChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankAccountDefaultChanged
*/
Components\WebhookEventPayloadBankAccountDefaultChanged $value = /* values here */
```

### `Components\WebhookEventPayloadBankStatementImported`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankStatementImported
*/
Components\WebhookEventPayloadBankStatementImported $value = /* values here */
```

### `Components\WebhookEventPayloadBankStatementDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankStatementDeleted
*/
Components\WebhookEventPayloadBankStatementDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionCreated
*/
Components\WebhookEventPayloadBankTransactionCreated $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionBooked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionBooked
*/
Components\WebhookEventPayloadBankTransactionBooked $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionIgnored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionIgnored
*/
Components\WebhookEventPayloadBankTransactionIgnored $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionRestored
*/
Components\WebhookEventPayloadBankTransactionRestored $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionDivided`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionDivided
*/
Components\WebhookEventPayloadBankTransactionDivided $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionReconciled
*/
Components\WebhookEventPayloadBankTransactionReconciled $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionUnreconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionUnreconciled
*/
Components\WebhookEventPayloadBankTransactionUnreconciled $value = /* values here */
```

### `Components\WebhookEventPayloadBankConnectionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankConnectionCreated
*/
Components\WebhookEventPayloadBankConnectionCreated $value = /* values here */
```

### `Components\WebhookEventPayloadBankConnectionExpiring`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankConnectionExpiring
*/
Components\WebhookEventPayloadBankConnectionExpiring $value = /* values here */
```

### `Components\WebhookEventPayloadBankConnectionReauthorizationRequired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankConnectionReauthorizationRequired
*/
Components\WebhookEventPayloadBankConnectionReauthorizationRequired $value = /* values here */
```

### `Components\WebhookEventPayloadBankConnectionRevoked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankConnectionRevoked
*/
Components\WebhookEventPayloadBankConnectionRevoked $value = /* values here */
```

### `Components\WebhookEventPayloadBankConnectionSyncFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankConnectionSyncFailed
*/
Components\WebhookEventPayloadBankConnectionSyncFailed $value = /* values here */
```

### `Components\WebhookEventPayloadBankRuleCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankRuleCreated
*/
Components\WebhookEventPayloadBankRuleCreated $value = /* values here */
```

### `Components\WebhookEventPayloadBankRuleUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankRuleUpdated
*/
Components\WebhookEventPayloadBankRuleUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadBankRuleDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankRuleDeleted
*/
Components\WebhookEventPayloadBankRuleDeleted $value = /* values here */
```

### `Components\WebhookEventPayloadBankRuleReordered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankRuleReordered
*/
Components\WebhookEventPayloadBankRuleReordered $value = /* values here */
```

### `Components\WebhookEventPayloadBankTransactionCategorized`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankTransactionCategorized
*/
Components\WebhookEventPayloadBankTransactionCategorized $value = /* values here */
```

### `Components\WebhookEventPayloadTreasuryAlertTriggered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTreasuryAlertTriggered
*/
Components\WebhookEventPayloadTreasuryAlertTriggered $value = /* values here */
```

### `Components\WebhookEventPayloadTreasuryAlertResolved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTreasuryAlertResolved
*/
Components\WebhookEventPayloadTreasuryAlertResolved $value = /* values here */
```

### `Components\WebhookEventPayloadSepaMandateCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaMandateCreated
*/
Components\WebhookEventPayloadSepaMandateCreated $value = /* values here */
```

### `Components\WebhookEventPayloadSepaMandateSigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaMandateSigned
*/
Components\WebhookEventPayloadSepaMandateSigned $value = /* values here */
```

### `Components\WebhookEventPayloadSepaMandateRevoked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaMandateRevoked
*/
Components\WebhookEventPayloadSepaMandateRevoked $value = /* values here */
```

### `Components\WebhookEventPayloadSepaBatchCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaBatchCreated
*/
Components\WebhookEventPayloadSepaBatchCreated $value = /* values here */
```

### `Components\WebhookEventPayloadSepaBatchIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaBatchIssued
*/
Components\WebhookEventPayloadSepaBatchIssued $value = /* values here */
```

### `Components\WebhookEventPayloadSepaBatchSettled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaBatchSettled
*/
Components\WebhookEventPayloadSepaBatchSettled $value = /* values here */
```

### `Components\WebhookEventPayloadSepaBatchReturned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaBatchReturned
*/
Components\WebhookEventPayloadSepaBatchReturned $value = /* values here */
```

### `Components\WebhookEventPayloadSepaBatchCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadSepaBatchCancelled
*/
Components\WebhookEventPayloadSepaBatchCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadBankSettlementDetected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankSettlementDetected
*/
Components\WebhookEventPayloadBankSettlementDetected $value = /* values here */
```

### `Components\WebhookEventPayloadTaxReportPaymentRecorded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadTaxReportPaymentRecorded
*/
Components\WebhookEventPayloadTaxReportPaymentRecorded $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentCreated
*/
Components\WebhookEventPayloadBankPaymentCreated $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentApproved
*/
Components\WebhookEventPayloadBankPaymentApproved $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentCancelled
*/
Components\WebhookEventPayloadBankPaymentCancelled $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentExecuted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentExecuted
*/
Components\WebhookEventPayloadBankPaymentExecuted $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentRejected
*/
Components\WebhookEventPayloadBankPaymentRejected $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentExpired
*/
Components\WebhookEventPayloadBankPaymentExpired $value = /* values here */
```

### `Components\WebhookEventPayloadBankPaymentReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadBankPaymentReconciled
*/
Components\WebhookEventPayloadBankPaymentReconciled $value = /* values here */
```

### `Components\WebhookEventPayloadConfigurationChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadConfigurationChanged
*/
Components\WebhookEventPayloadConfigurationChanged $value = /* values here */
```

### `Components\WebhookEventPayloadContactPersonArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactPersonArchived
*/
Components\WebhookEventPayloadContactPersonArchived $value = /* values here */
```

### `Components\WebhookEventPayloadContactPersonCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactPersonCreated
*/
Components\WebhookEventPayloadContactPersonCreated $value = /* values here */
```

### `Components\WebhookEventPayloadContactPersonMerged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactPersonMerged
*/
Components\WebhookEventPayloadContactPersonMerged $value = /* values here */
```

### `Components\WebhookEventPayloadContactPersonUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactPersonUpdated
*/
Components\WebhookEventPayloadContactPersonUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadContactRelationshipChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadContactRelationshipChanged
*/
Components\WebhookEventPayloadContactRelationshipChanged $value = /* values here */
```

### `Components\WebhookEventPayloadCrmAccessPolicyChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadCrmAccessPolicyChanged
*/
Components\WebhookEventPayloadCrmAccessPolicyChanged $value = /* values here */
```

### `Components\WebhookEventPayloadCrmSalesTeamChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadCrmSalesTeamChanged
*/
Components\WebhookEventPayloadCrmSalesTeamChanged $value = /* values here */
```

### `Components\WebhookEventPayloadFieldValuesChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadFieldValuesChanged
*/
Components\WebhookEventPayloadFieldValuesChanged $value = /* values here */
```

### `Components\WebhookEventPayloadLeadAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadAssigned
*/
Components\WebhookEventPayloadLeadAssigned $value = /* values here */
```

### `Components\WebhookEventPayloadLeadConsentChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadConsentChanged
*/
Components\WebhookEventPayloadLeadConsentChanged $value = /* values here */
```

### `Components\WebhookEventPayloadLeadConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadConverted
*/
Components\WebhookEventPayloadLeadConverted $value = /* values here */
```

### `Components\WebhookEventPayloadLeadCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadCreated
*/
Components\WebhookEventPayloadLeadCreated $value = /* values here */
```

### `Components\WebhookEventPayloadLeadDisqualified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadDisqualified
*/
Components\WebhookEventPayloadLeadDisqualified $value = /* values here */
```

### `Components\WebhookEventPayloadLeadQualified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadQualified
*/
Components\WebhookEventPayloadLeadQualified $value = /* values here */
```

### `Components\WebhookEventPayloadLeadReopened`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadReopened
*/
Components\WebhookEventPayloadLeadReopened $value = /* values here */
```

### `Components\WebhookEventPayloadLeadScoreRecalculated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadScoreRecalculated
*/
Components\WebhookEventPayloadLeadScoreRecalculated $value = /* values here */
```

### `Components\WebhookEventPayloadLeadStageChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadStageChanged
*/
Components\WebhookEventPayloadLeadStageChanged $value = /* values here */
```

### `Components\WebhookEventPayloadLeadUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadLeadUpdated
*/
Components\WebhookEventPayloadLeadUpdated $value = /* values here */
```

### `Components\WebhookEventPayloadOpportunityChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadOpportunityChanged
*/
Components\WebhookEventPayloadOpportunityChanged $value = /* values here */
```

### `Components\WebhookEventPayloadPipelineChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\WebhookEventPayloadPipelineChanged
*/
Components\WebhookEventPayloadPipelineChanged $value = /* values here */
```


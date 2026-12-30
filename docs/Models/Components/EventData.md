# EventData

The payload embedded when the event was emitted, discriminated by `type`. Carries the full snapshot of the affected resource under `object` — identical to the `GET` of that resource at emission time (for an invoice, `GET /v1/companies/{company}/invoices/{invoice}`) — plus event-specific keys, e.g. `{ "type": "invoice.paid", "object": { ...invoice... }, "amount": "1210.00" }`. The snapshot is frozen: later changes to the resource do not rewrite past events.


## Supported Types

### `Components\EventDataInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceCreated
*/
Components\EventDataInvoiceCreated $value = /* values here */
```

### `Components\EventDataInvoiceAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceAutoCreated
*/
Components\EventDataInvoiceAutoCreated $value = /* values here */
```

### `Components\EventDataInvoiceCorrectiveAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceCorrectiveAutoCreated
*/
Components\EventDataInvoiceCorrectiveAutoCreated $value = /* values here */
```

### `Components\EventDataInvoiceSubscriptionAutoCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceSubscriptionAutoCreated
*/
Components\EventDataInvoiceSubscriptionAutoCreated $value = /* values here */
```

### `Components\EventDataInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceUpdated
*/
Components\EventDataInvoiceUpdated $value = /* values here */
```

### `Components\EventDataInvoiceIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceIssued
*/
Components\EventDataInvoiceIssued $value = /* values here */
```

### `Components\EventDataInvoiceSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceSent
*/
Components\EventDataInvoiceSent $value = /* values here */
```

### `Components\EventDataInvoiceMarkedSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceMarkedSent
*/
Components\EventDataInvoiceMarkedSent $value = /* values here */
```

### `Components\EventDataInvoiceUnsent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceUnsent
*/
Components\EventDataInvoiceUnsent $value = /* values here */
```

### `Components\EventDataInvoicePaid`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoicePaid
*/
Components\EventDataInvoicePaid $value = /* values here */
```

### `Components\EventDataInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceCancelled
*/
Components\EventDataInvoiceCancelled $value = /* values here */
```

### `Components\EventDataInvoiceAnnulled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceAnnulled
*/
Components\EventDataInvoiceAnnulled $value = /* values here */
```

### `Components\EventDataInvoiceOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceOverdue
*/
Components\EventDataInvoiceOverdue $value = /* values here */
```

### `Components\EventDataInvoiceDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceDeleted
*/
Components\EventDataInvoiceDeleted $value = /* values here */
```

### `Components\EventDataInvoiceNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceNumberAssigned
*/
Components\EventDataInvoiceNumberAssigned $value = /* values here */
```

### `Components\EventDataInvoiceRectified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceRectified
*/
Components\EventDataInvoiceRectified $value = /* values here */
```

### `Components\EventDataInvoiceEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceEmailSent
*/
Components\EventDataInvoiceEmailSent $value = /* values here */
```

### `Components\EventDataInvoiceEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceEmailFailed
*/
Components\EventDataInvoiceEmailFailed $value = /* values here */
```

### `Components\EventDataInvoicePaymentReminderSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoicePaymentReminderSent
*/
Components\EventDataInvoicePaymentReminderSent $value = /* values here */
```

### `Components\EventDataInvoiceSimplifiedCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceSimplifiedCreated
*/
Components\EventDataInvoiceSimplifiedCreated $value = /* values here */
```

### `Components\EventDataInvoiceSimplifiedSubstituted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceSimplifiedSubstituted
*/
Components\EventDataInvoiceSimplifiedSubstituted $value = /* values here */
```

### `Components\EventDataInvoiceSubstitutedByComplete`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceSubstitutedByComplete
*/
Components\EventDataInvoiceSubstitutedByComplete $value = /* values here */
```

### `Components\EventDataInvoiceVerifactuSubmitted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceVerifactuSubmitted
*/
Components\EventDataInvoiceVerifactuSubmitted $value = /* values here */
```

### `Components\EventDataInvoiceVerifactuFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceVerifactuFailed
*/
Components\EventDataInvoiceVerifactuFailed $value = /* values here */
```

### `Components\EventDataInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataInvoiceMetadataChanged
*/
Components\EventDataInvoiceMetadataChanged $value = /* values here */
```

### `Components\EventDataQuoteCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteCreated
*/
Components\EventDataQuoteCreated $value = /* values here */
```

### `Components\EventDataQuoteUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteUpdated
*/
Components\EventDataQuoteUpdated $value = /* values here */
```

### `Components\EventDataQuoteDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteDeleted
*/
Components\EventDataQuoteDeleted $value = /* values here */
```

### `Components\EventDataQuoteApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteApproved
*/
Components\EventDataQuoteApproved $value = /* values here */
```

### `Components\EventDataQuoteRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteRejected
*/
Components\EventDataQuoteRejected $value = /* values here */
```

### `Components\EventDataQuoteConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteConverted
*/
Components\EventDataQuoteConverted $value = /* values here */
```

### `Components\EventDataQuoteExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteExpired
*/
Components\EventDataQuoteExpired $value = /* values here */
```

### `Components\EventDataQuoteMarkedAsPending`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteMarkedAsPending
*/
Components\EventDataQuoteMarkedAsPending $value = /* values here */
```

### `Components\EventDataQuoteCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteCancelled
*/
Components\EventDataQuoteCancelled $value = /* values here */
```

### `Components\EventDataQuoteNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteNumberAssigned
*/
Components\EventDataQuoteNumberAssigned $value = /* values here */
```

### `Components\EventDataQuoteMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteMetadataChanged
*/
Components\EventDataQuoteMetadataChanged $value = /* values here */
```

### `Components\EventDataQuoteEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteEmailSent
*/
Components\EventDataQuoteEmailSent $value = /* values here */
```

### `Components\EventDataQuoteEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataQuoteEmailFailed
*/
Components\EventDataQuoteEmailFailed $value = /* values here */
```

### `Components\EventDataProformaCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaCreated
*/
Components\EventDataProformaCreated $value = /* values here */
```

### `Components\EventDataProformaUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaUpdated
*/
Components\EventDataProformaUpdated $value = /* values here */
```

### `Components\EventDataProformaDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaDeleted
*/
Components\EventDataProformaDeleted $value = /* values here */
```

### `Components\EventDataProformaAccepted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaAccepted
*/
Components\EventDataProformaAccepted $value = /* values here */
```

### `Components\EventDataProformaRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaRejected
*/
Components\EventDataProformaRejected $value = /* values here */
```

### `Components\EventDataProformaCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaCancelled
*/
Components\EventDataProformaCancelled $value = /* values here */
```

### `Components\EventDataProformaExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaExpired
*/
Components\EventDataProformaExpired $value = /* values here */
```

### `Components\EventDataProformaConvertedToInvoice`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaConvertedToInvoice
*/
Components\EventDataProformaConvertedToInvoice $value = /* values here */
```

### `Components\EventDataProformaNumberAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaNumberAssigned
*/
Components\EventDataProformaNumberAssigned $value = /* values here */
```

### `Components\EventDataProformaMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaMetadataChanged
*/
Components\EventDataProformaMetadataChanged $value = /* values here */
```

### `Components\EventDataProformaEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaEmailSent
*/
Components\EventDataProformaEmailSent $value = /* values here */
```

### `Components\EventDataProformaEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProformaEmailFailed
*/
Components\EventDataProformaEmailFailed $value = /* values here */
```

### `Components\EventDataDeliveryNoteCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteCreated
*/
Components\EventDataDeliveryNoteCreated $value = /* values here */
```

### `Components\EventDataDeliveryNoteUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteUpdated
*/
Components\EventDataDeliveryNoteUpdated $value = /* values here */
```

### `Components\EventDataDeliveryNoteStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteStatusChanged
*/
Components\EventDataDeliveryNoteStatusChanged $value = /* values here */
```

### `Components\EventDataDeliveryNoteSigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteSigned
*/
Components\EventDataDeliveryNoteSigned $value = /* values here */
```

### `Components\EventDataDeliveryNoteConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteConverted
*/
Components\EventDataDeliveryNoteConverted $value = /* values here */
```

### `Components\EventDataDeliveryNoteEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteEmailSent
*/
Components\EventDataDeliveryNoteEmailSent $value = /* values here */
```

### `Components\EventDataDeliveryNoteEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataDeliveryNoteEmailFailed
*/
Components\EventDataDeliveryNoteEmailFailed $value = /* values here */
```

### `Components\EventDataTransportDocumentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentCreated
*/
Components\EventDataTransportDocumentCreated $value = /* values here */
```

### `Components\EventDataTransportDocumentUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentUpdated
*/
Components\EventDataTransportDocumentUpdated $value = /* values here */
```

### `Components\EventDataTransportDocumentIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentIssued
*/
Components\EventDataTransportDocumentIssued $value = /* values here */
```

### `Components\EventDataTransportDocumentModified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentModified
*/
Components\EventDataTransportDocumentModified $value = /* values here */
```

### `Components\EventDataTransportDocumentClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentClosed
*/
Components\EventDataTransportDocumentClosed $value = /* values here */
```

### `Components\EventDataTransportDocumentReopened`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentReopened
*/
Components\EventDataTransportDocumentReopened $value = /* values here */
```

### `Components\EventDataTransportDocumentCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentCancelled
*/
Components\EventDataTransportDocumentCancelled $value = /* values here */
```

### `Components\EventDataTransportDocumentSuperseded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentSuperseded
*/
Components\EventDataTransportDocumentSuperseded $value = /* values here */
```

### `Components\EventDataTransportDocumentEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentEmailSent
*/
Components\EventDataTransportDocumentEmailSent $value = /* values here */
```

### `Components\EventDataTransportDocumentEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTransportDocumentEmailFailed
*/
Components\EventDataTransportDocumentEmailFailed $value = /* values here */
```

### `Components\EventDataPurchaseInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoiceCreated
*/
Components\EventDataPurchaseInvoiceCreated $value = /* values here */
```

### `Components\EventDataPurchaseInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoiceUpdated
*/
Components\EventDataPurchaseInvoiceUpdated $value = /* values here */
```

### `Components\EventDataPurchaseInvoicePaid`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoicePaid
*/
Components\EventDataPurchaseInvoicePaid $value = /* values here */
```

### `Components\EventDataPurchaseInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoiceCancelled
*/
Components\EventDataPurchaseInvoiceCancelled $value = /* values here */
```

### `Components\EventDataPurchaseInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoiceMetadataChanged
*/
Components\EventDataPurchaseInvoiceMetadataChanged $value = /* values here */
```

### `Components\EventDataPurchaseInvoicePaymentRegistered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoicePaymentRegistered
*/
Components\EventDataPurchaseInvoicePaymentRegistered $value = /* values here */
```

### `Components\EventDataPurchaseInvoicePaymentReverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseInvoicePaymentReverted
*/
Components\EventDataPurchaseInvoicePaymentReverted $value = /* values here */
```

### `Components\EventDataRecurringInvoiceCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceCreated
*/
Components\EventDataRecurringInvoiceCreated $value = /* values here */
```

### `Components\EventDataRecurringInvoiceActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceActivated
*/
Components\EventDataRecurringInvoiceActivated $value = /* values here */
```

### `Components\EventDataRecurringInvoicePaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoicePaused
*/
Components\EventDataRecurringInvoicePaused $value = /* values here */
```

### `Components\EventDataRecurringInvoiceUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceUpdated
*/
Components\EventDataRecurringInvoiceUpdated $value = /* values here */
```

### `Components\EventDataRecurringInvoiceDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceDeleted
*/
Components\EventDataRecurringInvoiceDeleted $value = /* values here */
```

### `Components\EventDataRecurringInvoiceCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceCompleted
*/
Components\EventDataRecurringInvoiceCompleted $value = /* values here */
```

### `Components\EventDataRecurringInvoiceExecuted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceExecuted
*/
Components\EventDataRecurringInvoiceExecuted $value = /* values here */
```

### `Components\EventDataRecurringInvoiceFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceFailed
*/
Components\EventDataRecurringInvoiceFailed $value = /* values here */
```

### `Components\EventDataRecurringInvoiceMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceMetadataChanged
*/
Components\EventDataRecurringInvoiceMetadataChanged $value = /* values here */
```

### `Components\EventDataRecurringInvoiceCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataRecurringInvoiceCancelled
*/
Components\EventDataRecurringInvoiceCancelled $value = /* values here */
```

### `Components\EventDataContactCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactCreated
*/
Components\EventDataContactCreated $value = /* values here */
```

### `Components\EventDataContactUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactUpdated
*/
Components\EventDataContactUpdated $value = /* values here */
```

### `Components\EventDataContactArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactArchived
*/
Components\EventDataContactArchived $value = /* values here */
```

### `Components\EventDataContactRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRestored
*/
Components\EventDataContactRestored $value = /* values here */
```

### `Components\EventDataContactDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactDeleted
*/
Components\EventDataContactDeleted $value = /* values here */
```

### `Components\EventDataContactRoleAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRoleAssigned
*/
Components\EventDataContactRoleAssigned $value = /* values here */
```

### `Components\EventDataContactRoleActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRoleActivated
*/
Components\EventDataContactRoleActivated $value = /* values here */
```

### `Components\EventDataContactRoleDeactivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRoleDeactivated
*/
Components\EventDataContactRoleDeactivated $value = /* values here */
```

### `Components\EventDataContactRoleRemoved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRoleRemoved
*/
Components\EventDataContactRoleRemoved $value = /* values here */
```

### `Components\EventDataContactCustomerProfileUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactCustomerProfileUpdated
*/
Components\EventDataContactCustomerProfileUpdated $value = /* values here */
```

### `Components\EventDataContactSupplierProfileUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactSupplierProfileUpdated
*/
Components\EventDataContactSupplierProfileUpdated $value = /* values here */
```

### `Components\EventDataProductCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProductCreated
*/
Components\EventDataProductCreated $value = /* values here */
```

### `Components\EventDataProductUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProductUpdated
*/
Components\EventDataProductUpdated $value = /* values here */
```

### `Components\EventDataProductReplaced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProductReplaced
*/
Components\EventDataProductReplaced $value = /* values here */
```

### `Components\EventDataProductDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProductDeleted
*/
Components\EventDataProductDeleted $value = /* values here */
```

### `Components\EventDataPaymentReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPaymentReceived
*/
Components\EventDataPaymentReceived $value = /* values here */
```

### `Components\EventDataPaymentReversed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPaymentReversed
*/
Components\EventDataPaymentReversed $value = /* values here */
```

### `Components\EventDataTaxMetadataChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaxMetadataChanged
*/
Components\EventDataTaxMetadataChanged $value = /* values here */
```

### `Components\EventDataTaxValidityChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaxValidityChanged
*/
Components\EventDataTaxValidityChanged $value = /* values here */
```

### `Components\EventDataTaxExternalReferenceChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaxExternalReferenceChanged
*/
Components\EventDataTaxExternalReferenceChanged $value = /* values here */
```

### `Components\EventDataSeriesCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesCreated
*/
Components\EventDataSeriesCreated $value = /* values here */
```

### `Components\EventDataSeriesUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesUpdated
*/
Components\EventDataSeriesUpdated $value = /* values here */
```

### `Components\EventDataSeriesDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesDeleted
*/
Components\EventDataSeriesDeleted $value = /* values here */
```

### `Components\EventDataSeriesArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesArchived
*/
Components\EventDataSeriesArchived $value = /* values here */
```

### `Components\EventDataSeriesUnarchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesUnarchived
*/
Components\EventDataSeriesUnarchived $value = /* values here */
```

### `Components\EventDataSeriesMarkedAsDefault`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesMarkedAsDefault
*/
Components\EventDataSeriesMarkedAsDefault $value = /* values here */
```

### `Components\EventDataSeriesDemotedFromDefault`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesDemotedFromDefault
*/
Components\EventDataSeriesDemotedFromDefault $value = /* values here */
```

### `Components\EventDataSeriesYearReset`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesYearReset
*/
Components\EventDataSeriesYearReset $value = /* values here */
```

### `Components\EventDataSeriesMonthReset`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesMonthReset
*/
Components\EventDataSeriesMonthReset $value = /* values here */
```

### `Components\EventDataSeriesNumberConsumed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSeriesNumberConsumed
*/
Components\EventDataSeriesNumberConsumed $value = /* values here */
```

### `Components\EventDataFacturaeFaceSubmitted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFacturaeFaceSubmitted
*/
Components\EventDataFacturaeFaceSubmitted $value = /* values here */
```

### `Components\EventDataFacturaeFaceStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFacturaeFaceStatusChanged
*/
Components\EventDataFacturaeFaceStatusChanged $value = /* values here */
```

### `Components\EventDataFacturaeFaceCancellationRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFacturaeFaceCancellationRequested
*/
Components\EventDataFacturaeFaceCancellationRequested $value = /* values here */
```

### `Components\EventDataPayoutReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPayoutReconciled
*/
Components\EventDataPayoutReconciled $value = /* values here */
```

### `Components\EventDataEmployeeCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataEmployeeCreated
*/
Components\EventDataEmployeeCreated $value = /* values here */
```

### `Components\EventDataEmployeeUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataEmployeeUpdated
*/
Components\EventDataEmployeeUpdated $value = /* values here */
```

### `Components\EventDataEmployeeDeactivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataEmployeeDeactivated
*/
Components\EventDataEmployeeDeactivated $value = /* values here */
```

### `Components\EventDataEmployeeInvited`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataEmployeeInvited
*/
Components\EventDataEmployeeInvited $value = /* values here */
```

### `Components\EventDataTimeEntryRecorded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTimeEntryRecorded
*/
Components\EventDataTimeEntryRecorded $value = /* values here */
```

### `Components\EventDataTimeEntryCorrected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTimeEntryCorrected
*/
Components\EventDataTimeEntryCorrected $value = /* values here */
```

### `Components\EventDataAbsenceRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAbsenceRequested
*/
Components\EventDataAbsenceRequested $value = /* values here */
```

### `Components\EventDataAbsenceApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAbsenceApproved
*/
Components\EventDataAbsenceApproved $value = /* values here */
```

### `Components\EventDataAbsenceRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAbsenceRejected
*/
Components\EventDataAbsenceRejected $value = /* values here */
```

### `Components\EventDataMonthlyRegisterClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataMonthlyRegisterClosed
*/
Components\EventDataMonthlyRegisterClosed $value = /* values here */
```

### `Components\EventDataAutomationRuleActivated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRuleActivated
*/
Components\EventDataAutomationRuleActivated $value = /* values here */
```

### `Components\EventDataAutomationRulePaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRulePaused
*/
Components\EventDataAutomationRulePaused $value = /* values here */
```

### `Components\EventDataAutomationRuleAutoPaused`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRuleAutoPaused
*/
Components\EventDataAutomationRuleAutoPaused $value = /* values here */
```

### `Components\EventDataAutomationRunStarted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRunStarted
*/
Components\EventDataAutomationRunStarted $value = /* values here */
```

### `Components\EventDataAutomationRunCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRunCompleted
*/
Components\EventDataAutomationRunCompleted $value = /* values here */
```

### `Components\EventDataAutomationRunFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRunFailed
*/
Components\EventDataAutomationRunFailed $value = /* values here */
```

### `Components\EventDataAutomationRunStepDeadLettered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataAutomationRunStepDeadLettered
*/
Components\EventDataAutomationRunStepDeadLettered $value = /* values here */
```

### `Components\EventDataOrderReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataOrderReceived
*/
Components\EventDataOrderReceived $value = /* values here */
```

### `Components\EventDataOrderInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataOrderInvoiced
*/
Components\EventDataOrderInvoiced $value = /* values here */
```

### `Components\EventDataOrderRefunded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataOrderRefunded
*/
Components\EventDataOrderRefunded $value = /* values here */
```

### `Components\EventDataSalesOrderCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderCreated
*/
Components\EventDataSalesOrderCreated $value = /* values here */
```

### `Components\EventDataSalesOrderUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderUpdated
*/
Components\EventDataSalesOrderUpdated $value = /* values here */
```

### `Components\EventDataSalesOrderConfirmed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderConfirmed
*/
Components\EventDataSalesOrderConfirmed $value = /* values here */
```

### `Components\EventDataSalesOrderPartiallyServed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderPartiallyServed
*/
Components\EventDataSalesOrderPartiallyServed $value = /* values here */
```

### `Components\EventDataSalesOrderServed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderServed
*/
Components\EventDataSalesOrderServed $value = /* values here */
```

### `Components\EventDataSalesOrderPartiallyInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderPartiallyInvoiced
*/
Components\EventDataSalesOrderPartiallyInvoiced $value = /* values here */
```

### `Components\EventDataSalesOrderInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderInvoiced
*/
Components\EventDataSalesOrderInvoiced $value = /* values here */
```

### `Components\EventDataSalesOrderCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderCancelled
*/
Components\EventDataSalesOrderCancelled $value = /* values here */
```

### `Components\EventDataSalesOrderClosed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderClosed
*/
Components\EventDataSalesOrderClosed $value = /* values here */
```

### `Components\EventDataSalesOrderEmailSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderEmailSent
*/
Components\EventDataSalesOrderEmailSent $value = /* values here */
```

### `Components\EventDataSalesOrderEmailFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSalesOrderEmailFailed
*/
Components\EventDataSalesOrderEmailFailed $value = /* values here */
```

### `Components\EventDataPurchaseOrderCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderCreated
*/
Components\EventDataPurchaseOrderCreated $value = /* values here */
```

### `Components\EventDataPurchaseOrderSent`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderSent
*/
Components\EventDataPurchaseOrderSent $value = /* values here */
```

### `Components\EventDataPurchaseOrderConfirmed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderConfirmed
*/
Components\EventDataPurchaseOrderConfirmed $value = /* values here */
```

### `Components\EventDataPurchaseOrderPartiallyReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderPartiallyReceived
*/
Components\EventDataPurchaseOrderPartiallyReceived $value = /* values here */
```

### `Components\EventDataPurchaseOrderReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderReceived
*/
Components\EventDataPurchaseOrderReceived $value = /* values here */
```

### `Components\EventDataPurchaseOrderBilled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderBilled
*/
Components\EventDataPurchaseOrderBilled $value = /* values here */
```

### `Components\EventDataPurchaseOrderCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderCancelled
*/
Components\EventDataPurchaseOrderCancelled $value = /* values here */
```

### `Components\EventDataPurchaseOrderOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseOrderOverdue
*/
Components\EventDataPurchaseOrderOverdue $value = /* values here */
```

### `Components\EventDataGoodsReceiptCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataGoodsReceiptCreated
*/
Components\EventDataGoodsReceiptCreated $value = /* values here */
```

### `Components\EventDataGoodsReceiptPosted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataGoodsReceiptPosted
*/
Components\EventDataGoodsReceiptPosted $value = /* values here */
```

### `Components\EventDataGoodsReceiptCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataGoodsReceiptCancelled
*/
Components\EventDataGoodsReceiptCancelled $value = /* values here */
```

### `Components\EventDataWarehouseCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataWarehouseCreated
*/
Components\EventDataWarehouseCreated $value = /* values here */
```

### `Components\EventDataWarehouseUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataWarehouseUpdated
*/
Components\EventDataWarehouseUpdated $value = /* values here */
```

### `Components\EventDataWarehouseArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataWarehouseArchived
*/
Components\EventDataWarehouseArchived $value = /* values here */
```

### `Components\EventDataStockReservationCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockReservationCreated
*/
Components\EventDataStockReservationCreated $value = /* values here */
```

### `Components\EventDataStockReservationReleased`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockReservationReleased
*/
Components\EventDataStockReservationReleased $value = /* values here */
```

### `Components\EventDataStockReservationConsumed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockReservationConsumed
*/
Components\EventDataStockReservationConsumed $value = /* values here */
```

### `Components\EventDataStockTransferDispatched`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockTransferDispatched
*/
Components\EventDataStockTransferDispatched $value = /* values here */
```

### `Components\EventDataStockTransferReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockTransferReceived
*/
Components\EventDataStockTransferReceived $value = /* values here */
```

### `Components\EventDataStockTransferCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataStockTransferCancelled
*/
Components\EventDataStockTransferCancelled $value = /* values here */
```

### `Components\EventDataFulfilmentPrepared`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFulfilmentPrepared
*/
Components\EventDataFulfilmentPrepared $value = /* values here */
```

### `Components\EventDataFulfilmentHandedOver`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFulfilmentHandedOver
*/
Components\EventDataFulfilmentHandedOver $value = /* values here */
```

### `Components\EventDataFulfilmentInTransit`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFulfilmentInTransit
*/
Components\EventDataFulfilmentInTransit $value = /* values here */
```

### `Components\EventDataFulfilmentDelivered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFulfilmentDelivered
*/
Components\EventDataFulfilmentDelivered $value = /* values here */
```

### `Components\EventDataFulfilmentFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFulfilmentFailed
*/
Components\EventDataFulfilmentFailed $value = /* values here */
```

### `Components\EventDataReturnRequested`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataReturnRequested
*/
Components\EventDataReturnRequested $value = /* values here */
```

### `Components\EventDataReturnApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataReturnApproved
*/
Components\EventDataReturnApproved $value = /* values here */
```

### `Components\EventDataReturnReceived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataReturnReceived
*/
Components\EventDataReturnReceived $value = /* values here */
```

### `Components\EventDataReturnRefunded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataReturnRefunded
*/
Components\EventDataReturnRefunded $value = /* values here */
```

### `Components\EventDataReturnRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataReturnRejected
*/
Components\EventDataReturnRejected $value = /* values here */
```

### `Components\EventDataTaskCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskCreated
*/
Components\EventDataTaskCreated $value = /* values here */
```

### `Components\EventDataTaskUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskUpdated
*/
Components\EventDataTaskUpdated $value = /* values here */
```

### `Components\EventDataTaskDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskDeleted
*/
Components\EventDataTaskDeleted $value = /* values here */
```

### `Components\EventDataTaskStatusChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskStatusChanged
*/
Components\EventDataTaskStatusChanged $value = /* values here */
```

### `Components\EventDataTaskCompleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskCompleted
*/
Components\EventDataTaskCompleted $value = /* values here */
```

### `Components\EventDataTaskAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskAssigned
*/
Components\EventDataTaskAssigned $value = /* values here */
```

### `Components\EventDataTaskUnassigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskUnassigned
*/
Components\EventDataTaskUnassigned $value = /* values here */
```

### `Components\EventDataTaskMoved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskMoved
*/
Components\EventDataTaskMoved $value = /* values here */
```

### `Components\EventDataTaskDueSoon`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskDueSoon
*/
Components\EventDataTaskDueSoon $value = /* values here */
```

### `Components\EventDataTaskOverdue`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskOverdue
*/
Components\EventDataTaskOverdue $value = /* values here */
```

### `Components\EventDataTaskCommentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskCommentCreated
*/
Components\EventDataTaskCommentCreated $value = /* values here */
```

### `Components\EventDataTaskCommentUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskCommentUpdated
*/
Components\EventDataTaskCommentUpdated $value = /* values here */
```

### `Components\EventDataTaskCommentDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskCommentDeleted
*/
Components\EventDataTaskCommentDeleted $value = /* values here */
```

### `Components\EventDataTaskTimeEntryCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskTimeEntryCreated
*/
Components\EventDataTaskTimeEntryCreated $value = /* values here */
```

### `Components\EventDataTaskTimeEntryUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskTimeEntryUpdated
*/
Components\EventDataTaskTimeEntryUpdated $value = /* values here */
```

### `Components\EventDataTaskTimeEntryDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskTimeEntryDeleted
*/
Components\EventDataTaskTimeEntryDeleted $value = /* values here */
```

### `Components\EventDataTaskTimeEntryInvoiced`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaskTimeEntryInvoiced
*/
Components\EventDataTaskTimeEntryInvoiced $value = /* values here */
```

### `Components\EventDataProjectCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProjectCreated
*/
Components\EventDataProjectCreated $value = /* values here */
```

### `Components\EventDataProjectUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProjectUpdated
*/
Components\EventDataProjectUpdated $value = /* values here */
```

### `Components\EventDataProjectArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProjectArchived
*/
Components\EventDataProjectArchived $value = /* values here */
```

### `Components\EventDataProjectDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataProjectDeleted
*/
Components\EventDataProjectDeleted $value = /* values here */
```

### `Components\EventDataPackCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPackCreated
*/
Components\EventDataPackCreated $value = /* values here */
```

### `Components\EventDataPackUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPackUpdated
*/
Components\EventDataPackUpdated $value = /* values here */
```

### `Components\EventDataPackArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPackArchived
*/
Components\EventDataPackArchived $value = /* values here */
```

### `Components\EventDataPackRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPackRestored
*/
Components\EventDataPackRestored $value = /* values here */
```

### `Components\EventDataPackDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPackDeleted
*/
Components\EventDataPackDeleted $value = /* values here */
```

### `Components\EventDataPromotionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionCreated
*/
Components\EventDataPromotionCreated $value = /* values here */
```

### `Components\EventDataPromotionUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionUpdated
*/
Components\EventDataPromotionUpdated $value = /* values here */
```

### `Components\EventDataPromotionStarted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionStarted
*/
Components\EventDataPromotionStarted $value = /* values here */
```

### `Components\EventDataPromotionEnded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionEnded
*/
Components\EventDataPromotionEnded $value = /* values here */
```

### `Components\EventDataPromotionCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionCancelled
*/
Components\EventDataPromotionCancelled $value = /* values here */
```

### `Components\EventDataPromotionDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPromotionDeleted
*/
Components\EventDataPromotionDeleted $value = /* values here */
```

### `Components\EventDataPriceListCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPriceListCreated
*/
Components\EventDataPriceListCreated $value = /* values here */
```

### `Components\EventDataPriceListUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPriceListUpdated
*/
Components\EventDataPriceListUpdated $value = /* values here */
```

### `Components\EventDataPriceListDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPriceListDeleted
*/
Components\EventDataPriceListDeleted $value = /* values here */
```

### `Components\EventDataPriceListItemUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPriceListItemUpdated
*/
Components\EventDataPriceListItemUpdated $value = /* values here */
```

### `Components\EventDataPriceListItemDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPriceListItemDeleted
*/
Components\EventDataPriceListItemDeleted $value = /* values here */
```

### `Components\EventDataPurchaseReceiptIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseReceiptIssued
*/
Components\EventDataPurchaseReceiptIssued $value = /* values here */
```

### `Components\EventDataPurchaseReceiptVoided`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPurchaseReceiptVoided
*/
Components\EventDataPurchaseReceiptVoided $value = /* values here */
```

### `Components\EventDataSelfBilledInvoiceIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSelfBilledInvoiceIssued
*/
Components\EventDataSelfBilledInvoiceIssued $value = /* values here */
```

### `Components\EventDataSelfBilledInvoiceAccepted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSelfBilledInvoiceAccepted
*/
Components\EventDataSelfBilledInvoiceAccepted $value = /* values here */
```

### `Components\EventDataSelfBilledInvoiceRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSelfBilledInvoiceRejected
*/
Components\EventDataSelfBilledInvoiceRejected $value = /* values here */
```

### `Components\EventDataSelfBilledInvoiceAnnulled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSelfBilledInvoiceAnnulled
*/
Components\EventDataSelfBilledInvoiceAnnulled $value = /* values here */
```

### `Components\EventDataBankAccountCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankAccountCreated
*/
Components\EventDataBankAccountCreated $value = /* values here */
```

### `Components\EventDataBankAccountUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankAccountUpdated
*/
Components\EventDataBankAccountUpdated $value = /* values here */
```

### `Components\EventDataBankAccountArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankAccountArchived
*/
Components\EventDataBankAccountArchived $value = /* values here */
```

### `Components\EventDataBankAccountDefaultChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankAccountDefaultChanged
*/
Components\EventDataBankAccountDefaultChanged $value = /* values here */
```

### `Components\EventDataBankStatementImported`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankStatementImported
*/
Components\EventDataBankStatementImported $value = /* values here */
```

### `Components\EventDataBankStatementDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankStatementDeleted
*/
Components\EventDataBankStatementDeleted $value = /* values here */
```

### `Components\EventDataBankTransactionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionCreated
*/
Components\EventDataBankTransactionCreated $value = /* values here */
```

### `Components\EventDataBankTransactionBooked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionBooked
*/
Components\EventDataBankTransactionBooked $value = /* values here */
```

### `Components\EventDataBankTransactionIgnored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionIgnored
*/
Components\EventDataBankTransactionIgnored $value = /* values here */
```

### `Components\EventDataBankTransactionRestored`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionRestored
*/
Components\EventDataBankTransactionRestored $value = /* values here */
```

### `Components\EventDataBankTransactionDivided`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionDivided
*/
Components\EventDataBankTransactionDivided $value = /* values here */
```

### `Components\EventDataBankTransactionReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionReconciled
*/
Components\EventDataBankTransactionReconciled $value = /* values here */
```

### `Components\EventDataBankTransactionUnreconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionUnreconciled
*/
Components\EventDataBankTransactionUnreconciled $value = /* values here */
```

### `Components\EventDataBankConnectionCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankConnectionCreated
*/
Components\EventDataBankConnectionCreated $value = /* values here */
```

### `Components\EventDataBankConnectionExpiring`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankConnectionExpiring
*/
Components\EventDataBankConnectionExpiring $value = /* values here */
```

### `Components\EventDataBankConnectionReauthorizationRequired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankConnectionReauthorizationRequired
*/
Components\EventDataBankConnectionReauthorizationRequired $value = /* values here */
```

### `Components\EventDataBankConnectionRevoked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankConnectionRevoked
*/
Components\EventDataBankConnectionRevoked $value = /* values here */
```

### `Components\EventDataBankConnectionSyncFailed`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankConnectionSyncFailed
*/
Components\EventDataBankConnectionSyncFailed $value = /* values here */
```

### `Components\EventDataBankRuleCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankRuleCreated
*/
Components\EventDataBankRuleCreated $value = /* values here */
```

### `Components\EventDataBankRuleUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankRuleUpdated
*/
Components\EventDataBankRuleUpdated $value = /* values here */
```

### `Components\EventDataBankRuleDeleted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankRuleDeleted
*/
Components\EventDataBankRuleDeleted $value = /* values here */
```

### `Components\EventDataBankRuleReordered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankRuleReordered
*/
Components\EventDataBankRuleReordered $value = /* values here */
```

### `Components\EventDataBankTransactionCategorized`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankTransactionCategorized
*/
Components\EventDataBankTransactionCategorized $value = /* values here */
```

### `Components\EventDataTreasuryAlertTriggered`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTreasuryAlertTriggered
*/
Components\EventDataTreasuryAlertTriggered $value = /* values here */
```

### `Components\EventDataTreasuryAlertResolved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTreasuryAlertResolved
*/
Components\EventDataTreasuryAlertResolved $value = /* values here */
```

### `Components\EventDataSepaMandateCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaMandateCreated
*/
Components\EventDataSepaMandateCreated $value = /* values here */
```

### `Components\EventDataSepaMandateSigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaMandateSigned
*/
Components\EventDataSepaMandateSigned $value = /* values here */
```

### `Components\EventDataSepaMandateRevoked`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaMandateRevoked
*/
Components\EventDataSepaMandateRevoked $value = /* values here */
```

### `Components\EventDataSepaBatchCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaBatchCreated
*/
Components\EventDataSepaBatchCreated $value = /* values here */
```

### `Components\EventDataSepaBatchIssued`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaBatchIssued
*/
Components\EventDataSepaBatchIssued $value = /* values here */
```

### `Components\EventDataSepaBatchSettled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaBatchSettled
*/
Components\EventDataSepaBatchSettled $value = /* values here */
```

### `Components\EventDataSepaBatchReturned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaBatchReturned
*/
Components\EventDataSepaBatchReturned $value = /* values here */
```

### `Components\EventDataSepaBatchCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataSepaBatchCancelled
*/
Components\EventDataSepaBatchCancelled $value = /* values here */
```

### `Components\EventDataBankSettlementDetected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankSettlementDetected
*/
Components\EventDataBankSettlementDetected $value = /* values here */
```

### `Components\EventDataTaxReportPaymentRecorded`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataTaxReportPaymentRecorded
*/
Components\EventDataTaxReportPaymentRecorded $value = /* values here */
```

### `Components\EventDataBankPaymentCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentCreated
*/
Components\EventDataBankPaymentCreated $value = /* values here */
```

### `Components\EventDataBankPaymentApproved`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentApproved
*/
Components\EventDataBankPaymentApproved $value = /* values here */
```

### `Components\EventDataBankPaymentCancelled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentCancelled
*/
Components\EventDataBankPaymentCancelled $value = /* values here */
```

### `Components\EventDataBankPaymentExecuted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentExecuted
*/
Components\EventDataBankPaymentExecuted $value = /* values here */
```

### `Components\EventDataBankPaymentRejected`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentRejected
*/
Components\EventDataBankPaymentRejected $value = /* values here */
```

### `Components\EventDataBankPaymentExpired`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentExpired
*/
Components\EventDataBankPaymentExpired $value = /* values here */
```

### `Components\EventDataBankPaymentReconciled`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataBankPaymentReconciled
*/
Components\EventDataBankPaymentReconciled $value = /* values here */
```

### `Components\EventDataConfigurationChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataConfigurationChanged
*/
Components\EventDataConfigurationChanged $value = /* values here */
```

### `Components\EventDataContactPersonArchived`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactPersonArchived
*/
Components\EventDataContactPersonArchived $value = /* values here */
```

### `Components\EventDataContactPersonCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactPersonCreated
*/
Components\EventDataContactPersonCreated $value = /* values here */
```

### `Components\EventDataContactPersonMerged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactPersonMerged
*/
Components\EventDataContactPersonMerged $value = /* values here */
```

### `Components\EventDataContactPersonUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactPersonUpdated
*/
Components\EventDataContactPersonUpdated $value = /* values here */
```

### `Components\EventDataContactRelationshipChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataContactRelationshipChanged
*/
Components\EventDataContactRelationshipChanged $value = /* values here */
```

### `Components\EventDataCrmAccessPolicyChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataCrmAccessPolicyChanged
*/
Components\EventDataCrmAccessPolicyChanged $value = /* values here */
```

### `Components\EventDataCrmSalesTeamChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataCrmSalesTeamChanged
*/
Components\EventDataCrmSalesTeamChanged $value = /* values here */
```

### `Components\EventDataFieldValuesChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataFieldValuesChanged
*/
Components\EventDataFieldValuesChanged $value = /* values here */
```

### `Components\EventDataLeadAssigned`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadAssigned
*/
Components\EventDataLeadAssigned $value = /* values here */
```

### `Components\EventDataLeadConsentChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadConsentChanged
*/
Components\EventDataLeadConsentChanged $value = /* values here */
```

### `Components\EventDataLeadConverted`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadConverted
*/
Components\EventDataLeadConverted $value = /* values here */
```

### `Components\EventDataLeadCreated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadCreated
*/
Components\EventDataLeadCreated $value = /* values here */
```

### `Components\EventDataLeadDisqualified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadDisqualified
*/
Components\EventDataLeadDisqualified $value = /* values here */
```

### `Components\EventDataLeadQualified`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadQualified
*/
Components\EventDataLeadQualified $value = /* values here */
```

### `Components\EventDataLeadReopened`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadReopened
*/
Components\EventDataLeadReopened $value = /* values here */
```

### `Components\EventDataLeadScoreRecalculated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadScoreRecalculated
*/
Components\EventDataLeadScoreRecalculated $value = /* values here */
```

### `Components\EventDataLeadStageChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadStageChanged
*/
Components\EventDataLeadStageChanged $value = /* values here */
```

### `Components\EventDataLeadUpdated`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataLeadUpdated
*/
Components\EventDataLeadUpdated $value = /* values here */
```

### `Components\EventDataOpportunityChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataOpportunityChanged
*/
Components\EventDataOpportunityChanged $value = /* values here */
```

### `Components\EventDataPipelineChanged`

```php
/**
* @var \Factuarea\Sdk\Models\Components\EventDataPipelineChanged
*/
Components\EventDataPipelineChanged $value = /* values here */
```


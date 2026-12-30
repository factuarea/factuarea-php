# Changelog

All notable changes to the Factuarea PHP SDK are documented here. This project
adheres to [Semantic Versioning](https://semver.org/). The SDK pins the
`Factuarea-Version` it was generated against and sends it on every request.

## [0.17.0] — 2026-12-30

Adds the CRM, the activities of a company to its expenses, the documents above the
plan limit, the price of the additional tax IDs by tier and the welcome discount of
managed accounts, on top of `0.16.0`. The spec declares **1348 operations** over
**1079 paths** (+180 / −0; 1262 operations under `/companies/{company}`, 75 under
`/accounts/{account}`, 11 at the root) and every one of them has a typed method.
25 resource classes, 992 component models and 722 operation models are added. No
method or class is removed or renamed; eleven signatures change and three enum
values are withdrawn, see below. The default `Factuarea-Version` is unchanged
(`2026-10-01`). In `0.x` a breaking change travels in a `minor`.

### Added: CRM

177 operations in 23 resource classes. Access depends on the plan of the company:
leads, people, activities, forms, documents, custom fields, imports and exports
start at Esencial; opportunities, pipelines, forecast, sales goals, sales teams,
saved views and the list of access policies start at Profesional. The methods take
the name of the operation in the contract, most of them without the `publicApiV1`
prefix:

- Leads: `crmContactLeads` (`crmAssignLead`, `crmBulkUpdateLeads`,
  `crmChangeLeadStage`, `crmDisqualifyLead`, `crmExportLeadData`, `crmFindLead`,
  `crmGetLeadHistory`, `crmGetLeadStats`, `crmPreviewLeadErasure`,
  `crmQualifyLead`, `crmRecordLeadConsent`, `crmReopenLead`, `crmUpdateLead`).
- People and their relationships: `crmContactPeople` (`crmContactPeopleArchive`,
  `crmContactPeopleCreate`, `crmContactPeopleDuplicates`,
  `crmContactPeopleIndex`, `crmContactPeopleInteractions`,
  `crmContactPeopleMerge`, `crmContactPeopleMergePreview`,
  `crmContactPeopleNormalize`, `crmContactPeopleOptions`,
  `crmContactPeopleRelationships`, `crmContactPeopleShow`,
  `crmContactPeopleUpdate`).
- Activities, comments and attachments: `crmActivities`
  (`crmCommentCrmActivity`, `crmCreateCrmActivity`,
  `crmDeleteCrmActivityAttachment`, `crmDownloadCrmActivityAttachment`,
  `crmGetActivityResponseSla`, `crmGetCrmActivity`,
  `crmGetCrmActivityCreateOriginal`, `crmListCrmActivities`, `crmLogCrmEmail`,
  `crmTransitionCrmActivity`, `crmUpdateCrmActivity`,
  `crmUploadCrmActivityAttachment`, `publicApiV1CrmActivitiesStats`).
- Tasks linked to a record: `crmTaskLinks` (`crmCreateLinkedCrmTask`,
  `crmGetCrmTaskActionAvailability`, `crmListLinkedCrmTasks`,
  `crmUnlinkCrmTask`, `crmUpdateLinkedCrmTask`).
- Private documents: `crmDocuments` (`crmArchiveCommercialDocument`,
  `crmDownloadCommercialDocument`, `crmGetCommercialDocument`,
  `crmGetCommercialDocumentRestoreOriginal`, `crmGetInvoiceConversionOriginal`,
  `crmLinkCommercialDocument`, `crmListCommercialDocuments`,
  `crmRenameCommercialDocument`, `crmReplaceCommercialDocumentVersion`,
  `crmRestoreCommercialDocument`, `crmRevokeCommercialDocumentShare`,
  `crmShareCommercialDocument`, `crmUploadCommercialDocument`).
- Website forms: `crmCaptureForms` (`crmGetCaptureForm`, `crmGetCaptureMetrics`,
  `crmGetCaptureMetricsSummary`, `crmGetOriginalCaptureFormSave`,
  `crmListCaptureForms`, `crmPrepareCaptureFormSave`, `crmPublishCaptureForm`,
  `crmReauthorizeCaptureForm`, `crmRotateCaptureAccess`, `crmSaveCaptureForm`).
- Submissions of the forms: `crmCaptureSubmissions`
  (`crmGetServiceFormSubmission`, `crmListCaptureSubmissions`,
  `crmReplayCaptureSubmission`, `crmSubmitAuthenticatedCapture`).
- Make webhooks: `crmMakeWebhooks` (`attachCrmMakeWebhook`,
  `detachCrmMakeWebhook`, `getCrmMakeWebhookOriginal`,
  `prepareCrmMakeWebhookVerification`).
- Custom fields: `crmConfiguration` (`crmConfigurationArchiveFieldDefinition`,
  `crmConfigurationEnableContactLifecycle`,
  `crmConfigurationExportCrmFieldValues`, `crmConfigurationGetCrmFieldValues`,
  `crmConfigurationGetCrmOptions`, `crmConfigurationListCrmConfiguration`,
  `crmConfigurationPreviewCrmFieldValues`,
  `crmConfigurationReplaceCrmFieldValues`,
  `crmConfigurationSaveFieldDefinition`, `crmConfigurationSaveFieldOption`).
- Spreadsheet imports: `crmSpreadsheetImports`
  (`publicApiV1CrmSpreadsheetImportsApply`,
  `publicApiV1CrmSpreadsheetImportsApplyOriginal`,
  `publicApiV1CrmSpreadsheetImportsPreview`,
  `publicApiV1CrmSpreadsheetImportsRecoveryPreview`,
  `publicApiV1CrmSpreadsheetImportsShow`).
- Record exports: `crmEntityExports` (`publicApiV1CrmEntityExportsDownload`,
  `publicApiV1CrmEntityExportsRequest`, `publicApiV1CrmEntityExportsShow`).
- Access of the key: `crmAccessContext` (`crmGetCrmAccessContext`).
- Access of an OAuth token: `crmCredentialContext`
  (`crmGetOAuthCredentialContext`).
- Access policies: `crmAccessPolicies` (`crmListCrmAccessPolicies`,
  `crmSetCrmAccessPolicy`).
- Sales teams: `crmSalesTeams` (`crmArchiveSalesTeam`, `crmCreateSalesTeam`,
  `crmGetSalesTeam`, `crmListSalesTeams`, `crmSetSalesTeamMember`,
  `crmUpdateSalesTeam`).
- Pipelines, stages, loss reasons and stage guides: `crmPipelines`
  (`archivePipeline`, `archivePipelineStage`, `createCrmStagePlaybook`,
  `createPipeline`, `findCrmStagePlaybook`, `getPipeline`, `listPipelines`,
  `previewStageRemap`, `publishCrmStagePlaybook`, `reorderPipelineStages`,
  `saveCrmStagePlaybook`, `saveLossReason`, `savePipelineStage`,
  `saveStageHealthConfiguration`, `updatePipeline`).
- Opportunities: `crmOpportunities` (`crmBulkUpdateOpportunities`,
  `crmCloseOpportunity`, `crmCreateOpportunity`, `crmExportOpportunities`,
  `crmGetOpportunity`, `crmGetOpportunityCreateOriginal`,
  `crmGetOpportunityStageOriginal`, `crmListOpportunities`,
  `crmMoveOpportunityStage`, `crmReopenOpportunity`,
  `crmSetOpportunityParticipants`, `crmUpdateOpportunity`,
  `publicApiV1CrmOpportunitiesTimeline`, `publicApiV1CrmOpportunitiesTrend`).
- Lines of an opportunity: `crmOpportunityLineItems` (`crmAddOpportunityLine`,
  `crmGetAddOpportunityLineOriginal`, `crmGetOpportunityLineTotals`,
  `crmGetOpportunityQuotePreview`, `crmGetRemoveOpportunityLineOriginal`,
  `crmGetReplaceOpportunityLinesOriginal`,
  `crmGetUpdateOpportunityLineOriginal`, `crmRemoveOpportunityLine`,
  `crmReplaceOpportunityLines`, `crmUpdateOpportunityLine`).
- Quotes and documents of an opportunity: `crmOpportunitydocuments`
  (`crmConvertOpportunityQuoteToInvoice`, `crmCreateOpportunityQuote`,
  `crmGetOpportunityFinancialSummary`, `crmLinkOpportunityDocument`,
  `crmListOpportunityDocumentCandidates`, `crmListOpportunityDocuments`,
  `crmUnlinkOpportunityDocument`).
- Forecast, funnel and stalled opportunities: `crmForecast`
  (`exportCrmInsights`, `getCrmForecast`, `getCrmSalesInsights`,
  `listStalledOpportunities`).
- Forecast series, stage flow and report export: `crmInsights`
  (`publicApiV1CrmInsightsExportDownload`, `publicApiV1CrmInsightsExportStatus`,
  `publicApiV1CrmInsightsForecastSeries`, `publicApiV1CrmInsightsStageFlow`).
- Sales goals and health of an opportunity: `crmSalesGoals`
  (`crmArchiveSalesGoal`, `crmCreateSalesGoal`, `crmGetOpportunityHealth`,
  `crmGetSalesGoalDrillThrough`, `crmGetSalesGoalProgress`, `crmListSalesGoals`,
  `crmUpdateSalesGoal`, `publicApiV1CrmSalesGoalsBreakdown`,
  `publicApiV1CrmSalesGoalsSeries`).
- Saved views: `crmSavedViews` (`crmSavedViewsDelete`, `crmSavedViewsEvaluate`,
  `crmSavedViewsExport`, `crmSavedViewsGet`, `crmSavedViewsGetCreateReceipt`,
  `crmSavedViewsGetDeleteReceipt`, `crmSavedViewsGetExport`,
  `crmSavedViewsGetUpdateReceipt`, `crmSavedViewsList`,
  `crmSavedViewsRecoverExport`, `crmSavedViewsSave`, `crmSavedViewsUpdate`).

How they differ from the rest of the SDK:

- **They are not retried.** The contract asks for it, so a `429`, a `5xx` or a
  dropped connection is raised at the first attempt. Repeat the call with the same
  `Idempotency-Key`. The methods that end in `Original` or `Receipt` tell what
  happened with a write whose answer was lost, without repeating it. The status and
  the download of a report export (`crmInsights`) are the exception: they retry.
- **`PageIterator` only reads the listings of forms and submissions.** The others are
  paged by hand: most nest the page in `data` (`$response->object->data->items` and
  `->nextCursor`) and take `cursor`; people and private documents take `page`.
- **`crmCredentialContext->crmGetOAuthCredentialContext()` takes an OAuth access
  token** as its first argument (`CrmGetOAuthCredentialContextSecurity`): the API
  does not accept an API key there. Every other operation uses the key of the client.
- Time zones are plain strings, such as `Europe/Madrid`.

The CRM also adds 21 webhook events (`lead.*`, `contact_person.*`,
`contact_relationship.changed`, `opportunity.changed`, `pipeline.changed`,
`configuration.changed`, `field_values.changed`, `crm_access_policy.changed` and
`crm_sales_team.changed`) and the enum values that name its scopes, automation
actions, agenda items and task links. Some of those values belong to features that
no published operation uses yet.

### Added: activities and deducted VAT of an expense

- **Activities of a company.**
  `companyActivities->publicApiV1CompanyActivitiesList()` returns every
  `CompanyActivity` of the company, archived ones included and without
  pagination. Its scope is `purchase_invoices:read`. Activities are managed in the
  app; the API only reads them.
- **The activity of an expense.** `CreatePurchaseInvoiceRequest` and
  `UpdatePurchaseInvoiceRequest` take `activityId`, for an expense of one
  activity, or `isCommonExpense`, for one shared by several. `PurchaseInvoice`
  returns both, and `commonVatPercentage` with the share of the VAT that the
  company deducts on its shared expenses.
- **The deducted share of the VAT of a line.** The lines of both requests take
  `vatDeductiblePercentage`, from 0 to 100, and `PurchaseInvoiceLine` returns it. A
  partly deductible expense no longer needs two lines. `null` means that nobody
  stated a share, which is not the same as 100.
- **Two filters** in `purchaseInvoices->publicApiV1PurchaseInvoicesList()`:
  `activityId`, which also takes `none`, and `isCommonExpense`.
- **Rejections.** Creating or updating an expense can answer `422`
  `common_vat_percentage_required` (the year has no percentage for shared
  expenses), `vat_deductibility_conflict` (a line sends `vatDeductible` and a
  percentage that contradict each other) and `business_rule_violation` with the
  subcode `invalid_expense_activity`.

### Added: prices, documents and contacts

- **Documents above the plan limit**:
  `account->publicApiV1AccountDocumentOverage()` reads, for every company in the
  scope of the key, the documents of its annual window, the limit, the ones above
  it, their price and the amount still to be settled (`AccountDocumentOverage`,
  `AccountDocumentOverageCompany`, `AccountDocumentOverageWindow`,
  `AccountDocumentOverageMode`, `AccountDocumentOverageReason`,
  `AccountDocumentOverageObject`, `CompanyMode`, `CompanyReason`).
  `AccountBilling::$documentOverage` carries the summary and the price of each
  plan (`DocumentOverage`, `Rate`, `AccountBillingMode`, `AccountBillingReason`).
- **Seat prices by tier**: `pricing` in `AdditionalNifSeats` and in the
  `gestoriaSeats` of `AccountBilling` (`AdditionalNifPricing`,
  `AdditionalNifPricingInterval`, `Model`, `Tier`, `AdditionalNifTierBreakdownRow`).
  `CompanySeatChargePreview` gains `marginalUnitAmountCents`, `tierBreakdown` and
  `estimated`; `AdditionalNifSeatChangePreview` gains those three plus
  `releasedTierBreakdown` and `monthlySavingCents`.
- **Managed accounts**: `welcomeOffer`, the welcome discount of the account
  (`ManagedAccountWelcomeOffer`, `ManagedAccountWithClaimWelcomeOffer`,
  `ManagedAccountPlanChangePreviewWelcomeOffer`,
  `ManagedAccountProvisioningPreviewWelcomeOffer`,
  `ManagedAccountImportRowWelcomeOffer`, `ManagedAccountImportWelcomeOffer`), and
  `pricingModel` in the previews of a new account, a plan change and an import
  (`ManagedAccountProvisioningPreviewPricingModel`,
  `ManagedAccountPlanChangePreviewPricingModel`,
  `ManagedAccountImportPreviewPricingModel`). The preview of a new account takes
  the `taxId` of the holder and answers `accountMonthlyAmountCents` and
  `additionalNifNextCents`.
- **A new account webhook event**, `account.document_quota_threshold_crossed`.
- **Automation statistics**: `automations->stats->publicApiV1AutomationsStatsShow()`
  counts the runs of the last days, in total, per day and per rule
  (`AutomationStats`, `AutomationStatsTotals`, `ByDay`, `AutomationStatsByRule`,
  `AutomationStatsObject`).
- **Contacts**: creating one answers the contacts that look like it in
  `BusinessContact::$duplicateCandidates` (`DuplicateCandidate`, `Strength`,
  `BusinessContactReason`), `null` in any other response. Assigning a role takes a
  body with the tax ID, the address and the defaults of the role
  (`AssignContactRoleV1Request`, `…Address`, `…CountryCode`,
  `…AlternativeIdType`, `…AlternativeIdCountryCode`, `…CustomerProfile`,
  `…SupplierProfile` and the `…OperationRegime` and `…PaymentMethod` of both). A
  contact with the `lead` role carries its profile in `$lead`
  (`ContactLeadSummary`, `…Status`, `…Stage`, `…Restriction`,
  `…EstimatedValue`), the counters add `$byLeadStatus` and `$byLeadStage`
  (`ByLeadStatus`, `ByLeadStage`), and the list, the search and the counters filter by it
  (`PublicApiV1Contacts{List,Search,Stats}Lead{Lifecycle,Source,Stage,Status}`).
- **Quotes, proformas and delivery notes**: `recipient` and `documentRevision` in
  the document (`DocumentRecipient`, `DocumentRecipientKind`,
  `DocumentRecipientSnapshot`), and `recipient`, `expectedRecipientVersion` and
  `expectedDocumentRevision` when creating or updating one
  (`{Create,Update}{Quote,Proforma,DeliveryNote}Request{Recipient,Kind}`).
  Delivery notes have a `deliveryPurpose` (`DeliveryNoteDeliveryPurpose`,
  `CreateDeliveryNoteRequestDeliveryPurpose`,
  `UpdateDeliveryNoteRequestDeliveryPurpose`), accepting a quote takes the
  `acceptanceMethod` (`AcceptanceMethod`) and the three conversions take
  `documentPromotionJson`.
- **Sales orders** can be created with `pricesIncludeTax`.
- The attachment of an expense is also read when it is neither a PDF nor an image,
  in `twoHundredApplicationOctetStreamBytes`.
- **The preview of a contact import** shows the data read from each row: `name`,
  `taxId`, `email`, `city` and the `roles` it would be imported with, at the end of
  `Row`.
- **Modelo 130**: `GenerateModelo130V1Request` takes
  `cifraNegociosReferenciaCentimos`, the net turnover that sets the rate of the
  instalment from 2027 on.

### Changed — breaking

Named arguments are not affected, except where a value can now be `null`.

- **`CreateQuoteRequest`, `CreateProformaRequest` and `CreateDeliveryNoteRequest`:
  `$clientId` is optional**, because a document can be created without a client.
  It was the first argument and now goes after the required ones.
- **`CreateBusinessContactV1Request`: `$name` is optional**, because a contact
  whose only role is `lead` can be created with its email or phone. It was the
  first argument and now goes after `$kind` and `$roles`.
- **Values that can be `null`, and move among the optional arguments of their
  constructor**: `BankLoan::$overLimit` and `$outstandingPrincipal`,
  `CreditLines::$drawn` and `$available` and
  `PublicApiV1BankLoansListSummary::$outstandingPrincipal`, for a key without
  `bank_balances:read`; and `TaskUploadLink::$url`, when the request is repeated
  with the same `Idempotency-Key`.
- **`$options` is no longer the third argument** of
  `contacts->publicApiV1ContactsStats()` and
  `managedAccounts->publicApiV1ManagedAccountsProvisioningPreview()`: the new
  filters go before it. Pass it as `options:`.
- **`$headers` is no longer the seventh argument of the constructor** of
  `PublicApiV1PurchaseInvoicesFileResponse`, which only the SDK builds.
- **`SendTestEventRequestType` loses `MandateActivated`, `MandateCancelled` and
  `MandateExpired`.** The API withdraws those three test events and there is no
  replacement; the `sepa_mandate.*` events are other ones and stay.

### Changed in the API

These are behaviours of the API that the documentation of the SDK now states.

- **`deductiblePercentage` of an expense is about income tax, not VAT.** It is the
  share that is deductible in personal income tax (IRPF, Modelo 130), and an
  expense for which nobody stated one returns 100. The generated documentation
  described it as the share of the input VAT.
- **`vatDeductible` of a line** is `true` when any of its VAT is deducted. When a
  line states neither this nor a percentage, the activity of the expense decides;
  without an activity, all the VAT is deducted, unless the company has active
  activities and all of them have the `vatDeduction` `none`: then a new expense
  deducts none.
- **`documentedWithoutInvoice` and `sourceDocument`** are still read-only, but
  sending back the value you read is accepted. Only changing it answers `400`
  `parameter_unknown`.
- **`lineVatDeductible` in the origin of a fixed asset** is `true` when any of the
  VAT of the line is deductible. The part that is not is included in the
  amortizable value.

### Changed

- `ManagedAccountPlanChangePreview::$proratedAmountCents` can be negative, a
  credit, when `pricingModel` is `graduated`.
- The preview of a plan change, the preview of an import and the import itself
  can answer `503` when the price of a managed account cannot be read.
- With tiered prices, `GestoriaSeats::$unitAmount` is the average of the billed
  seats; what each one costs is in `pricing`.
- Published enums gain values: webhook and event types, API key scopes, automation
  actions, agenda items, task types and links, modules and integration providers. A
  `match` over one of them needs a `default` branch. `Event::$data` and
  `WebhookDelivery::$payload` accept the models of the new events too.

### Notes

- How an account is priced is always in the response: `pricing->model` for the
  additional tax IDs (`flat` or `graduated`) and `pricingModel` for the managed
  accounts (`plan` or `graduated`).
- `PurchaseInvoice::$isCommonExpense` is typed as nullable so that no released
  argument moves. The API always returns it.
- SHA-256 of the pin
  `d433e3efc5a8f2f767cf6c273a82628fa6ac1e25ec71e45952ba2326f796a409`; canonical
  SHA-256 `45e32dd3808b471def5623c3b2bf6d7af5aedbf02146af645feab8bd4d194582`.
- Generated with Speakeasy `1.814.8` (generator `2.973.9`). Four overlays are new:
  `global-security.yaml` keeps every operation that accepts an API key on the
  credential of the client, `declared-no-retry.yaml` honours the operations that
  must not be retried, `time-zones-as-text.yaml` types the time zones as strings and
  `usage-examples.yaml` chooses the examples of `USAGE.md`. The ones of published
  names and arguments cover the new schemas: `BusinessContact` is still what creating
  a contact answers.

## [0.16.0] — 2026-12-23

Pins the final contract of banking and treasury on top of `0.15.0`. The spec
declares **1168 operations** over **924 paths** (+146 / −0; 1083 operations under
`/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root) and every
one of them has a typed method. 32 resource classes (31 root properties and
`bankLoans->installments`), 572 component models and 486 operation models are
added. No existing method is renamed or changes its signature, and no class is
removed or renamed. One released constructor, `AutomationRun`, changes (see
below). The default `Factuarea-Version` is unchanged (`2026-10-01`). In `0.x` a
breaking change travels in a `minor`.

Banking, treasury and SEPA remittances are not part of the sandbox: a `fact_test_`
key gets `403` `module_not_available_in_sandbox`.

Connecting a bank and ordering payments from it are not available yet: their
methods exist, but the API answers `422` (`provider_not_released` and
`bank_payment_not_released`). Everything else works in production.

### Added

The 146 new methods are named `publicApiV1` + resource + action
(`bankAccounts->publicApiV1BankAccountsList`). By resource and action:

- **Accounts and collection accounts**: `bankAccounts` (`Archive`, `Create`,
  `List`, `SetDefault`, `Show`, `Update`); `collectionAccountAssignments`
  (`InvoiceAssign`, `InvoiceRemove`, `List`, `SeriesAssign`, `SeriesRemove`).
- **Statements and import**: `bankStatements` (`Delete`, `ImportConfirm`,
  `ImportPreview`, `List`, `Show`).
- **Transactions, attachments, export and position**: `bankTransactions`
  (`Allocations`, `Categorize`, `CreateExpense`, `CreateManual`, `DeleteManual`,
  `Export`, `Ignore`, `List`, `Reconcile`, `ReconciliationSuggestions`,
  `ReconciliationSuggestionsDismiss`, `Restore`, `Show`, `Split`,
  `SuggestCategories`, `Suggestions`, `Unreconcile`, `Update`);
  `bankTransactionAttachments` (`Delete`, `Download`, `List`, `Upload`);
  `bankPosition` (`Show`).
- **Connections**: `bankInstitutions` (`List`); `bankConnections` (`List`,
  `Reauthorize`, `Revoke`, `Show`, `Sync`); `bankConnectionAuthorizations`
  (`Create`, `Show`); `bankConnectionAccounts` (`Link`, `List`, `Unlink`).
- **Reconciliation**: `bankReconciliations` (`Preview`);
  `bankReconciliationBatches` (`Create`, `Show`).
- **Rules and expense capture**: `bankRules` (`Create`, `Delete`, `List`,
  `Reorder`, `Show`, `Update`); `bankRuleProposals` (`Accept`, `Dismiss`, `List`).
- **Detection and loans**: `bankDetectionFindings` (`Confirm`, `Dismiss`, `List`,
  `Show`); `bankSettlementGroups` (`List`, `Show`); `bankInternalTransfers`
  (`List`, `Show`); `taxReportPayments` (`List`, `Show`); `bankLoans` (`Archive`,
  `Create`, `EarlyRepayment`, `List`, `SchedulePreview`, `Show`, `Update`);
  `bankLoans->installments` (`List`, `Update`).
- **Treasury**: `treasuryOverview` (`Show`); `treasuryForecast` (`Show`);
  `treasuryScheduledItems`, `treasuryScenarios`, `treasuryBudgets` and
  `treasuryAlertRules` (`Create`, `Delete`, `List`, `Show`, `Update` each);
  `treasuryDetectedRecurrences` (`Dismiss`, `List`, `Restore`); `treasuryReports`
  (`BudgetVsActual`, `Position`, `RealVsForecast`, `UnreconciledAging`).
- **SEPA remittances and mandates**: `sepaCreditorIdentifiers` (`Archive`,
  `Create`, `List`); `sepaMandates` (`ConfirmB2b`, `Create`, `Delete`, `Evidence`,
  `List`, `Pdf`, `RecordEvidence`, `Revoke`, `Show`, `SignatureLink`,
  `SignatureLinkGenerate`, `SignatureLinkRegenerate`, `SignatureLinkRevoke`,
  `SignatureLinkSend`); `sepaBatches` (`AddItems`, `Cancel`, `Close`, `Create`,
  `Delete`, `DownloadFile`, `Issue`, `List`, `MarkSent`, `RemoveItem`, `Show`,
  `StatusReport`, `UpdateItem`).
- **Payments**: `bankPayments` (`Approve`, `Cancel`, `Create`, `List`, `Show`,
  `VerifyPayees`).

The 27 irreversible operations among them take `$idempotencyKey` as a required
argument. Starting or renewing a bank connection answers a
`BankConnectionAuthorizationStarted`: its `url` comes once, and is `null` when the
request is repeated with the same `Idempotency-Key`.

- **43 new webhook events**: `bank_account.created`, `.updated`, `.archived` and
  `.default_changed`; `bank_statement.imported` and `.deleted`;
  `bank_transaction.created`, `.booked`, `.ignored`, `.restored`, `.divided`,
  `.reconciled`, `.unreconciled` and `.categorized`; `bank_connection.created`,
  `.expiring`, `.reauthorization_required`, `.revoked` and `.sync_failed`;
  `bank_rule.created`, `.updated`, `.deleted` and `.reordered`;
  `bank_settlement.detected`; `tax_report.payment_recorded`;
  `treasury.alert_triggered` and `.alert_resolved`; `sepa_mandate.created`,
  `.signed` and `.revoked`; `sepa_batch.created`, `.issued`, `.settled`,
  `.returned` and `.cancelled`; `bank_payment.created`, `.approved`, `.cancelled`,
  `.executed`, `.rejected`, `.expired` and `.reconciled`; and
  `purchase_invoice.payment_reverted`. The generated enums are strict: an earlier
  SDK cannot deserialize an event type it does not know.
- **17 new API key scopes**: `bank_accounts:read` and `:write`,
  `bank_transactions:read`, `:write` and `:export`, `bank_balances:read`,
  `bank_connections:read`, `:write` and `:connect`, `treasury:read` and `:write`,
  `sepa_mandates:read` and `:write`, `sepa_batches:read` and `:write`, and
  `bank_payments:read` and `:write`. A `*` key does not grant
  `bank_connections:connect` or the two `bank_payments` scopes.
- **On existing operations**: `supportingDocumentPending` on expenses and the
  `pendingSupportingDocument` filter; `pendingExpenseMatching` on purchase scans
  and `attachToPurchaseInvoiceId` to convert one; `difference`, `errors` and
  `used` in the error details; `bank_movement` as a task link type; `banking` and
  `tax_reports` in the module filter of automation rules; the
  `create_expense_from_bank_transaction` automation action; and `enable_banking`
  as an integration event provider. Every new argument of these is the last one.

### Changed — breaking

Only code that builds or matches these model classes is affected; calls to the
API methods are not.

- **`AutomationRun::$eventAggregateId` and `$eventPayload` are nullable.** A run
  of a payment trigger comes with both as `null` for a key without
  `bank_payments:read`. In the constructor they become optional arguments, after
  the required ones: build the class with named arguments.
- **`Event::$data` and `WebhookDelivery::$payload` accept 43 more classes.** An
  exhaustive `match` over their class needs a default branch.

### Notes

- Two published behaviours change with this contract, without a schema change.
  Registering a payment on an expense still emits
  `purchase_invoice.payment_registered`, and now emits `purchase_invoice.paid`
  after it when that payment settles the expense. Undoing the reconciliation of a
  Stripe payout returns it to `ingested`.
- The pin is the contract in the form the documentation portal serves it. SHA-256
  `6fa5b4aea3090ccb89f9e1e05ba84998251f090e90a8712569ba98529ce206f6`; canonical
  SHA-256 `b2e1882ee6f8a8e4e7ddc9b6c52d8d0872dba167a3f382438e5ec13c0c2b2f16`.
- Generated with Speakeasy `1.814.8` (generator `2.973.9`). The overlay
  `keep-published-model-names.yaml` also keeps the published model classes under
  their names against the banking and treasury schemas, and
  `append-new-arguments.yaml` keeps the new list filter and error details at the
  end.

## [0.15.0] — 2026-12-23

Pins the public contract published on 2026-12-23. It has the same **1022
operations** over **815 paths** as `0.14.0`: none is added or removed, and no
class or enum case is either. Nothing that was published moves: every public
constructor and method keeps its arguments where they were, so upgrading needs no
code change. The default `Factuarea-Version` is unchanged (`2026-10-01`).

### Fixed

- **Importing contacts with several roles sends all of them.** Up to `0.14.0`,
  `contacts->publicApiV1ContactsImport()` and
  `publicApiV1ContactsPreviewImport()` sent `targetRoles` in a form of which the
  server reads only the last value: `[Customer, Supplier]` arrived as `supplier`.

### Added

- **Confirming a shared tax ID.** `CreateBusinessContactV1Request` and
  `UpdateBusinessContactV1Request` take `allowDuplicateTaxId`, as their last
  argument. Creating or editing a contact with the tax ID of another contact of the
  company is rejected with `409` `resource_already_exists`, subcode
  `tax_id_already_exists`. Send `true` to keep both (another site or centre of the
  same entity, for example), only once the person has confirmed it. It is a
  permission of that request and is not stored.

### Changed in the API

These are behaviours of the API that the documentation of the SDK now states.

- **Upload limits.** A contact import takes up to 10 MB and 25,000 data rows;
  beyond that it answers `422` `import_row_limit_exceeded`, and the file has to be
  split. A product video and the document of an expense take up to 10 MB. The
  generated documentation gave 50 MB for both.
- **Sales orders.** A contact can be linked, with
  `publicApiV1SalesOrdersLinkContact()` or the buyer update, while something is
  still pending to serve **or to invoice**, so an order already served can still be
  linked before invoicing it.
- **Imports.** `dryRun` of a contact import and `autoCreateSeries` of a sales order
  import are accepted as `true` or `false`, which is how the SDK sends them.

### Internal

- Generated with Speakeasy `1.814.8` (generator `2.973.9`). Pin SHA-256
  `181ccf8164d3bca17c7562c3f944b03df4a4874f84e3d1ca4ec1ac9e77b8046b`, canonical
  SHA-256 `10e489175514db4805fd8b89bd1248d0a7660534ba41f23bec57de6815cd4a38`.
- Two overlays are new in this release. `keep-published-model-names.yaml` keeps
  the names of the two contact import role enums, and `append-new-arguments.yaml`
  keeps a new argument at the end.
- A new test, `PublishedSignaturesTest`, fails when a released argument moves or
  disappears.

## [0.14.0] — 2026-12-19

Pins the public contract published on 2026-12-19 on top of `0.13.0`: self-billing,
purchase receipts, and the VeriFactu XML downloads and requirement remissions. The
spec declares **1022 operations** over **815 paths** (+53 / −0; 937 operations
under `/companies/{company}`, 74 under `/accounts/{account}`, 11 at the root) and
every one of them has a typed method. 8 root resource classes, 168 component models
and 158 operation models are added, and 5 enums are renamed. **PHP 8.3 is now the
minimum**: see *Changed — breaking*. The default `Factuarea-Version` is unchanged
(`2026-10-01`). In `0.x` a breaking change travels in a `minor`.

### Added

- **Self-billed invoices** (`selfBilledInvoices`, 12 operations): invoices your
  company issues in the name of a supplier. Create, update, issue, send, annul,
  delete, record the supplier's decision (`publicApiV1SelfBilledInvoicesAcceptance`),
  find by external ID, list, retrieve, PDF and VeriFactu record.
- **Self-billing agreements** (`selfBillingAgreements`, 8 operations): create, list,
  retrieve, update, revoke, PDF, and `selfBillingAgreements->document` to upload and
  download the signed copy. `selfBillingSettings` (retrieve and update) and
  `selfBilling->publicApiV1SelfBillingPoliceRegister` (the police register of a
  period) complete the flow.
- **Purchase receipts** (`purchaseReceipts`, 11 operations): purchases from private
  individuals documented without an invoice. Create, list, retrieve, update, sign,
  issue, void, delete, find by external ID, PDF and the monthly ITP summary
  (`publicApiV1PurchaseReceiptsItpSummary`).
- **VeriFactu**: `verifactu->records->publicApiV1VerifactuRecordsXml` and
  `publicApiV1VerifactuRecordsXmlArchive` (the signed archive of a period),
  `verifactu->events->publicApiV1VerifactuEventsXml`, and
  `verifactu->requirementRemissions` (create, preview, list, retrieve and lines),
  which sends the signed NO VERI*FACTU records to the AEAT in response to a
  requirement.
- **Contact logos** (`contacts->logo`): upload, search again, accept a suggestion
  and remove.
- **Public links and refunds**: `publicApiV1…PublicLinkRegenerate` on invoices,
  quotes, proformas, delivery notes and sales orders replaces the secret of an
  active link; `invoices->publicApiV1InvoicesRefundsCreate` registers the refund of
  what was collected in excess, and
  `purchaseInvoices->publicApiV1PurchaseInvoicesRegisterRefund` a refund from the
  supplier against an expense.
- **6 new webhook events** (`purchase_receipt.issued`, `purchase_receipt.voided`,
  `self_billed_invoice.issued`, `.accepted`, `.rejected` and `.annulled`) and the
  `self_billing:read` and `self_billing:write` API key scopes.
- **Fields on existing models**: advance invoices (`Invoice::$isAdvance` and
  `$advance`, `advanceInvoiceId` on the invoice lines, and `operationRegime` on
  create and update); the correction fields on `UpdateInvoiceRequest`; `kind`
  (`collection` or `refund`) on invoice and expense payments; `PublicLink::$state`,
  `SalesOrderPublicLink::$state`, and `linkState` on quotes and proformas;
  `PurchaseInvoice::$documentedWithoutInvoice` and `$sourceDocument`;
  `VeriFactuRecord::$chainScope`, `$generationMode` and `$selfBilledInvoiceId`;
  `ChainValidation::$allChainsValid` and `$chains`;
  `VeriFactuConfig::$certificateSource` and `CompanyCertificate::$source`;
  `BusinessContact::$logo`; `barcode` on products; `ApiRequestLog::$source` and
  `$tool`; and the seat options of a NIF transfer.

### Changed — breaking

- **PHP 8.3 is the minimum.** `composer.json` requires `php >=8.3` and CI tests PHP
  8.3 and 8.4. Security support for PHP 8.2 ends on 2026-12-31, and the dev
  dependencies of the generator (`laravel/pint` 1.32.3) need PHP 8.3. A project on
  PHP 8.2 stays on `0.13.x`.
- **Renamed enums.** `CorrectionCode` → `CreateCorrectiveInvoiceRequestCorrectionCode`,
  `CorrectionNature` → `CreateCorrectiveInvoiceRequestCorrectionNature` and
  `CorrectionReason` → `CreateCorrectiveInvoiceRequestCorrectionReason` (the update of
  an invoice brings its own `UpdateInvoiceRequestCorrection*`); `MimeType` →
  `TaskAttachmentMimeType`; `RecordType` → `InvoiceActivityRecordType`.
- **`quantity` of an invoice line is optional and moves.** In
  `CreateInvoiceRequestLine`, `UpdateInvoiceRequestLine` and
  `BulkCreateInvoicesV1RequestLine` it is no longer the first, required argument of
  the constructor: an `ANTICIPO` line does not carry it, and it follows
  `additionalDescription`. Code that builds a line with positional arguments has to
  name them.
- **Sending a delivery note.** `SendDeliveryNoteRequest::$email` is optional and the
  constructor takes `presentationPrecondition` first;
  `PublicApiV1DeliveryNotesSendRequest` takes `factuareaVersion` before an optional
  `body`.
- **`invoices->publicApiV1InvoicesCorrectives()` takes `$includeDrafts` as its
  third argument**, before `$factuareaVersion`. A call that passed the version by
  position has to name it.
- **Eight responses with two success bodies swap their numbered classes back** to
  the layout of `0.12.0`: `contacts->create`, `invoices->create`, `employeeBatches`
  `cancel`/`confirm` and the employee and gestoria seat offer redemptions
  `cancel`/`confirm`. The 200 property (`twoHundredApplicationJsonObject`) holds
  `…Body1` again, and the 201 or 202 property `…Body2`. The property names do not
  change; type-hints and `instanceof` checks on the numbered classes do. The
  constructor of `PublicApiV1InvoicesPdfLinkResponse` takes `$object` before
  `$oneOf`.
- **`CreatePdfTemplatePreviewRequest2`** types its fields with the `…6` enums
  (`CreatePdfTemplatePreviewRequestDocumentType6`, `Purpose6`, `Format6` and
  `Locale6`) instead of the `…4` ones.
- **Constructors with new required arguments or a new order.** Reading a response is
  unaffected. Code that builds these classes by hand, such as test doubles, has to
  pass the new arguments by name: `ApiRequestLog` (`source`), `ChainValidation`
  (`allChainsValid`, `chains`), `CompanyCertificate` (`source`), `Invoice` and
  `InvoiceWithCheckoutBlocks` (`isAdvance`), `InvoicePaymentDetail` and
  `PurchaseInvoicePayment` (`kind`), `NifTransfer` and `NifTransferWithSecret`
  (`reduceSeatsOnAccept`, `offerPackageLossAccepted`), `Quote` and `Proforma`
  (`linkState`), `PublicLink` and `SalesOrderPublicLink` (`state`, and `url` is
  optional), `PurchaseInvoice` (`documentedWithoutInvoice`) and `VeriFactuRecord`
  (`chainScope`). `Event::$data`, `TaskEntityLink::$entityId` and
  `WebhookDelivery::$payload` are optional and move to the end.

### Internal

- Generated with Speakeasy `1.814.7` (generator `2.973.8`). Its new PHP fixes ship
  as flags that `gen.yaml` keeps off (`fixFlags.encodePathParams`,
  `fixFlags.preserveEmptyObjects`, `enableOpenEnums`,
  `forwardCompatibleEnumsByDefault`), so the runtime behaviour does not change.
  `roave/security-advisories` leaves the dev dependencies and `laravel/pint` moves
  to 1.32.3.
- The Spec sync, CI and release workflows run on PHP 8.3. Spec sync had failed on
  every run since 2026-12-12: it installed dependencies on PHP 8.2.

## [0.13.0] — 2026-12-02

Pins the **final public contract of the ERP release** on top of `0.12.0`: sales
and purchase orders, warehouses and stock, goods receipts, stock transfers,
reservations, returns, carriers and shipments, and the storefront API with its
publishable keys. The spec declares **969 operations** over **774 paths**
(+218 / −0; 709 paths under `/companies/{company}`, 55 under
`/accounts/{account}`, 10 at the root) and every one of them has a typed method.
52 root resource classes, 897 component models and 682 operation models are
added, 24 classes are removed in favour of renamed ones, and
`Errors\ConflictException` is new: see *Changed — breaking*. The default
`Factuarea-Version` is unchanged (`2026-10-01`; the API still accepts
`2026-06-01`, `2026-09-01`, `2026-10-01` and `2026-11-01`). In `0.x` a breaking
change travels in a `minor`.

The order, stock, purchasing and storefront operations belong to the ERP module,
which the API serves to companies on the Avanzado and Enterprise plans; the online
stores (Shopify and WooCommerce) belong to Profesional.

### Added

- **Sales orders** (`salesOrders`, 39 operations): create, list, retrieve, update,
  delete, confirm, close, cancel, send, PDF and its presentations, public link,
  activity, statuses and stats, bulk create, status and delete, lines
  (`salesOrders->lines`), buyer and shipping address, and the conversions: from a
  quote or a proforma (`quotes->publicApiV1QuotesConvertToSalesOrder`,
  `proformas->publicApiV1ProformasConvertToSalesOrder`) and into an invoice, a
  delivery note, or several delivery notes served from different warehouses
  (`publicApiV1SalesOrdersConvertToDeliveryNotes`), with the serving plan that
  prepares it.
- **Purchase orders** (`purchaseOrders`, 35 operations): the same lifecycle
  (confirm, send, mark as sent, close, cancel), lines, PDF and presentations,
  receiving plan, goods receipts of an order (`purchaseOrders->receipts`) and the
  three-way match of an order. The reorder suggestions
  (`purchaseReorderSuggestions`: list, preview and accept, which drafts purchase
  orders) and the matching of a purchase invoice to an order
  (`purchaseInvoices->match`: candidates, link, unlink, accept the deviation,
  reject) complete the purchasing flow.
  `purchaseInvoices->publicApiV1PurchaseInvoicesUpdatePayment` edits an expense
  payment and `recurringInvoices->publicApiV1RecurringInvoicesUnskip` undoes the
  skip of a generation.
- **Warehouses and stock**: `warehouses` (19 operations: locations, default
  warehouse, statuses), `warehouseStock`, `stockAvailability` (list, per article,
  batch and the commitments over an article), `stockReservations` (create, find
  and release by holder), `stockTransfers` (lines, preparation, dispatch, receive,
  PDF and send), `goodsReceipts` (register, post, cancel, lines, sheet, stats) and
  `stockMovements`, the movements of the whole company
  (`publicApiV1StockMovementsList`), filterable by product, warehouse, direction,
  reason, source type and period.
- **Returns** (`returns`, 16 operations): request, approve, reject, receive and
  refund (with its preview), the returnable origins and lines of a document, and
  the candidates to correct (`returns->correctiveCandidates`).
- **Carriers and shipments**: `carriers` (CRUD and find by code) and the
  fulfilment of a delivery note: `deliveryNotes->fulfilmentStatus` (transition),
  `shipment`, `packages`, `pickingList`, `pickingLines` and `pickingQueue`, plus
  the packing list and the shipping label PDFs.
- **Storefront API** (`storefront`, `storefrontKeys`): publishable keys
  (create, update, revoke, rotate secret, assignable scopes), catalogue
  (`storefront->products` with its images, options, presentations and variants,
  `categories`, `catalogSelections`), `prices`, `availability`, cart `sessions`
  (create, update, revalidate) and `orders` (create, checkout, confirm payment,
  tracking, buyer identity). `stores->productLinks` lists the product links of a
  store.
- **Imports**: 20 operations over the four importable families (warehouses,
  warehouse stock, sales orders and purchase orders). Each has an execution, a
  preview, a template download, a status query and a download of the rows that
  were not applied (`WarehousesImports`, `WarehouseStockImports`,
  `SalesOrdersImports`, `PurchaseOrdersImports`).
- **30 new methods take a required `string $idempotencyKey`**: the imports and
  their previews, the bulk operations, and the delete, confirm, close, post,
  cancel, dispatch and release of the new documents, plus opening a picking list,
  rotating a storefront key secret and accepting a reorder suggestion. Reuse the
  same key to repeat a call without repeating its effect.
- **42 new webhook events** (215 in all) for the sales and purchase orders, goods
  receipts, stock transfers, reservations, warehouses, returns, shipment progress
  (`fulfilment.*`) and `order.received`, in the `enabledEvents` of the webhook
  endpoints and in `Event::$data` / `WebhookDelivery::$payload`.
- **33 new API key scopes** (155 in all): `carriers:*`, `fulfilment:*`,
  `goods_receipts:*`, `purchase_orders:*`, `returns:*`, `sales_orders:*`,
  `stock_reservations:*`, `stock_transfers:*`, `storefront_keys:*` and
  `warehouses:*`.
- **Existing resources**: `PurchaseOrder` and `SalesOrder` are document types of
  the series, the PDF templates and the presentations (and `LogisticSheet` a PDF
  template kind); `SupplierSku` a column of the PDF template; the agenda adds the
  `sales_order_delivery` and `purchase_order_receipt` items; tasks link to the
  five new entity types; the automations add eight actions
  (`reserve_stock`, `release_stock_reservation`, `create_purchase_order`,
  `create_delivery_note_from_order`, `apply_price_list`, `push_stock_to_store`,
  `push_price_to_store`, `publish_catalog_to_store`); products carry the reorder
  point and quantity, the default warehouse and stock and price summaries;
  contacts a delivery address; the Stripe connected account a corrective series
  and a simplified corrective series; the DeCA shipment the source stock
  transfer and warehouse, and the document its warnings; the purchase scanner
  the order reference and the matched purchase order; the integration events
  `prestashop`, `shopify` and `woocommerce` providers and the store; and
  `StoreStatus::Paused` is typed (the API returns it only to requests sent with
  `Factuarea-Version: 2026-11-01`, see [`docs/VERSIONING.md`](docs/VERSIONING.md)).
- `Errors\ConflictException`: `purchaseOrders->publicApiV1PurchaseOrdersSend` throws
  it on a `409` (another request fixed the order's PDF presentation at the same
  time; nothing was sent, retry).

### Changed — breaking

Regenerating renames or drops some classes. A caller that type-hints, constructs
or imports one of them has to adapt:

- **Resource classes.** `Images` is now `PacksImages` (`Packs::$images`),
  `PublicLink` is `DeliveryNotesPublicLink` (`DeliveryNotes::$publicLink`) and
  `StockMovements`, the class behind `Products::$stockMovements`, is
  `ProductsStockMovements`: `StockMovements` now carries the listing of the whole
  company. The properties and the method names do not change.
- **Component models.** `AlternativeId` → `BusinessContactAlternativeId` (and
  `AlternativeIdType` → `BusinessContactAlternativeIdType`);
  `BusinessContactType` → `LatestActivityType`;
  `ConvertPurchaseScanRequest` → `ConvertPurchaseScanV1Request` (the body of
  `purchaseScans->publicApiV1PurchaseScansConvert()`);
  `CreateBusinessContactV1RequestCountryCode` →
  `CreateBusinessContactV1RequestAddressCountryCode` and
  `UpdateBusinessContactV1RequestCountryCode` →
  `UpdateBusinessContactV1RequestAddressCountryCode`;
  `Delivery` → `PdfPreviewFormDelivery` and `Selection` → `PdfPreviewFormSelection`;
  `Details` → `ErrorDetails`; `Effect` → `AutomationDryRunEffect`;
  `FirstDiagnostic` → `BusinessContactImportFirstDiagnostic` (and
  `FirstDiagnosticSeverity` → `BusinessContactImportFirstDiagnosticSeverity`; the
  ERP imports bring `ErpImportFirstDiagnostic*`);
  `Metadata` → `InvoiceActivityMetadata`;
  `OutcomeSeverity` → `BusinessContactImportOutcomeSeverity` (or
  `ErpImportOutcomeSeverity`); `Pause` → `RecordManualTimeEntryRequestPause`;
  `PaymentStatus` → `PurchaseInvoicePaymentStatus` (purchase invoices) or the
  `Storefront*PaymentStatus` enums (storefront orders);
  `PendingOptionGroup` → `ResolvedCatalogSelectionPendingOptionGroup` or
  `StorefrontCatalogSelectionPendingOptionGroup`; `Resolution` →
  `ResolutionEnum`; `SourceType` → `StockMovementSourceType` (product movements)
  or `CompanyStockMovementSourceType` (company movements); `Trigger` →
  `AutomationCatalogTrigger`. `Quote::$client` and `Proforma::$client` are now
  `ConvertibleClientRef` (they were `ClientRef`).
- **Operation models.** `Operations\IncludeT` → `PublicApiV1CompaniesListInclude`,
  and `Operations\PublicApiV1ProductsBulkUpdateStockData` →
  `Components\ProductStockBulkUpdateResult` (the `data` of the bulk stock update).
- **Seven responses with two success bodies swap their numbered classes.** For
  `contacts->create`, `invoices->create`, `employeeBatches` `cancel`/`confirm`
  and the employee and gestoria seat offer redemptions `cancel`/`confirm`, the
  numbered `…ResponseBody1` and `…ResponseBody2` change places: the 200 property
  (`twoHundredApplicationJsonObject`) now holds `…Body2` and the 201 or 202
  property holds `…Body1`. The property names do not change; type-hints and
  `instanceof` checks on the numbered classes do. The constructor of
  `PublicApiV1InvoicesPdfLinkResponse` takes `$oneOf` before `$object`.
- **`purchaseScans->publicApiV1PurchaseScansShow()` takes `$include` as its third
  argument**, before `$factuareaVersion`, and the `422` of that operation is a
  typed error. A call that passed the version by position has to name it.
- **`loadingPlaceId` is gone from the shipment of the DeCA writes**
  (`CreateTransportDocumentRequestShipment`, `UpdateTransportDocumentRequestShipment`
  and `ModifyTransportDocumentRequestShipment`): the contract replaced it by
  `stockTransferId` and `originWarehouseId`. `DryRunAutomationRuleV1Request::$eventPayload`
  is nullable.
- **Constructors that take new arguments before existing ones.** Reading a
  response is unaffected. Code that builds these classes by hand with positional
  arguments, such as test doubles, has to pass the new ones, by name:
  - `AutomationRule`: `lastRun`, `pause`. `AutomationRun`: `document`.
    `AutomationUsage`: the required `byRule` and `previousPeriod`.
  - `BaseUnitReplacementPreview`: the required `warehouseStock`.
  - `BulkPartialSuccessResultFailure`: `subcode`, `param`, `details`.
  - `BusinessContact`, `CreateBusinessContactV1Request` and
    `UpdateBusinessContactV1Request`: `deliveryAddress`.
  - `CreateProductRequest` and `UpdateProductRequest`: `reorderPoint`,
    `reorderQuantity`, `defaultWarehouseId`. `CreateProductVariantRequest` and
    `UpdateProductVariantRequest`: `reorderPoint`, `reorderQuantity`.
  - `CreateTransportDocumentRequest`: `stockTransferIds`. The three `…Shipment`
    write models: `stockTransferId`, `originWarehouseId`. `TransportDocument`: the
    required `warnings`. `TransportDocumentShipment`: `sourceType`,
    `stockTransferId`, `originWarehouseId`.
  - `DeliveryNote`: the required `fulfilmentStatus` and `fulfilmentStatusLabel`,
    and `carrier`, `expectedDeliveryDate`, `packagesReference`, `trackingUrl`,
    `salesOrder`, `warehouse`, `consigneeName`.
  - `Field`: the required `label`, and `entityType`. `Template`: the required
    `documentTypes`. `UsedBy`: the required `salesOrderLines`.
  - `IntegrationEvent`: `store`, `externalOrderNumber`, `resultDocument`.
  - `Invoice` and `InvoiceWithCheckoutBlocks`: `salesOrder`. `Proforma`:
    `acceptedAt`, `salesOrder`. `Quote`: `approvedAt`, `salesOrder`.
  - `PdfTemplateConfigurationColors` and `PdfTemplateConfigurationChangesColors`:
    `ink`.
  - `Product`: `priceSummary`, `defaultWarehouseId`, `defaultWarehouseName`,
    `reorderPoint`, `reorderQuantity`, `stockSummary`.
  - `PurchaseInvoice`: the required `matchStatus`, and `purchaseOrderId`,
    `purchaseOrderNumber`, `purchaseScanId`.
  - `PurchaseScanExtraction` and `PurchaseScanUploadBatchExtraction`: the required
    `orderReference` and `purchaseOrderId`, and `suggestedPurchaseOrderId`.
  - `StockMovement`: the required `undone`, and `warehouseId`, `warehouseName`,
    `warehouseCode`, `warehouseStockAfter`, `adjustmentReason`, `note`.
  - `UpdateConnectedAccountRequest`: `correctiveSeriesId`,
    `simplifiedCorrectiveSeriesId`.
  - `PublicApiV1AutomationsRulesListRequest`: `module`.
    `PublicApiV1AutomationsRunsListRequest`: `document`.
    `PublicApiV1DeliveryNotesListRequest`: `externalId`, `externalIdIn`,
    `fulfilmentStatus`, `fulfilmentStatusIn`, `carrierId`, `carrierIdIn`.
    `PublicApiV1IntegrationsEventsListRequest`: `storeId`.
    `PublicApiV1PurchaseInvoicesListRequest`: `purchaseOrderId`, `matchStatus`,
    `matchStatusIn`. `PublicApiV1PurchaseScansShowRequest`: `include`.

## [0.12.0] — 2026-11-29

Regenerates the SDK from the published contract (API `v1.17.90`) after two
releases of the API: the **Stripe auto-invoicing for subscriptions and customers
outside Spain** (`v1.17.83`) and the **expenses release**: investment goods,
expense categories you manage, the Modelo 130 filing mark and the VAT registers.
**751 operations** over **596 paths** (+15 / −0) and a typed method for every one
of them. Three resource classes and 98 model classes are added, none is removed
and two are renamed. Several constructors take new arguments before existing
ones, one listing method takes a new positional argument and the request class of
the PDF template preview is re-pointed back: see *Changed — breaking*. The default
`Factuarea-Version` is unchanged (`2026-10-01`). In `0.x` a breaking change
travels in a `minor`.

### Changed — breaking

- **Two classes are renamed, with the same cases and fields.** `FileFormat`, the
  `fileFormat` of `ExportInvoicesExcelV1Request` (the body of
  `invoices->publicApiV1InvoicesExportExcel`), is now
  `ExportInvoicesExcelV1RequestFileFormat`; the VAT registers bring their own
  `ExportVatRegisterV1RequestFileFormat`. `Recipient`, the recipient of
  `PdfPreviewForm`, is now `PdfPreviewFormRecipient`; the invoice brings its own
  `InvoiceRecipient` (see *Added*). Update the `use` statements.
- **`purchaseInvoices->publicApiV1PurchaseInvoicesExpenseCategories()` takes
  `$status` as its second argument**, before `$factuareaVersion`:
  `(string $company, ?PublicApiV1PurchaseInvoicesExpenseCategoriesStatus $status = null, ?LocalDate $factuareaVersion = null, ?Options $options = null)`.
  A call that passed the version by position has to name it.
- **Constructors that take new arguments before existing ones.** Reading a
  response is unaffected. Code that builds these classes by hand with positional
  arguments, such as test doubles, has to pass the new ones, by name:
  - `ChargeRule` takes the required `appliesToSubscriptions` (`bool`) right after
    `outcome`.
  - `ConnectedAccount` takes the required `crossBorderSupply`
    (`ConnectedAccountCrossBorderSupply`) and `applyCustomerWithholding` (`bool`)
    right after `emailInvoiceToPayer`, and the optional `simplifiedSeriesId` and
    `documentLanguage` at the end.
  - `UpdateConnectedAccountRequest` takes the optional `crossBorderSupply` and
    `applyCustomerWithholding` before `seriesId`, and `simplifiedSeriesId` and
    `documentLanguage` at the end.
  - `Invoice` and `InvoiceWithCheckoutBlocks` take the optional `recipient` right
    after `number` and `documentLanguage` right after `sourceStoreId`.
  - `PurchaseInvoice` takes the optional `operationClassSource` before
    `taxPeriod`, and `PurchaseInvoiceLine` the optional `fixedAsset` before
    `sourceLineIndex`.
  - `PublicApiV1PurchaseInvoicesListRequest` takes the optional
    `expenseCategoryId` right after `supplierIdIn`, and
    `PublicApiV1PurchaseInvoicesExpenseCategoriesRequest` the optional `status`
    before `factuareaVersion`.
- **`CreatePdfTemplatePreviewRequest2` is re-pointed back to the
  `persisted_draft` source.** It is `PdfPreviewPersistedDraftSource` with
  `CreatePdfTemplatePreviewRequestDocumentType4`, `…Purpose4`, `…Format4` and
  `…Locale4`, as in `0.10.0`; the `…6` enums that `0.11.0` used stay in the
  package. The contract of that operation did not change: the generator folds its
  `persisted_draft` and `presentation_revision` variants without the triple into
  one class, and which one it types changes between generations. A
  `presentation_revision` preview that omits the triple is now sent with
  `RawRequest` (README, *Document templates, presentation and PDF statuses*); the
  `persisted_draft` one, with the typed class.

### Added

- **Investment goods** (bienes de inversión), the new `fixedAssets` resource:
  `publicApiV1FixedAssetsList` (filtered by `statusIn`, `assetType`,
  `purchaseInvoiceId` and `search`), `…Show`, `…Create`, `…Update`, `…Dispose`
  and `…Delete`, with `FixedAsset`, its yearly and quarterly plan
  (`FixedAssetPlanYear`, `FixedAssetPlanQuarter`), its history and its
  `Disposal`. Reads need `purchase_invoices:read`; `create`, `update` and
  `dispose`, `purchase_invoices:write`; `delete`, `purchase_invoices:delete`.
  `dispose` and `delete` are irreversible and their requests take a required
  `idempotencyKey`: reuse it on a retry so it never repeats them.
- **Expense categories you manage.** `purchaseInvoices->expenseCategories`
  carries `publicApiV1PurchaseInvoicesExpenseCategoriesCreate`, `…Update`
  (rename), `…Archive` and `…Restore`, all with `purchase_invoices:write`.
  `ExpenseCategory` gains `archivedAt`; the list takes `status` (`active` by
  default, `archived` or `all`) and `purchaseInvoices->publicApiV1PurchaseInvoicesList`
  takes `expenseCategoryId` (the category UUID, or `none` for the expenses
  without one). A name already used in the company, ignoring case and counting
  the archived ones, answers `422` `expense_category_name_taken`, and assigning an
  archived category answers `422` `expense_category_archived`.
- **Modelo 130 filing mark.** `taxReports->publicApiV1TaxReportsMarkFiled`,
  `…ReopenFiled` and `…Filings` (`TaxReportFiling`) mark a quarter as filed,
  reopen it and list the marks. Marking and reopening need `tax_reports:write`;
  listing, `tax_reports:read`. Marking declares the depreciation quotas of the
  quarter and freezes them; reopening makes them recalculable again.
- **VAT registers**, the new `vatRegisters` resource:
  `publicApiV1VatRegistersSummary` (`VatRegisterSummary`) and
  `publicApiV1VatRegistersExport` for the books of `Book` (`Issued`, `Received`,
  `InvestmentGoods`), both with `tax_reports:read`. With `xlsx` (the default) the
  export is one workbook with the sheets `EXPEDIDAS`, `RECIBIDAS` and
  `BIENES-INVERSIÓN` (the last one only when it has rows).
- **The classification and the assets of an expense.** `PurchaseInvoice` gains
  `operationClassSource` (`OperationClassSource`: `explicit`,
  `supplier_country`, `default`, or `null` on the expenses that already existed)
  and `PurchaseInvoiceLine` gains `fixedAsset`
  (`PurchaseInvoiceLineFixedAsset`, or `null`). The lines of
  `CreatePurchaseInvoiceRequest` and `UpdatePurchaseInvoiceRequest` take
  `fixedAsset` (`CreatePurchaseInvoiceRequestFixedAsset`,
  `UpdatePurchaseInvoiceRequestFixedAsset`), the last argument of their
  constructors: the block creates, updates or deletes the asset of that line.
- **Stripe auto-invoicing settings** (API `v1.17.83`). `ConnectedAccount` and
  `UpdateConnectedAccountRequest` carry `simplifiedSeriesId`, `documentLanguage`
  (`es`, `en`, `ca` or `null`), `crossBorderSupply` (`services` or `goods`) and
  `applyCustomerWithholding`. `ChargeRule` and `ChargeRuleRequest` carry
  `appliesToSubscriptions` (the last argument of the request constructor).
  `Invoice` and `InvoiceWithCheckoutBlocks` carry `documentLanguage` and
  `recipient` (`InvoiceRecipient`, set only on a complete invoice issued without
  the recipient's tax ID, whose `client` has no `id`); no write operation accepts
  either. `IntegrationEventDiscardReason` gains ten cases, from
  `StripeTaxRateUnresolved` to `WithholdingWithStripeTax`.

### Changed

- **An expense created without `operationClass` is no longer always
  `corriente`**: the class is proposed from the supplier's country and tax
  identification, and `operationClassSource` says where it came from. On update,
  omitting it keeps the stored class.
- **Deleting, annulling, returning to draft or removing the line of an expense
  whose asset has quotas declared in a Modelo 130** answers `422`
  `purchase_invoice_has_declared_fixed_asset_quotas`.
- The Modelo 303 `totals` of a tax report preview gain `baseInversion` and
  `cuotaInversion` (boxes [30] and [31]); the `[02]` of the Modelo 130 also adds
  the depreciation quotas of the assets used in the activity.
- `invoices->publicApiV1InvoicesExportExcel` adds four columns (country, type of
  identification, tax ID and VAT qualification), and the amounts of the `xlsx`
  are numbers.
- `purchaseInvoices->publicApiV1PurchaseInvoicesUpdate` and
  `taxReports->publicApiV1TaxReportsMarkFiled` document a retryable `409`
  `resource_conflict`.
- Some automatic results of the Stripe auto-invoicing change without any change
  of configuration (Stripe Tax, customers outside Spain, plan changes, the
  customer balance): see the portal release note
  [Stripe auto-invoicing for subscriptions and customers outside Spain](https://docs.factuarea.com/changelog/stripe-autoinvoicing-international).
- Generated with Speakeasy `1.813.0` (generator `2.969.4`).

## [0.11.0] — 2026-11-23

Regenerates the SDK from the published contract (API `v1.17.79`) after two
additions: the **rectification chain of an invoice** (`superseded_by`,
`credited_amount`, `inherited_paid_amount` and the new meaning of `paid_amount`
and `pending_amount`) and the **exemption cause of the Stripe charge rules**:
**736 operations** over **585 paths** (+0 / −0) and a typed method for every one
of them. Two classes are added and none is removed or renamed. Two response
models take new required constructor arguments and one request class of the PDF
template preview is re-pointed: see *Changed — breaking*. The default
`Factuarea-Version` is unchanged (`2026-10-01`). In `0.x` a breaking change
travels in a `minor`.

### Changed — breaking

- **`Invoice` and `InvoiceWithCheckoutBlocks`, the models the invoice operations
  return, gain two required fields and one optional.** `creditedAmount` and
  `inheritedPaidAmount` (strings with two decimals, `"0.00"` when nothing applies)
  take the positions right after `pendingAmount` in the constructor, and
  `supersededBy` (`InvoiceSupersededBy`, see *Added*) goes right after
  `substitutedBy`. Reading a response is unaffected. Code that builds these two
  models by hand, such as test doubles, has to pass the new arguments, by name.
- **`CreatePdfTemplatePreviewRequest2`, the body of a template preview without the
  `base_preset`, `layout_version` and `configuration` triple, now carries the
  `presentation_revision` source.** It is `PdfPreviewPresentationRevisionSource`
  with `CreatePdfTemplatePreviewRequestDocumentType6`, `…Purpose6`, `…Format6` and
  `…Locale6`; before it was `PdfPreviewPersistedDraftSource` with the `…4` enums,
  which no class uses any more (they stay in the package). The contract of that
  operation did not change: its seven variants still include a `persisted_draft`
  and a `presentation_revision` without the triple, and the generator folds both
  (and `invoice_substitution`) into two classes, so one of them is not typed.
  The body of `pdfTemplatePreviews->publicApiV1PdfTemplatePreviewsCreate` is still
  the same union of six classes. A `persisted_draft` preview that omits the triple
  is sent with `RawRequest` (README, *Document templates, presentation and PDF
  statuses*); the `presentation_revision` one, with the typed class.

### Added

- **Rectification chain of an invoice.** `Invoice` and `InvoiceWithCheckoutBlocks`
  carry:
  - `supersededBy`, `InvoiceSupersededBy` with the `id` and the `number` of the
    corrective invoice (by substitution) that replaced the invoice for collection
    purposes, or `null`. An original that has been replaced is not voided but no
    longer demands payment.
  - `creditedAmount`, what the credit notes of the chain (corrective invoices by
    differences with a negative amount) deduct from what the invoice demands.
  - `inheritedPaidAmount`, the payments registered on the original that count
    towards the corrective invoice that substitutes it. It is included in
    `paidAmount`; the payments stay listed on the original.
- **`exemptionReason` in the Stripe charge rules.** `ChargeRule` returns it as
  `ChargeRuleExemptionReason` (`E1` to `E6`, `N1`, `N2`, or `null`) and
  `ChargeRuleRequest` takes it as an optional string, the last argument of its
  constructor: the cause of exemption or non-subjection that the lines of the
  invoices the rule produces carry. It is accepted only with `outcome` `invoice`
  and a `vat_rate` of `0`; any other combination, or a value outside the list,
  answers `422` `charge_rule_invalid` with `error.param` = `exemption_reason`.
  `chargeRules->publicApiV1StripeAutoinvoicingAccountsChargeRulesUpdate` replaces
  the whole rule: leaving `exemptionReason` out clears the stored cause.

### Changed

- **`paidAmount` and `pendingAmount` of an invoice follow its rectification chain.**
  Without corrective invoices nothing changes. A corrective invoice that replaces
  the original also counts the payments registered on that original, and an
  original replaced by a corrective invoice publishes `0.00` in both. On a live
  invoice `pendingAmount = totalToPay - creditedAmount - paidAmount`, measured
  against `totalToPay`, not against `total`: the documented invariant
  `paidAmount + pendingAmount = total` is no longer promised. An original that
  was already overdue goes back to `issued` when a corrective invoice replaces it;
  until that clean-up runs its `status` can still read `overdue`.
- **New `422` answers, with no new class: the error code of the SDK is a string.**
  `invoices->publicApiV1InvoicesPaymentsCreate` answers `business_rule_violation`
  with the subcode `invoice_not_payable` (a status that rejects payments) or
  `invoice_superseded_by_corrective` (an original replaced by a corrective
  invoice: register the payment on the corrective one); a `paid_on` later than
  today keeps its own `422`. The preview and the send of a payment reminder answer
  `reminder_not_applicable` when the invoice was replaced by a corrective invoice
  (remind from the corrective one) or nothing is outstanding after its corrective
  invoices.
- The invoice examples of the spec, and so the pages under `docs/`, show the new
  fields.
- Generated with Speakeasy `1.811.0` (generator `2.968.1`).

## [0.10.0] — 2026-11-23

Regenerates the SDK from the published contract after the legacy client events
were retired: **736 operations** over **585 paths** (+0 / −0) and a typed method
for every one of them. Some generated classes are removed or renamed and some
constructors reorder their optional arguments: see *Changed — breaking*. The
default `Factuarea-Version` is unchanged (`2026-10-01`). In `0.x` a breaking
change travels in a `minor`.

### Changed — breaking

- **The four `client.*` events are gone.** `client.created`, `client.updated`,
  `client.deleted` and `client.metadata_changed` leave the event and webhook
  payload unions and the lists of event names. Eight enums lose the cases
  `ClientCreated`, `ClientUpdated`, `ClientDeleted` and `ClientMetadataChanged`:
  `CreateAccountWebhookV1RequestEnabledEvent`,
  `CreateWebhookEndpointRequestEnabledEvent`,
  `UpdateAccountWebhookV1RequestEnabledEvent`,
  `UpdateWebhookEndpointRequestEnabledEvent`, `WebhookEndpointEnabledEvent`,
  `WebhookEndpointWithSecretEnabledEvent`, `SendAccountWebhookTestV1RequestType`
  and `SendTestEventRequestType`. Use `contact.created`, `contact.updated` and
  `contact.deleted` (`ContactCreated`, `ContactUpdated` and `ContactDeleted` in
  those enums, with the `EventDataContact*` and `WebhookEventPayloadContact*`
  classes). There is no `contact.metadata_changed`: a change of the metadata or
  notes of a contact arrives as `contact.updated`.
- **Nineteen classes are removed**: `Components\Client` (a contact is
  `Components\BusinessContact`) with `ClientObject`, `ClientCoordinates` and
  `PreferredOperationRegime`; `Address`; `BankAccount` and `BankAccountObject`;
  `PaymentPreferences`, `PaymentPreferencesMethod` and
  `PaymentPreferencesObject`; `EventDataClient{Created,Updated,Deleted,MetadataChanged}`;
  `WebhookEventPayloadClient{Created,Updated,Deleted,MetadataChanged}`; and
  `AlternativeIdObject`.
- **Four classes are renamed**, with the same fields:

  | Before | Now |
  | --- | --- |
  | `Components\BusinessContactCoordinates` | `Components\Coordinates` |
  | `Operations\PublicApiV1EmployeesStatsData` | `Components\EmployeeStats` |
  | `Operations\PublicApiV1SeriesStatsData` | `Components\SeriesStats` |
  | `Operations\PublicApiV1WorkSchedulesStatsData` | `Components\WorkScheduleStats` |

- **`AlternativeId`, the `alternative_id` of a contact, has no `object`.** Its
  constructor loses `$object` (the first argument, so the others move up) and
  `AlternativeIdType` loses `TaxIdForeign` and `NationalId`: they are accepted on
  input only. The API never returned `object` or those two values.
- **`environment` is an enum** in `VeriFactuConfig`
  (`VeriFactuConfigEnvironment`) and in `VeriFactuRecord`
  (`VeriFactuRecordEnvironment`), with the cases `Production` and `Sandbox`. It
  was a `string`: read `->environment->value` where the string is needed.
- **Optional constructor arguments move.** Pass them by name, as the pages under
  `docs/sdks/` do. It affects `CreateBusinessContactV1Request` and
  `UpdateBusinessContactV1Request` (new `alternativeId`), `CreateInvoiceRequest`
  and the invoices of a bulk create (`payment`, `options`),
  `CreateProductRequest` and `UpdateProductRequest` (`channels`, `seo`),
  `CreateRecurringInvoiceRequest`, `UpdateRecurringInvoiceRequest` and
  `CreateRecurringFromInvoiceRequest` (`autoDelivery`),
  `CreateTransportDocumentRequest`, `UpdateTransportDocumentRequest` and
  `ModifyTransportDocumentRequest` (`vehicle`, `shipper`, `carrier`), the items
  of a promotion (new `variantId`) and the request objects of the contacts list,
  search and activities, of the seat charge preview and of the employee seats
  preview (their array filters). The response models `NifTransfer`,
  `NifTransferWithSecret` and `PromotionItem` gain a constructor argument.

### Added

- `contacts` create, update and bulk create accept `alternativeId` (`type`,
  `value`, `country_code`), the shape a read returns, so a foreign contact can be
  read and sent back unchanged. The flat `alternativeIdType`,
  `alternativeIdValue` and `alternativeIdCountryCode` keep working.
- A promotion item carries `variantId`: always present in `PromotionItem`,
  optional on the items of a promotion create and update.
- `NifTransfer` and `NifTransferWithSecret` carry `recipientMember`
  (`NifTransferRecipientMember`, with the member `id`, or `null`).

### Changed

- Published limits of a contact: `address.line_2` 100 (was 255),
  `address.postal_code` 10 (was 20), `alternative_id_value` 50 (was 100) and
  `bank_accounts[].bic` 11 (was 20; 8 or 11 characters). The server already
  enforced them and the SDK does not check lengths. A longer value answers `422`
  `invalid_param_value` with the field in `error.param`: `address.line_2` and
  `address.postal_code` used to answer `500`, and `alternative_id_value` and the
  BIC used to answer `422` with another `code` and `subcode`
  (`alternative_id_value_invalid`, `bank_account_bic_invalid`).
- `find-by-tax-id` accepts the tax ID with spaces, hyphens or dots. The contact
  import and its preview normalise the tax ID before looking for duplicates and
  report `value_too_long` with the new limits. The documentation of `quotes
  accept` now says what the API already did: a quote whose `valid_until` has
  passed can still be accepted.
- `autoTransmit` and `environment` of the VeriFactu settings update are
  deprecated and ignored (accepted until 2026-12-07): the AEAT environment and
  the automatic submission are set by the instance and returned in the response.
- The product gallery upload documents `402` and `503`.
- Nine error codes leave the catalog: `client_has_documents`,
  `client_import_too_large`, `client_requires_tax_identity` and
  `supplier_has_documents` (routes retired on 2026-09-16) and
  `forge_webhook_signature_invalid`, `invalid_pdf_artifact_fingerprint`,
  `invalid_task_reference`, `quote_expired` and `webhook_endpoint_degraded`,
  which the API never returned. The error code of the SDK is a `string`: nothing
  changes at compile time.
- Generated with Speakeasy `1.811.0` (generator `2.968.1`).

## [0.9.0] — 2026-11-04

Regenerates the SDK from the published contract of the public API: **736
operations** over **585 paths** (up from 664 over 534), **+72 / −0**, and a typed
method for every one of them (**736**, up from 652): the **document-template
contract** (+50, every one under `/v1/companies/{company}/…`), packs, promotions,
product web channels and the account seats (+22), and the 12 seat offer
redemption operations that `0.8.0` could not generate. Some existing methods take
a request object or a new argument and some generated classes are renamed: see
*Changed — breaking*. The default `Factuarea-Version` is unchanged
(`2026-10-01`). In `0.x` a breaking change travels in a `minor`. Detail and the
checks that were run in [`docs/REGENERATION.md`](docs/REGENERATION.md).

### Added

- **50 document-template operations** with typed methods (the company `id` is
  their `company` argument): the PDF
  template library (`pdf-templates`: templates, revisions, assets, impact,
  defaults and per-contact defaults), commercial identities
  (`pdf-commercial-identities`), template previews (`pdf-template-previews`), PDF
  artifacts (`pdf-artifacts`: prepare, show, render, download), the presentation of
  invoices, quotes, proformas and delivery notes (`presentation`,
  `presentation-history`, `presentation-revisions`), the administrative revisions
  of an invoice and the template of a series (`series/{series}/pdf-template`).
  A commercial-identity revision carries a logo and a brand image for dark
  backgrounds (`logo_dark_asset_id`, `brand_image_dark_asset_id`), the
  `dark_background_fallback` (`silhouette` | `plate`) and the `brand_size`
  (`small` | `medium` | `large`). Its contact block is the e-mail and the phone
  (`contact_email`, `contact_phone`); a brand holds no postal address. Template
  previews accept the same fields for an unsaved identity, which requires its six
  base keys (nullable). A template's `branding.size` accepts `inherit`, and
  `sections.notes_mode` prints the document notes with `auto` and hides them with
  `no` (`yes` behaves like `auto`). The operations with optimistic concurrency
  take the `ETag` as their `ifMatch` argument.
- **22 operations published since**: packs (`$factuarea->packs`: list, show,
  create, update, archive, restore, delete and price breakdown, and
  `->packs->images` upload, update and delete), promotions (`->promotions`: list,
  show, create, update, cancel and delete), `products.bulk_channels` (publish or
  withdraw products on the web in bulk), the additional tax ID seats of an account
  (`->additionalNifSeats`: status, preview and update) and `employee-seats.update`
  (set the contracted employee seats). Their events (`pack.*`, `promotion.*`,
  `price_list.*`, `product.deleted`) join the event and webhook payload unions.
- **The 12 seat offer redemption operations are generated**
  (`->employeeSeatOfferRedemptions`, `->gestoriaSeatOfferRedemptions`: prepare,
  show, list, refresh quote, confirm and cancel): the contract no longer uses
  JSON Schema `not`. This closes the *Known gap* of `0.8.0`.
- `Custom\Request\RawRequest` calls any operation with a plain JSON body sent
  unchanged (`null` versus omitted versus `[]`), or one newer than this release,
  through the SDK's authenticated client (Bearer key, automatic
  `Idempotency-Key`, pinned `Factuarea-Version`). It never retries and never
  throws on an HTTP status.
- `Custom\Request\RequestOverrides::run()` sends chosen fields of a generated
  request as an explicit JSON `null` (the generated models omit `null`, so the
  "null clears the value" `PATCH` contract was unreachable) and adds headers a
  generated method has no parameter for, such as `If-Match`.
  `FactuareaClient::create()` wires it in.
- `Custom\Response\ResponseMeta` reads status, `ETag`, `Retry-After` and the JSON
  body from a typed response (`->rawResponse`) or from the `APIException` of a
  status the generated method does not declare.
- `Custom\Request\NoRetry::options()` disables the generated `429`/`5xx` retries
  per call. FACe submit and cancel need none: see *Changed*.
- Overlay `face-no-retry.yaml` (on the company-axis paths): FACe submission and
  cancellation are never retried automatically, even if the contract declares
  retries on them again.
- `examples/document-templates.php` and a README section on templates,
  presentation and PDF statuses (`202`, `304`, `ETag`, `Retry-After`), both on
  the company axis.

### Changed

- **34 existing operations of the pinned contract gain statuses, parameters or a
  request body**: conditional PDF downloads (`If-None-Match`, `304`), a `202` JSON
  body while a PDF renders or a failed render is claimed again,
  `503 pdf_artifact_not_ready` with `Retry-After`, `428`/`409`/`410` presentation
  preconditions (`409` `pdf_presentation_conflict` and
  `pdf_presentation_context_changed` on document writes and downloads), optional
  request bodies with the presentation preconditions on `issue`, `duplicate` and
  FACe `submit`, and the `submission_id` query of Facturae. The generated methods
  declare them: the `202` of the four `.../pdf` downloads is a typed response
  (`bytes` is `null`; `->object->data->pdfOutputState` and `Retry-After` say when
  to come back), a FACe replay is a typed `200`, `pdf_link` accepts both of its
  `202` bodies, and the declared errors raise `ErrorThrowable`.
- **44 existing operations gain request-body fields**: presentation preconditions,
  `pdf_template_id`, payment terms and recurring presentation policies, among
  others, now in their generated request models. `quotes.accept` and
  `proformas.accept` gain the optional `presentation_precondition` and
  `expected_presentation_uuid` (the retained capture that was reviewed; a stale
  one is refused with `409` without writing) in `AcceptQuoteRequest` and
  `AcceptProformaRequest`.
- **FACe submit and cancel are never retried automatically**: the contract no
  longer declares retries on them, so their generated methods send the request
  once. A dropped connection raises; repeat the call with the same
  `Idempotency-Key`, which the API answers by replaying the first outcome.
- **Products on the web**: products gain `slug`, `summary`, `seo`, `channels`,
  `availability`, `previous_slugs`, `promotion`, `sale_price` and
  `sale_price_from`; variants, presentations, configurations and resolved prices
  gain the active `promotion` and `sale_price`. `products.list` and
  `products.show` accept `If-None-Match` (`304`), `date` (the day the promotion
  is resolved for) and `view` (`storefront` returns only what a web shop may
  show); `products.list` also filters by `channel`, `slug` and
  `updated[gte]`/`updated[lte]`, and `date` reaches search, variants,
  presentations, configurations and the price resolution.
- Document lines of invoices, quotes, proformas and delivery notes carry
  `pack_group` (the pack a line belongs to, or `null`); recurring invoice lines
  accept it.
- Price lists: `updated[gte]`/`updated[lte]` filters on the lists and their
  items, and `409` on update, delete and item writes.
- Seats: the charge previews of employee and company seats and the employee batch
  quote gain the seats to buy, the free seats used and the pending reduction they
  cancel (the previews also the offer package lost); offer quotes gain
  `minimum_quantity` and `target_quantity`; `employee-seats.preview` accepts
  `contracted_seats` and `employee-seats.cancel` an optional body.
- `ConnectedAccount` gains `email_invoice_to_payer`, which
  `UpdateConnectedAccountRequest` accepts.
- `companies.deactivate` and `companies.delete` no longer document a `409`.
- The PDF operations document `500` with `pdf_original_unavailable`,
  `pdf_original_corrupt` and the new `pdf_original_layout_unavailable` (the
  original is intact but this API version no longer serves its layout: contact
  support).
- **An invoice with instalments falls due on the last one.** `invoices.create`,
  `invoices.issue`, `invoices.schedule` and `invoices.reschedule` document `422`
  `invoice_due_date_not_last_instalment`: a draft may store another `due_on`, but
  issuing or scheduling it with a `due_on` other than the date of the last
  instalment (or without one) is refused. On `invoices.update`, replacing
  `payment_terms` without `due_on` takes the date of the last instalment.
  `invoices.duplicate` issues the copy today and moves each instalment by the
  days between both issue dates, so `due_on` becomes the last moved instalment.
- `idempotency_key_reused` (same key, different body) is documented as a `422`.
- The README quickstart and the hand-written examples pass the company `id` to
  every company method, as `0.8.0` requires.

- **Already published by the API, now generated**: `ConnectedAccount` gains
  `fee_expenses_enabled`, `fee_expenses_tax_treatment` and `fee_expenses_since`,
  which `UpdateConnectedAccountRequest` accepts; `connection_method` gains
  `platform` (`0.8.0` could not deserialize it); `StripePayout.composition` gains
  `refunds_total`, `standalone_fee_total` and `other_total`; the
  `platform_account_subscriptions_owned_by_billing` subcode is new.

### Changed — breaking

- **15 methods change their signature**, which breaks positional callers:
  - to a request object (`Operations\…Request`): `Invoices::publicApiV1InvoicesIssue`,
    `InvoicesFaceSubmissions::publicApiV1InvoicesFaceSubmissionsSubmit`, the four
    `…Duplicate` methods of `Invoices`, `Quotes`, `Proformas` and
    `DeliveryNotes`, the `…Pdf` methods of `Quotes`, `Proformas` and
    `DeliveryNotes`, `Products::publicApiV1ProductsShow` and
    `EmployeeSeats::publicApiV1EmployeeSeatsPreview`;
  - a new optional argument before `$factuareaVersion`:
    `Invoices::publicApiV1InvoicesFacturae` (`$submissionId`),
    `TaxCatalog::publicApiV1TaxCatalogShow` (`$ifNoneMatch`, first argument),
    `Products::publicApiV1ProductsSearch` (`$date`) and
    `EmployeeSeats::publicApiV1EmployeeSeatsCancel` (`$body`).
- **Renamed response properties**: `PublicApiV1ProductsListResponse::$paginatedList`
  is `$productListData`; `PublicApiV1InvoicesFaceSubmissionsSubmitResponse::$object`
  is `$twoHundredAndOneApplicationJsonObject` (`201`), next to
  `$twoHundredApplicationJsonObject` (`200` replay); `PublicApiV1InvoicesPdfLinkResponse`
  carries the `200` in `$object` and either `202` body in `$oneOf`.
- **22 generated classes are renamed** by the name resolution of the new schemas.
  A caller that names one switches to the class the property now declares, for
  example `Components\ErrorError` → `Components\Error2` (`Errors\Error::$error`),
  `Operations\PublicApiV1InvoicesPdfFormat` → `PublicApiV1InvoicesPdfQueryParamFormat`,
  `Errors\ResponseBodyException` → `Errors\PublicApiV1PurchaseScansCreateResponseBodyException`,
  `Components\Data` → `AccountEventEnvelopeData`, `Components\Payment` →
  `CreateInvoiceRequestPayment` and `Components\Image` →
  `UploadProductGalleryImageRequestImage`. The two response body classes of
  `contacts.create`, `invoices.create`, `employee-batches.cancel` and
  `employee-batches.confirm` swap their `1`/`2` suffix, and
  `PublicApiV1RecurringInvoicesGenerateResponseBody::$data` is a
  `Components\RecurringInvoiceGenerateResult`.
- **Stricter types**: `FaceSubmission::$status` is the `FaceSubmissionStatus`
  enum (it was a string); `MarkDeliveredRequest::$deliveryDate` is a `LocalDate`;
  `quantity` is required on the update lines of invoices, quotes, proformas,
  delivery notes, recurring invoices and expenses (and `taxRate` on expense
  lines), `description`, `quantity` and `unitPrice` on corrective invoice lines,
  and `type` on the declared measures of transport documents.
- **`Product` fields the `storefront` view omits are nullable**: `price`, `stock`,
  `isActive`, `isInStock`, `isLowStock`, `supplierOfferCount`,
  `catalogAvailabilityMode`, `presentations`, `variants`, `supplierOffers`,
  `optionGroups` and `configurations`.

## [0.8.0] — 2026-10-17

The SDK moves to the **axis contract** of the public API, on top of the
published `0.7.0` (which still spoke the flat contract of production). The spec
now declares **664 operations** over **534 paths** (up from 612 over 494):
**+57 / −5**. 652 are generated; the 12 seat offer redemption operations are
still not (see *Known gaps*). The default `Factuarea-Version` is unchanged
(`FactuareaVersionHook::DEFAULT_VERSION` stays `2026-10-01`). In `0.x` a breaking
change travels in a `minor`, so this release is `0.8.0`.

What changes for a caller of `0.7.0`:

- **Company resources live under `/v1/companies/{company}/…`** and every company
  method takes the company `id` (UUID v7). This includes everything `0.7.0`
  added on flat URLs: the DeCA transport documents, the Stripe charge rules and
  non-invoiced charges, and the employee batches.
- **Account resources live under `/v1/accounts/{account}/…`**: members and their
  grants, invitations, tax ID transfers, owner transfer, webhooks, request logs,
  provisioning usage and the five API-key operations (which leave the company
  axis), plus the new managed accounts.
- **Contacts replace clients and suppliers**: one tax ID is one contact with
  accumulable `customer` / `supplier` roles, under
  `/v1/companies/{company}/contacts`.
- **`X-Active-Profile` is retired**: the `$xActiveProfile` parameter is gone from
  every signature.
- **Document amounts are decimal strings** and partial updates use `PATCH`.
- **The `oAuth2` security scheme is no longer declared** on the operations
  (the REST API accepts API keys only; the flow authorizes the MCP server):
  `Components\Security::$oAuth2` and the `Hooks\OAuth2Scope` enum are gone.
  `bearerAuth` and `apiKeyAuth` are unchanged.
- The hand-written layer (`src/Custom/`) and its tests are untouched.

The section below is the full breaking window, as measured against `0.6.0`; the
published `0.7.0` entry that follows it is kept as it was released.

### Known gaps

- The seat offer redemption operations (`/employee-seat-offer-redemptions` and
  `/gestoria-seat-offer-redemptions`, 6 each) are still not generated: their
  offer schema uses the JSON Schema `not` keyword, which the generator does not
  support. Call them over HTTP until the contract or an overlay removes it.

### Changed — breaking (since 0.6.0)

- **Every company operation lives under `/v1/companies/{company}/…`**, including
  all the surfaces `0.6.0` added on flat URLs (`tasks`, `projects`, `task-labels`,
  `task-timers`, `purchase-scans`, `purchase-scan-emails`, `notifications`,
  `agenda`, `users`, VeriFactu representation, contact imports, `series`). Each
  method takes the company id; see the detail below.
- **Partial updates use `PATCH`.** The 40 `…Update` operations that were `PUT`
  (contacts, products, invoices, quotes, proformas, delivery notes, purchase
  invoices, recurring invoices, series, tasks, projects, webhook endpoints,
  employees, work schedules, absence types and policies, …) and
  `PurchaseScans::publicApiV1PurchaseScansReview()` are now `PATCH`. Signatures
  do not change.
- `Contacts::publicApiV1ContactsRestore()` is now `POST`.
- Removed with the move to the account axis: the five company API-key operations
  and the six tax write operations (see the detail below).
- Document amounts in webhook and API payloads travel as decimal strings; the
  `2026-10-05` webhook payload version is for new endpoints only.

### Detail of the axis and account-model window

### Changed — breaking

- **Every company operation gains a required `$company` argument.** The company
  stops being inferred in silence from the credential and travels in the URL,
  where it is visible, logged and auditable. Methods that stayed positional take
  it right after the body; methods past the four-parameter threshold take it on
  their request object.

  ```php
  // Before
  $sdk->invoices->publicApiV1InvoicesList();

  // Now
  $sdk->invoices->publicApiV1InvoicesList(company: $companyId);
  ```

  The value is the company **`id`** — the one `publicApiV1AccountShow()` returns
  in `data.scope[].id` — never its tax ID or its name.

- **The identity operation moves from `/v1/account` to `/v1/me`.**
  `$sdk->account->publicApiV1AccountShow()` keeps its name and now answers on
  `/v1/me`, returning the credential's scope (`data.scope[]`) alongside its API
  key.

- **`X-Active-Profile` is retired.** The contract no longer declares it, so the
  `$xActiveProfile` parameter is gone from every signature. The axis segment
  replaces it: what used to be an ambient header is now part of the resource.

- **Amounts travel as decimal strings** and updates use `PATCH`, in step with the
  same single breaking window: see
  https://docs.factuarea.com/docs/changelog/axis-and-payload-breaking-window

### Removed — breaking

- The five API-key operations move from the company to the **account** axis:
  `$sdk->companies->apiKeys->publicApiV1CompaniesApiKeys{List,Create,Show,Revoke,RotateSecret}()`
  → `$sdk->account->apiKeys->publicApiV1AccountApiKeys{List,Create,Show,Revoke,RotateSecret}()`
  on `/v1/accounts/{account}/api-keys`. A key reaches a portfolio, not one
  company.

### Added

- **The account axis (15 operations)**: members and their module access,
  invitations, claim tokens, owner transfer and usage, under
  `/v1/accounts/{account}/…`.
- `Companies::publicApiV1CompaniesIssuingReadiness()` and
  `RecurringInvoices::publicApiV1RecurringInvoicesBulkStatus()`.
- **Parameter descriptions**: every path, query and header parameter now carries
  its description in the method docblocks and in `docs/`. Text only: no
  signature or type changes.
- **UUID v7 ids for product options and configurations**: the `id` of every
  option group, option value and configuration in `CreateProductRequest*` and
  `UpdateProductRequest*` is documented as a UUID v7; the API rejects a new one
  with another UUID version with 422. Text only: no signature or type changes.

### Account model

Regenerated a second time, from the **account-model** contract, inside the same
unpublished `0.5.0` (in `0.x` a breaking change travels in a `minor`, and this
work publishes nothing): **508 operations** in **418 paths**, **+36 / −9**
against the 481 above. Generated with Speakeasy 1.800.1; nothing generated was
edited by hand and `src/Custom/` is untouched. The default `Factuarea-Version`
is unchanged. Same single breaking window as above: see
https://docs.factuarea.com/docs/changelog/axis-and-payload-breaking-window
(the account-model news page is at
https://docs.factuarea.com/docs/changelog/account-model).

#### Removed and replaced — breaking

The claim token of an account becomes a **tax ID transfer**. Each retired method
is listed with the one that replaces it:

| Retired | Replaced by |
|---|---|
| `$sdk->account->claimTokens->publicApiV1AccountClaimTokensAccept()` | `$sdk->account->nifTransfers->publicApiV1AccountNifTransfersAccept()` |
| `$sdk->account->claimTokens->publicApiV1AccountClaimTokensCreate()` | `$sdk->account->nifTransfers->publicApiV1AccountNifTransfersCreate()` |
| `$sdk->account->claimTokens->publicApiV1AccountClaimTokensList()` | `$sdk->account->nifTransfers->publicApiV1AccountNifTransfersList()` |

`NifTransfers` also gains `publicApiV1AccountNifTransfersRevoke()`. The NIF
portfolio stays in `Companies`.

#### Removed without a replacement — breaking

- The six tax write operations are gone from the contract:
  `Taxes::publicApiV1Taxes{Create,Delete,SetDefault,SetDefaultForDocument,Toggle,Update}()`.
- The `oAuth2` security scheme is no longer declared: `Security::$oAuth2` and the
  generated `Hooks\OAuth2Scope` enum are gone. `bearerAuth` and `apiKeyAuth` are
  unchanged.
- `Components\MembershipRole` and `Components\PlatformRole` are gone with no
  replacement: the contract no longer carries `platform_role` nor
  `roles[].membership_role`. `Components\AccountMember` loses `$platformRole`
  and its `$roles` array, and `Components\AccountMemberRole` stops being the
  `{company_id, membership_role}` class and becomes the account-role enum
  (`owner`, `admin`, `member`) that `AccountMember::$role` now uses.

#### Contacts: `create` now declares two success responses — breaking

`Operations\PublicApiV1ContactsCreateResponse` loses `$object` and gains
`$twoHundredApplicationJsonObject` (200, an existing `external_id` was updated
and is returned) and `$twoHundredAndOneApplicationJsonObject` (201, contact
created). Both bodies are `{ data: BusinessContact }`. The contract declares
the two statuses separately for `POST /v1/companies/{company}/contacts`, so read
whichever the call returned; the former `$object` has no equivalent.
`Operations\PublicApiV1ContactsCreateResponseBody` is replaced by
`…ResponseBody1` (200) and `…ResponseBody2` (201).

#### Generated classes renamed — breaking

Speakeasy names the nested types of a response by position and prefixes them
when two operations would share a short name. These classes are removed and
each has a different name now; a type hint, `instanceof` or `use` of the old
name stops resolving. Properties and wire format do not change.

| Before | After |
|---|---|
| `Deliveries` | `WebhookEndpointsDeliveries` |
| `RequestLogs` | `DevelopersRequestLogs` |
| `Components\AccountEnvironment` | `Components\AccountEnvironment1` (`MeAccount::$environment`) and `Components\AccountEnvironment2` (`AccountApiKey::$environment`) |
| `Components\MeEnvironment` | `Components\MeApiKeyEnvironment` |
| `Components\Options` | `Components\CreateInvoiceRequestOptions` |
| `Components\Origin` | `Components\EventDataPaymentReversedOrigin` (`Reversal::$origin`) |
| `Components\Totals` | `Components\RecurringInvoicePreviewDocumentTotals` |
| `Components\TaxDefaultForDocuments` | `Components\DefaultForDocuments` |
| `Operations\ApiRequestLogList` | `Operations\PublicApiV1DevelopersRequestLogsListApiRequestLogList` (and `…AccountRequestLogsList…` for the account axis) |
| `Operations\Method` | `Operations\PublicApiV1DevelopersRequestLogsListMethod` (and `…AccountRequestLogsListMethod`) |
| `Operations\StatusRange` | `Operations\PublicApiV1DevelopersRequestLogsListStatusRange` (and `…AccountRequestLogsListStatusRange`) |

#### Added

- **Managed accounts** (`$sdk->managedAccounts`): `create`, `list`, `show`, the
  `plan` (`preview`, `update`), the `accessLevel` update, `management->end` and
  the reissue of the claim token of a managed account
  (`claimTokens->publicApiV1ManagedAccountsClaimTokensCreate()`, a different
  operation from the retired transfer ones).
- **Bulk import of managed accounts** (`$sdk->managedAccounts->imports`):
  `publicApiV1ManagedAccountsImportsCreate()`, `…Preview()` and `…Template()`.
  The first two send `multipart/form-data` with `accounts_file` (required) and
  `customers_file` (optional) as `Components\AccountsFile` / `CustomersFile`, plus
  an optional `options` object.
- **Account webhooks** (`$sdk->account->webhooks`): `create`, `list`, `show`,
  `update`, `delete`, `rotateSecret`, `test`, and `->deliveries` (`list`, `show`,
  `retry`). They are signed like company webhooks, so the hand-written
  `WebhookVerifier` verifies the account envelope unchanged.
- **Account request logs** (`$sdk->account->requestLogs`): `list` and `show`.
- Also on the account axis: `publicApiV1AccountProvisioningUsage()`,
  `ApiKeys::publicApiV1AccountApiKeysUpdateNifScope()`,
  `Invitations::publicApiV1AccountInvitationsShow()`,
  `Members::publicApiV1AccountMembersShow()` and the member grants
  (`Members->grants`: `list`, `show`, `update`, `delete`), plus
  `Companies::publicApiV1CompaniesStats()`.

## [0.7.0] — 2026-10-14

Regenerated from the public OpenAPI spec that adds the transport control
document (DeCA), Stripe charge rules, employee batches and seat offer
redemptions: **+41 operations, −0 operations** in the spec (612 operations over
494 paths, up from 571 over 461). No operation was removed. 29 of the new
operations are generated; the 12 seat offer redemption operations are not (see
*Known gaps*). Some generated classes gain required fields or are renamed (see
*Changed — breaking*). `Factuarea-Version` stays at `2026-10-01`
(`FactuareaVersionHook::DEFAULT_VERSION` is unchanged).

### Added

**Operations** (29 generated):

- `$sdk->transportDocuments` (new `TransportDocuments` accessor, 17 operations)
  for the electronic control document of Spanish public road freight (DeCA):
  `publicApiV1TransportDocumentsIndex()` (cursor list with `status`,
  `transport_date[gte|lte]`, `company_role`, `carrier_tax_id`,
  `delivery_note_id`, `q` and `sort`), `Statuses()`, `Show()`, `Create()`
  (`CreateTransportDocumentRequest`; only `company_role` is required, and
  `delivery_note_ids` pre-fills one shipment per delivery note), `Update()` and
  `Delete()` (drafts only), `Issue()`, `Modify()`
  (`ModifyTransportDocumentRequest`, with `reason` and `data_origin`), `Close()`,
  `Reopen()`, `Cancel()`, `Supersede()`, `Send()`, `Evidence()`, and the
  `Pdf()`, `Qr()` and `IssuanceProof()` downloads. Issuing, modifying,
  cancelling, superseding and sending are irreversible: send an
  `Idempotency-Key`. Scopes `transport_documents:read|write|transition|delete`,
  and `pdfs:read` for the PDF.
- `$sdk->stripeAutoinvoicing->accounts->chargeRules` (new `ChargeRules`
  accessor, 5 operations): `publicApiV1StripeAutoinvoicingAccountsChargeRulesList()`,
  `Create()`, `Update()`, `Delete()` and `Reorder()` manage the charge treatment
  rules of a connected account: the first matching rule decides how a charge is
  treated, for example excluding it from invoicing.
- `$sdk->stripeAutoinvoicing->accounts->nonInvoicedCharges->publicApiV1StripeAutoinvoicingAccountsNonInvoicedChargesList()`
  lists the charges a treatment rule excluded from invoicing, with
  `refunded_amount`, `refunded_at` and `net_amount`.
- `$sdk->employeeBatches` (new `EmployeeBatches` accessor, 6 operations):
  `publicApiV1EmployeeBatchesPrepare()`, `List()`, `Show()`, `RefreshQuote()`,
  `Confirm()` and `Cancel()` provision 1 to 100 employees, new or inactive, in
  one quoted purchase of their seats. Preparing and refreshing never charge;
  confirm the reviewed `quote_version` with a stable `Idempotency-Key`.

**Models and fields**:

- **DeCA**: `TransportDocument` with its parties, shipments, goods, versions
  (`TransportDocumentVersion`, with the `sha256` of each PDF) and changes, the
  issuance evidence (`TransportDocumentEvidence`) and the request of each step.
  Series accept the `transport_document` document type, and
  `PublicApiV1SeriesStatsData` reports `transport_document`. The ten
  `transport_document.*` events have their payloads and are test event types
  (`SendTestEventRequestType`).
- **Gross transport weight**: products, variants and presentations accept and
  publish `gross_weight_kg`; delivery note lines publish their frozen weight and
  the delivery note `total_gross_weight_kg` and `lines_without_weight_count`.
- **Contact imports**: `BusinessContactImport` gains `updated_count`,
  `warnings_count`, `skip_reasons`, `first_diagnostics` and
  `outcomes_truncated`, and `BusinessContactImportPreview` gains `skip`,
  `updated_count`, `warnings_count`, `skip_reasons` and `outcome_kind`.
- **Taxes**: `Tax.ownership` tells the company's own taxes from the read-only
  Factuarea catalog; the tax list filters by `ownership`.
- **Invoices and documents**: `Invoice` publishes `origin`; quotes and pro-formas
  publish `operation_regime`; stores and Stripe accounts accept an
  `invoice_note`; the quarterly dossier accepts `include_non_invoiced_charges`.

### Changed — breaking

No operation disappears, but some generated classes follow the contract:

- New required constructor arguments, so build these classes with named
  arguments: `AutomationUsage` (`activeRules`), `BusinessContactImport`,
  `BusinessContactImportError` (`row`), `BusinessContactImportPreview`
  (`skip`, `skipReasons`), `ConnectedAccount` (`connectionMethod`,
  `authorizationStatus`), `Invoice` and `InvoiceWithCheckoutBlocks` (`origin`),
  `Proforma` and `Quote` (`operationRegime`), `ProjectTasksImport`
  (`warningsTruncated`, `warningsTotal`), `Tax` (`ownership`), `UsedBy`
  (`supplierProfiles`, `recurringInvoices`, `companyTaxDefaults`) and
  `PublicApiV1SeriesStatsData` (`transportDocument`).
- `BusinessContactImport::$startedAt` and `$finishedAt` are `?\DateTime`
  instead of `?string`, and `$object` and `$entityType` are enumerations
  (`BusinessContactImportObject`, `BusinessContactImportEntityType`).
  `BusinessContactImportError::$code` and `$message` are no longer nullable.
- Renamed classes: `Components\Origin` is now
  `Components\EventDataPaymentReversedOrigin` (`Reversal::$origin` changes type
  accordingly) and `Components\Outcome` is
  `Components\BusinessContactImportOutcome` (`BusinessContactImport::$outcomes`).
- `Components\Security` loses the duplicated `http` scheme, which the published
  spec no longer declares. Authenticate with `bearerAuth`, `apiKeyAuth` or
  `oAuth2` as before.
- `Event::$data` and `WebhookDelivery::$payload` accept the new
  `transport_document.*` payloads.

### Known gaps

- The seat offer redemption operations (`/employee-seat-offer-redemptions` and
  `/gestoria-seat-offer-redemptions`, 6 each) are not generated: their offer
  schema uses the JSON Schema `not` keyword, which the generator does not
  support. Call them over HTTP until the contract or an overlay removes it.

### Notes

- The hand-written layer (`FactuareaClient`, `PageIterator`, `IdempotencyHook`,
  `FactuareaVersionHook`, `WebhookVerifier`) and its tests are unchanged.

## [0.6.0] — 2026-10-05

Regenerated from the public OpenAPI spec that adds unattended checkout on
invoice creation, the VeriFactu representation of the company and contact import
follow-up: **+7 operations, −0 operations** (571 operations over 461 paths, up
from 564 over 457). No operation was removed. Some generated classes are renamed
or change shape (see *Changed — breaking*). `Factuarea-Version` stays at
`2026-10-01` (`FactuareaVersionHook::DEFAULT_VERSION` is unchanged).

### Added

**Operations** (7):

- `$sdk->contacts->imports` (new `Imports` accessor, 2 operations):
  `publicApiV1ContactsImportsShow()` (`GET /contacts/imports/{id}`) retrieves a
  contact import with its counters, per-row outcomes and status, and
  `publicApiV1ContactsImportsErrors()` downloads its error report. Importing
  contacts now returns a stable import UUID for synchronous and queued results;
  the 429 `import_row_quota_exceeded` rejection applies when the monthly row
  allowance is exhausted.
- `$sdk->verifactu->representation` (new `Representation` accessor, 3
  operations): `publicApiV1VerifactuRepresentationShow()` retrieves the active
  representation, `publicApiV1VerifactuRepresentationRegister()` registers one
  (`RegisterCompanyRepresentationV1Request`: `kind`, `signer_name`,
  `signer_tax_id`, `granted_on`, the evidence `document` or the power-of-attorney
  reference, and an optional `valid_until`) and
  `publicApiV1VerifactuRepresentationRevoke()` revokes it. Registering and
  revoking are irreversible, so send an `Idempotency-Key`.
- `$sdk->verifactu->records->publicApiV1VerifactuRecordsRetryBlocked()`
  (`POST /verifactu/records/retry-blocked`) retries every blocked VeriFactu
  record in one call. Send an `Idempotency-Key`.
- `$sdk->series->publicApiV1SeriesUpdate()` (`PUT /series/{series}`) updates a
  series (`UpdateSeriesRequest`: `name`, `code`, `counter_reset`, `year_reset`,
  `number_format`, `initial_number`, `invoice_kind`, `document_type`). Send an
  `Idempotency-Key`.

**Models and fields**:

- **Unattended checkout on `invoices.create`**: `CreateInvoiceRequest` gains
  `payment` (`Payment`: `method`, `paid_at`, `reference`; the payment is
  registered for the whole amount due and the invoice ends up paid), `type`
  (`F1` or `F2`, `CreateInvoiceRequestType`), `prices_include_tax` and
  `operation_on`; `client_id` is optional on a simplified invoice (`F2`).
  `Options` gains `register_verifactu`. `CreateInvoiceRequestMethod` enumerates
  the payment methods (`bank_transfer`, `direct_debit`, `sepa_direct_debit`,
  `cash`, `credit_card`, `check`, `paypal`, `bizum`, `other`). When the request is
  a checkout, the response (`InvoiceWithCheckoutBlocks`, an `Invoice` plus
  three blocks) carries `verifactu` (`Verifactu`: `status`, `error_code`,
  `aeat_status`, `huella`, `qr_url`, `qr_png_base64`, `legend`, `csv`), `pdf`
  (`Pdf`: `status`, `url`, `expires_at`) and `public_url`.
  `UpdateInvoiceRequest` gains `type` and `operation_on`, and `Invoice`
  publishes `operation_on`.
- **Invoice PDF format**: `publicApiV1InvoicesPdf()` and
  `publicApiV1InvoicesPdfLink()` accept `format` (`a4`, `ticket_80`,
  `ticket_58`).
- **Series by invoice kind**: `Series.invoice_kind` and `CreateSeriesRequest`,
  `UpdateSeriesRequest` `invoice_kind` (`complete`, `simplified`, `corrective`,
  `simplified_corrective`); `publicApiV1SeriesList()` filters with `invoice_kind`
  and `invoice_kind_in`, and `publicApiV1SeriesActive()` and
  `publicApiV1SeriesDefault()` accept `invoice_kind`. `publicApiV1SeriesActive()`
  also accepts `document_type`.
- **Corrective invoices**: `CreateCorrectiveInvoiceRequest` gains
  `correction_nature` (`CorrectionNature`: `I` or `S`) and `series_id`, and its
  lines gain `unit`, `regime_key` and `exemption_reason` (enumerations) plus
  `exemption_reason_text`.
- **Annulment**: `AnnulInvoiceV1Request.revert_collections` and, on
  `CanAnnulInvoice`, `requires_collection_reversal` and
  `active_collections_amount`. The payment reversal reason gains `issued_in_error`.
- **VeriFactu records**: `VeriFactuRecord` gains `is_blocked`, `can_subsanar`,
  `aeat_error_code`, `block_reason` (`MISSING_CERTIFICATE`,
  `MISSING_REPRESENTATION`, `SYSTEM_CERTIFICATE_UNAVAILABLE`,
  `PRESENTER_NOT_ENABLED`, `SUBMISSION_REJECTED`) and
  `aeat_warning_requires_subsanation`; `VeriFactuStats` gains
  `pending_incident_count`, `blocked_incident_count` and `oldest_pending_at`;
  the subsanation result documents the UUID of the new record it creates. The
  `ErrorCode` enumeration lists the remission error codes
  (`certificate_missing`, `certificate_expired`, `certificate_revoked`,
  `certificate_nif_mismatch`, `clock_drift_exceeded`, `representation_required`,
  `system_certificate_unavailable`, `verifactu_not_enabled`).
- **VeriFactu remission mode**: `VeriFactuConfig` gains `remission_mode`
  (`own_certificate`, `social_collaborator`, `power_of_attorney`),
  `has_active_representation`, `active_representation_id`,
  `active_representation_kind`, `active_representation_valid_until`,
  `active_representation_is_expired`, `social_collaborator_available` and
  `presenter_certificate_status` (`valid`, `invalid`, `not_configured`);
  `UpdateVeriFactuSettingsV1Request` accepts `remission_mode`.
- **Invoice activity**: `InvoiceActivity.metadata` is now the typed `Metadata`
  model (`record_type`, `requires_subsanation`, `attempt`, `reason`,
  `block_reason`, `recipient`, `views_today`, `amount`, `method`,
  `changed_fields`, `downloaded_pdf`, `csv`, `aeat_error_code`,
  `aeat_error_message`, `next_retry_at`, `provider`). The timeline now includes
  the result of every VeriFactu submission, undelivered emails, the first daily
  visit to the public link and the payments registered, edited or reversed.
- **Conversions**: the responses of the delivery note, proforma and quote
  conversions expose `warnings` and `warning_codes`.
- **Contact imports**: `BusinessContactImport`, `BusinessContactImportError`
  and the `BusinessContactImportStatus` / `BusinessContactImportPreviewStatus`
  (`queued`, `running`, `completed`, `partial`, `failed`) and
  `BusinessContactImportPreviewResult` (`applied`, `skipped`, `failed`)
  enumerations; the preview rows gain `result`.
- Also: `DeclaracionResponsable` gains `components`, `producer_address` and
  `signature_types`, and `Error2` gains `line_index`.

### Changed — breaking

No operation disappears, but some generated classes follow the contract:

- `Operations\PublicApiV1InvoicesCreateResponseBody` is gone. The response of
  `publicApiV1InvoicesCreate()` is split by status:
  `PublicApiV1InvoicesCreateResponse::$twoHundredApplicationJsonObject`
  (`PublicApiV1InvoicesCreateResponseBody1`) and
  `$twoHundredAndOneApplicationJsonObject`
  (`PublicApiV1InvoicesCreateResponseBody2`) replace `$object`; both carry an
  `InvoiceWithCheckoutBlocks` in `data`.
- `CreateInvoiceRequest::$clientId` and `$seriesId` are now optional properties,
  so the constructor argument order changes: build the request with named
  arguments.
- The positional signature of `publicApiV1SeriesActive()` and
  `publicApiV1SeriesDefault()` changes, since `document_type` / `invoice_kind`
  come before `factuareaVersion`; use named arguments.
- Renamed classes: `Components\Payments` is now `Components\InvoicePayments`,
  `Components\SentVia` is `Components\InvoiceSentVia`,
  `Components\ResultEnum` is `Components\PurchaseScanEmailResult` and
  `Operations\DocumentType` is
  `Operations\PublicApiV1SeriesDefaultDocumentType`. `Invoice::$payments`,
  `Invoice::$sentVia`, `PurchaseScanEmail::$result` and the `documentType` of
  `PublicApiV1SeriesDefaultRequest` change type accordingly.
- `InvoiceActivity::$metadata` is a `Metadata` instead of an array.
- `PublicApiV1InvoicesCorrectiveResponseBody::$warnings` is now optional
  (`?array`).

### Notes

- The hand-written layer (`FactuareaClient`, `PageIterator`, `IdempotencyHook`,
  `FactuareaVersionHook`, `WebhookVerifier`) and its tests are unchanged.

## [0.5.0] — 2026-09-29

Regenerated from the public OpenAPI spec that adds the Tasks and Projects module
and separates issuing an invoice from delivering it: **+81 operations, −0
operations** (564 operations over 457 paths, up from 483 over 399). No operation
was removed or renamed, but some generated enumerations change (see
*Changed — breaking*). The default `Factuarea-Version` moves to `2026-10-01`,
the version whose contract the generated models describe.

### Added

**Tasks and projects** — 80 operations under the `projects:*`, `tasks:*`,
`users:read` and `notifications:*` scopes. Nested resources hang off their parent
accessor (`$sdk->tasks->comments`, `$sdk->projects->columns`), and every method
keeps the name derived from its `operationId` (`publicApiV1TasksCommentsCreate()`).
After the first method of a list, the rest are abbreviated to their suffix.

- **`Projects`** (22 operations): `publicApiV1ProjectsList()`, `Show()`,
  `Create()`, `Update()`, `Delete()`, `Archive()`, `Unarchive()` and
  `FindByKey()`; and, under `$sdk->projects`:
  - `columns` (5): `publicApiV1ProjectsColumnsList()`, `Create()`, `Update()`,
    `Delete()` and `Reorder()`.
  - `customFields` (4): `publicApiV1ProjectsCustomFieldsList()`, `Create()`,
    `Update()` and `Delete()`.
  - `tasks` (2): `publicApiV1ProjectsTasksExport()` and `Import()`.
  - `timeInvoices` (2): `publicApiV1ProjectsTimeInvoicesPreview()` and
    `Create()`.
  - `timeSummary` (1): `publicApiV1ProjectsTimeSummaryShow()`.
- **`Tasks`** (45 operations): `publicApiV1TasksSearch()` (`GET /tasks`),
  `Show()`, `Create()`, `Update()`, `Delete()`, `Duplicate()`, `FindByKey()`,
  `Linked()`, `Assign()`, `Unassign()`, `Status()`, `Move()`, `Reposition()`,
  `BulkUpdate()`, `BulkStatus()` and `BulkDelete()`; and, under `$sdk->tasks`:
  - `comments` (4): `publicApiV1TasksCommentsList()`, `Create()`, `Update()` and
    `Delete()`.
  - `attachments` (5): `publicApiV1TasksAttachmentsList()`, `Show()`,
    `Create()`, `Download()` and `Delete()`; `uploadLinks` (1):
    `publicApiV1TasksUploadLinksCreate()`.
  - `labels` (2): `publicApiV1TasksLabelsAssign()` and `Unassign()`.
  - `relations` (3): `publicApiV1TasksRelationsList()`, `Create()` and
    `Delete()`.
  - `entityLinks` (3): `publicApiV1TasksEntityLinksList()`, `Create()` and
    `Delete()`; `externalLinks` (3): `publicApiV1TasksExternalLinksList()`,
    `Create()` and `Delete()`.
  - `timeEntries` (5): `publicApiV1TasksTimeEntriesList()`, `Show()`,
    `Create()`, `Update()` and `Delete()`; `timer` (1):
    `publicApiV1TasksTimerStart()`.
  - `activities` (1): `publicApiV1TasksActivitiesList()`; `customFields` (1):
    `publicApiV1TasksCustomFieldsSet()`.
- **`TaskLabels`** (5 operations): `publicApiV1TaskLabelsList()`, `Show()`,
  `Create()`, `Update()` and `Delete()`.
- **`TaskTimers`** (2 operations): `publicApiV1TaskTimersCurrent()` and `Stop()`.
  They track time against tasks and are unrelated to the working-day clock of
  `TimeEntries` (clock in, clock out…): the time logged against a task is
  `$sdk->tasks->timeEntries`.
- **`Users`** (2 operations): `publicApiV1UsersMe()` and `List()`.
- **`Notifications`** (3 operations): `publicApiV1NotificationsList()`, `Read()`
  and `MarkAllRead()`.
- **`Agenda`** (1 operation): `publicApiV1AgendaList()`.

Also new:

- `Invoices::publicApiV1InvoicesIssue()` (`POST /invoices/{invoice}/issue`)
  issues a draft (definitive number, VeriFactu record when applicable) without
  emailing it. It is irreversible and consumes a series number, so send an
  `Idempotency-Key`.
- **Webhook events**: 24 new types in the `enabled_events` of
  `CreateWebhookEndpointRequest` and `UpdateWebhookEndpointRequest`, in
  `SendTestEventRequest.type` and in the `WebhookEventPayload` / `EventData`
  unions — `task.*` (10: `created`, `updated`, `deleted`, `status_changed`,
  `completed`, `assigned`, `unassigned`, `moved`, `due_soon`, `overdue`),
  `task_comment.*` (`created`, `updated`, `deleted`), `task_time_entry.*`
  (`created`, `updated`, `deleted`, `invoiced`), `project.*` (`created`,
  `updated`, `archived`, `deleted`) and the invoice events `invoice.issued`,
  `invoice.marked_sent` and `invoice.unsent`. `invoice.sent` is now flagged as
  deprecated: it is an alias of `invoice.issued`, emitted at the same instant
  with the same `data.object`. `EventDeletedObject` gains `object`, the type of
  the deleted resource.
- **API key scopes** (`CreateApiKeyV1Request`, `CreateChildApiKeyV1Request`):
  `projects:read|write|delete`, `tasks:read|write|delete`, `users:read` and
  `notifications:read|write`.
- **Automations**: four task actions (`create_task`, `change_task_status`,
  `assign_task`, `add_task_comment`); the catalog's actions expose the `module`
  that governs them (`null` when transversal); step dead-letter reasons
  `task_target_not_found`, `task_project_not_found` and `module_not_accessible`.

### Changed

- **Issuing an invoice is no longer "sending" it.** `Invoice` publishes
  `is_sent`, `issued_at` and `sent_via` (`email`, `manual` or `null`) and a closed
  `status` set — `draft`, `scheduled`, `issued`, `paid`, `partially_paid`,
  `overdue`, `cancelled`, `annulled` and the legacy `sent`. `issued` and these
  three fields are published only to callers on API version `2026-10-01` or
  later; earlier versions — this SDK's default included — keep publishing an
  issued invoice as `status: sent`, and a `scheduled_action` of `issue` as
  `draft`. The status catalog (`InvoiceStatusItem.value`) declares the same set
  and lists `issued` where earlier versions list `sent`. Pass a later
  `factuareaVersion` on the call to opt in.
- The rest of the invoice contract is available in every API version:
  `Invoices::publicApiV1InvoicesList()` filters by delivery with `is_sent` and
  accepts `status=issued` (`sent` stays an alias); `BulkStatus` accepts
  `new_status: issued`; and scheduling accepts `scheduled_action: issue`.
- **Recurring invoices** declare `generation_mode` (`draft`, `issue` or
  `issue_and_send`) on create, create-from-invoice and update, and publish it on
  `RecurringInvoice`. `send_automatically` is derived from it.

### Changed — breaking

Four generated enumerations follow the contract and lose cases, and three
response fields that were plain strings become enumerations, so code that names
those cases or compares those values must change:

- `ScheduleInvoiceRequestScheduledAction::Draft` is gone; use `::Issue`. The API
  still accepts the wire value `draft` as an alias of `issue`, but the enumeration
  only offers `Issue` and `IssueAndSend`.
- `ExportInvoicesExcelV1RequestStatus::Sent` is gone; use `::Issued` (the API
  still accepts `sent` as an alias).
- `CreateApiKeyV1RequestScope` and `CreateChildApiKeyV1RequestScope` no longer have
  `ClientsRead`, `ClientsWrite`, `ClientsDelete`, `SuppliersRead`,
  `SuppliersWrite` and `SuppliersDelete`. Those scopes belonged to the
  `/v1/clients/*` and `/v1/suppliers/*` routes retired in `0.4.0`; request
  `ContactsRead`, `ContactsWrite` or `ContactsDelete` instead.
- The default `Factuarea-Version` moves from `2026-06-04` to `2026-10-01`
  (`FactuareaVersionHook::DEFAULT_VERSION`). `2026-06-04` was never a version the
  API accepts, so requests that relied on the default were rejected with 400
  `unsupported_api_version`; `2026-10-01` is the contract these models describe
  (invoices are published as `issued`, with `issued_at`, `is_sent` and
  `sent_via`). An integration that needs the previous invoice vocabulary can send
  `Factuarea-Version: 2026-06-01` explicitly; the hook never overwrites it.
- `Invoice.status`, `WebhookEndpoint.enabled_events` and
  `WebhookEndpointWithSecret.enabled_events` declare their closed set of values
  (the nine invoice statuses above; the 149 webhook event types) and are
  therefore generated as enumerations instead of strings. Compare with the
  enumeration cases, or with their `->value`, rather than with string literals.

## [0.4.1] — 2026-09-27

Synchronizes the generated SDK with the reviewed purchase scanner contract and
updates product-facing documentation to use Expenses and Invoices. The scanner
surface covers source uploads, extraction and review, duplicate resolution,
conversion to a purchase draft, archive/restore, and inbound email history.
The default `Factuarea-Version` is unchanged.

## [0.4.0] — 2026-09-21

Regenerated from the public OpenAPI spec that publishes contacts as the sole
identity resource: **+27 operations, −28 operations** (469 operations, down from
470). Customers and suppliers are now roles (`customer` / `supplier`) of a single
contact identified by its tax ID; the public [Contact migration guide](https://docs.factuarea.com/guides/contact-migration)
covers request fields, scopes and historical IDs. The default `Factuarea-Version`
is unchanged.

### Added

- **`Contacts`** (27 operations): `publicApiV1ContactsList()`, `Search()`,
  `Show()`, `Create()`, `Update()`, `Delete()` (archive), `Restore()`,
  `Archive()`, `BulkArchive()`, `BulkCreate()`, `BulkDelete()`, `Options()`,
  `Stats()`, `Activities()`, `Import()`, `ImportTemplate()`, `PreviewImport()`,
  `FindByTaxId()`, `FindByExternalId()`, `VerifyCensus()`, `AssignContactRole()`,
  `RemoveContactRole()`, `ChangeContactRoleStatus()`,
  `BulkChangeContactRoleStatus()`, `UpdateCustomerProfile()`,
  `UpdateSupplierProfile()` and `UpdateBankAccounts()`.

### Removed — breaking

The legacy `/v1/clients/*` and `/v1/suppliers/*` routes were retired from the
public API on 2026-09-16, so the `Clients` and `Suppliers` SDKs are gone together
with their models. Every operation has a `Contacts` replacement; where the legacy
resource implied a role, filter the replacement with `roles: ["customer"]` or
`roles: ["supplier"]`:

- `Clients::publicApiV1ClientsList|Search|Show|Create|Update|Delete()` and
  `Suppliers::publicApiV1SuppliersList|Search|Show|Create|Update|Delete()` →
  `Contacts::publicApiV1ContactsList|Search|Show|Create|Update|Delete()`.
- `Clients::publicApiV1ClientsStats()` / `Suppliers::publicApiV1SuppliersStats()` →
  `Contacts::publicApiV1ContactsStats()`.
- `Clients::publicApiV1ClientsActivities()` /
  `Suppliers::publicApiV1SuppliersActivities()` →
  `Contacts::publicApiV1ContactsActivities()`.
- `Clients::publicApiV1ClientsBulkCreate()` → `Contacts::publicApiV1ContactsBulkCreate()`.
- `Clients::publicApiV1ClientsBulkDelete()` / `Suppliers::publicApiV1SuppliersBulkDelete()` →
  `Contacts::publicApiV1ContactsBulkDelete()`.
- `Clients::publicApiV1ClientsImport()` / `ImportTemplate()` →
  `Contacts::publicApiV1ContactsImport()` / `ImportTemplate()`.
- `Clients::publicApiV1ClientsVerifyCensus()` → `Contacts::publicApiV1ContactsVerifyCensus()`.
- `Clients::publicApiV1ClientsFindByTaxId()` / `Suppliers::publicApiV1SuppliersFindByTaxId()` →
  `Contacts::publicApiV1ContactsFindByTaxId()`.
- `Clients::publicApiV1ClientsFindByExternalId()` /
  `Suppliers::publicApiV1SuppliersFindByExternalId()` →
  `Contacts::publicApiV1ContactsFindByExternalId()`.
- `Suppliers::publicApiV1SuppliersBulkStatus()` →
  `Contacts::publicApiV1ContactsBulkChangeContactRoleStatus()`.
- `Suppliers::publicApiV1SuppliersToggleActive()` →
  `Contacts::publicApiV1ContactsChangeContactRoleStatus()`.

Legacy client/supplier IDs are not contact UUIDs: resolve them through the
migration guide instead of assuming equality.

## [0.3.1] — 2026-09-10

Regenerated from the Factuarea public OpenAPI spec after the variant stock
contract change: `UpdateProductVariantRequest.stock` no longer declares
`minimum: 0`. Send the current balance to leave it untouched (it may be negative
when delivered documents ran ahead of the incoming stock); any other value is a
manual set and must still be `>= 0` (422 otherwise). `CreateProductVariantRequest`
keeps `minimum: 0`. No operations added, removed or renamed.

## [0.3.0] — 2026-09-09

Regenerated from the public OpenAPI spec published with Factuarea v1.15.26:
**+57 operations, −0 operations** (470 operations over 386 paths, up from 413
over 345). Nothing removed or renamed.

### Added

- **Automation engine** (`automations` module): `Catalog` (catalog and per-trigger
  evaluable fields), `Rules` (create, list, show, update, delete, activate, pause,
  dry run), `Versions` (sealed rule versions), `Runs` (run history and replay),
  `Steps` (per-step history and replay) and `Usage` (monthly budget) — 18
  operations.
- E-commerce stores (WooCommerce/Shopify connections, orders), product options and
  configurations, price-list resolution and the stock ledger — the remaining 39
  operations published since 0.2.0.

### Fixed

- Regeneration no longer fails on the store listings: the spec declares
  `x-speakeasy-pagination` only there, and the Speakeasy PHP generator emitted a
  `next()` closure calling the request constructor with `starting_after` while the
  model exposes `startingAfter` (PHPStan: *Unknown parameter $starting_after*). A
  new overlay drops the extension so those listings paginate like every other one,
  through the hand-written page iterator. See `docs/REGENERATION.md`.

## [0.2.0] — 2026-08-06

Regenerated from the published OpenAPI spec: **+183 operations, −4 operations**
(413 operations over 345 paths, up from 234 over 192). The SDK had been pinned to
the spec frozen on 2026-06-05 and had not been regenerated since.

While the SDK is in `0.x`, a breaking change ships as a `minor`; `1.0.0` is
reserved for the API's GA. See [`docs/VERSIONING.md`](docs/VERSIONING.md).

### Removed — breaking

Four operations were renamed on the API and are gone from the SDK. Each has a
direct replacement, and three of the four replacements already shipped in
`0.1.0`, so for those the migration is a method rename:

- `Clients::publicApiV1ClientsBulkDeleteLegacy()` (`DELETE /clients/bulk`) →
  `Clients::publicApiV1ClientsBulkDelete()` (`POST /clients/bulk-delete`),
  already available in `0.1.0`. Bulk creation is now its own operation,
  `Clients::publicApiV1ClientsBulkCreate()` (`POST /clients/bulk-create`).
- `Suppliers::publicApiV1SuppliersBulkDeleteLegacy()` (`DELETE /suppliers/bulk`)
  → `Suppliers::publicApiV1SuppliersBulkDelete()`
  (`POST /suppliers/bulk-delete`), already available in `0.1.0`. Bulk
  activation/deactivation is now `Suppliers::publicApiV1SuppliersBulkStatus()`
  (`POST /suppliers/bulk-status`).
- `DeliveryNotes::publicApiV1DeliveryNotesChangeStatus()`
  (`POST /delivery_notes/{delivery_note}/change_status`) → the REST
  sub-resources, all three already available in `0.1.0`:
  `publicApiV1DeliveryNotesMarkDelivered()`, `publicApiV1DeliveryNotesCancel()`
  and `publicApiV1DeliveryNotesSign()`. Call the one matching the target status
  instead of passing the status in the body.
- `PurchaseInvoices::publicApiV1PurchaseInvoicesBySupplier($supplier)`
  (`GET /purchase_invoices/by-supplier/{supplier}`) →
  `PurchaseInvoices::publicApiV1PurchaseInvoicesList()` with `supplierId` on the
  request object, or `supplierIdIn` (`supplier_id[in]`) for several suppliers at
  once.

### Changed — breaking

The published spec now documents two optional headers, `Factuarea-Version` and
`X-Active-Profile`, on every operation. They surface as two optional method
parameters, which changes **216 of the 229 method signatures carried over from
`0.1.0`**:

- **45 methods** crossed the four-parameter threshold and now take a single
  request object instead of positional arguments. For example
  `$sdk->proformas->publicApiV1ProformasAccept($proforma, $body, $idempotencyKey)`
  becomes
  `$sdk->proformas->publicApiV1ProformasAccept(new Operations\PublicApiV1ProformasAcceptRequest(proforma: $proforma, body: $body, idempotencyKey: $idempotencyKey))`.
  Every call site of these methods must be updated.
- **171 methods** keep positional arguments but gain `?LocalDate
  $factuareaVersion` and `?string $xActiveProfile` before the trailing
  `?Options $options`. Calls that pass `$options` by name are unaffected; calls
  that pass it positionally must be updated.
- `Factuarea\Sdk\Chain` is renamed to `Factuarea\Sdk\VerifactuChain`, because the
  spec introduced a second chain resource (`TimeEntriesChain`). The accessor is
  unchanged — `$sdk->verifactu->chain` still works — so only code that type-hints
  the class name is affected.

The `Factuarea-Version` parameter is a per-call override. Leaving it `null` keeps
the existing behaviour: `FactuareaVersionHook` sets the pinned version and never
overwrites a header the caller set.

### Added

27 new resources: `absence-balances`, `absence-calendar`, `absence-policies`,
`absence-requests`, `absence-types`, `companies`, `developers`, `emails`,
`employee-invitations`, `employee-seats`, `employees`, `face_submissions`,
`gestoria`, `holidays`, `integrations`, `monthly_time_record_closes`,
`payment_methods`, `payouts`, `payroll_export_formats`, `presence`,
`stripe_autoinvoicing`, `tax-catalog`, `time_balances`, `time_corrections`,
`time_entries`, `time_tracking_settings`, `work_schedules` — most of them the
time-tracking and HR module, which the SDK did not cover at all.

New operations on 14 existing resources: `invoices`, `account`, `clients`,
`deliveryNotes`, `proformas`, `quotes`, `purchaseInvoices`, `products`,
`suppliers`, `recurringInvoices`, `series`, `taxReports`, `webhookEndpoints`,
`verifactu`.

### Notes

- `Factuarea-Version` moves to `2026-10-01`
  (`FactuareaVersionHook::DEFAULT_VERSION`); see *Changed — breaking*.
- The hand-written layer (`FactuareaClient`, `PageIterator`, `IdempotencyHook`,
  `FactuareaVersionHook`, `WebhookVerifier`) and its tests are unchanged: they
  live outside the Speakeasy-managed file set.

## [0.1.0] — 2026-06-05

Initial pre-GA release.

### Added

- Type-safe PHP 8.2+ SDK (`Factuarea\Sdk`) covering the 234 operations of the
  Factuarea public API v1, generated with Speakeasy from the pinned OpenAPI
  document (`spec/openapi.json`, source commit `e822661bc`).
- Bearer API-key authentication; the key prefix (`fact_test_` / `fact_live_`)
  selects the environment.
- `FactuareaClient::create()` ergonomic factory entry point.
- Pinned `Factuarea-Version: 2026-06-04` header sent on every request
  (`FactuareaVersionHook`), so API behaviour stays stable until the SDK is
  upgraded. See `docs/VERSIONING.md` for the `Factuarea-Version` ↔ SDK-version
  mapping.
- Automatic backoff retries on `429` + `5xx` (honouring `Retry-After`), never on
  other `4xx`.
- Automatic `Idempotency-Key` (UUID v4) on every mutating request, reused across
  retries; overridable per call.
- Cursor auto-pagination via `PageIterator` over the canonical
  `{ data, has_more, next_cursor }` envelope.
- Typed error hierarchy exposing the full error envelope, including `request_id`;
  the API key is never present in any exception message.
- HMAC-SHA256 webhook signature verifier (`WebhookVerifier`) matching the backend
  scheme (`Factuarea-Signature: t=<unix>,v1=<hex>`), with constant-time
  comparison, configurable timestamp tolerance, and rotation grace-window support.

### Notes

- The `Factuarea-Version` baseline for this release is `2026-06-04` (the date of
  the OpenAPI spec frozen in P0, source commit `e822661bc`).
- Pre-GA `0.x`: the public surface may change before `1.0.0`, which is tied to the
  API's GA event. See `SUPPORT.md` and `docs/VERSIONING.md`.

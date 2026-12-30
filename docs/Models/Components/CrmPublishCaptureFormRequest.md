# CrmPublishCaptureFormRequest

Publishing a contact form is rejected with 422 unless the draft has privacy_notice and privacy_policy_url; drafts without them can still be saved.


## Fields

| Field              | Type               | Required           | Description        |
| ------------------ | ------------------ | ------------------ | ------------------ |
| `expectedVersion`  | *int*              | :heavy_check_mark: | N/A                |
| `snapshotChecksum` | *string*           | :heavy_check_mark: | N/A                |
| `confirmed`        | *bool*             | :heavy_check_mark: | N/A                |
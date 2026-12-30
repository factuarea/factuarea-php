# ExportCrmInsightsResponseBody2

The export was requested. Follow it with the status operation and download it when it is ready.


## Fields

| Field                                                                                            | Type                                                                                             | Required                                                                                         | Description                                                                                      |
| ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------ |
| `data`                                                                                           | [Components\ExportCrmInsightsV1Resource](../../Models/Components/ExportCrmInsightsV1Resource.md) | :heavy_check_mark:                                                                               | The export as it was requested. Its current status is read with the status operation.            |
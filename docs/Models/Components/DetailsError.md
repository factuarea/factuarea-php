# DetailsError


## Fields

| Field                                                                        | Type                                                                         | Required                                                                     | Description                                                                  |
| ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- | ---------------------------------------------------------------------------- |
| `line`                                                                       | *?int*                                                                       | :heavy_minus_sign:                                                           | Line of the file the error refers to; `0` is an error of the whole schedule. |
| `message`                                                                    | *?string*                                                                    | :heavy_minus_sign:                                                           | What is wrong with that line.                                                |
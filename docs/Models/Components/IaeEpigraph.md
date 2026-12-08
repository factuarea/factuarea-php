# IaeEpigraph

An epigraph of the official IAE list of the LROE. It is catalog data identified by its `code`: it has neither `object` nor `id`.


## Fields

| Field                                             | Type                                              | Required                                          | Description                                       | Example                                           |
| ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- | ------------------------------------------------- |
| `code`                                            | *string*                                          | :heavy_check_mark:                                | Epigraph code.                                    | 276300                                            |
| `description`                                     | *string*                                          | :heavy_check_mark:                                | Official description of the epigraph, in Spanish. | PROGRAMADORES Y ANALISTAS DE INFORMATICA          |
| `forNaturalPersons`                               | *bool*                                            | :heavy_check_mark:                                | Whether it applies to natural persons.            | true                                              |
| `forAttributionEntities`                          | *bool*                                            | :heavy_check_mark:                                | Whether it applies to attribution entities.       | false                                             |
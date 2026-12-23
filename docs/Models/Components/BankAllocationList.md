# BankAllocationList

The allocations of a bank movement, under `data`. There is no pagination and no cursor: a movement has a few dozen allocations at most.


## Fields

| Field                                                                         | Type                                                                          | Required                                                                      | Description                                                                   |
| ----------------------------------------------------------------------------- | ----------------------------------------------------------------------------- | ----------------------------------------------------------------------------- | ----------------------------------------------------------------------------- |
| `data`                                                                        | array<[Components\BankAllocation](../../Models/Components/BankAllocation.md)> | :heavy_check_mark:                                                            | Allocations of the movement.                                                  |
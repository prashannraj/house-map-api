# Model Relationship Consistency Report

## Summary

134 modular model source files exist. 75 files are placeholders with no relationship methods. The remaining 59 model files have some implementation or relationship code.

This report treats a model as complete only when all documented relationships for that entity are represented.

## Verified Relationships

| Relationship | Result | Evidence |
|---|---|---|
| Property -> building pivots | MATCH | `Property::buildingRelationships()` |
| Building -> property pivots | MATCH | `Building::propertyRelationships()` |
| HouseMapArchive -> versions/property/building pivots | MATCH | Core archive model methods |
| Document -> versions/storage/checksums | MATCH | Core document model methods |
| OwnershipParty -> citizen/legal entity | MATCH | `OwnershipParty` methods |
| Permit -> applicant/submission/decision | MATCH | Core permit model methods |
| WorkflowDefinition -> stages/transitions/instances | MATCH | Core workflow model methods |
| GIS dataset -> CRS/import/features | MATCH | Core GIS model methods |
| DigitizationJob -> batch/archive/mappings/errors | MATCH | Core digitization model methods |
| OcrResult -> fields/reviews/job | MATCH | Core OCR model methods |

## Relationship Mismatches

| ID | Module | Model | Discrepancy | Severity |
|---|---|---|---|---|
| RM-001 | 04 Citizen | 9 child models | Placeholder relationship methods | HIGH |
| RM-002 | 05 Property | 5 child models | Placeholder relationship methods | HIGH |
| RM-003 | 06 Building | 7 child models | Placeholder relationship methods | HIGH |
| RM-004 | 07 Archive | 6 child models | Placeholder relationship methods | HIGH |
| RM-005 | 08 Document | 5 child models | Placeholder relationship methods | HIGH |
| RM-006 | 09 Permit | 3 child models | Placeholder relationship methods | HIGH |
| RM-007 | 10 Technical Review | 5 child models | Placeholder relationship methods | HIGH |
| RM-008 | 11 Workflow | 5 child models | Placeholder relationship methods | HIGH |
| RM-009 | 12 GIS | 4 child models | Placeholder relationship methods | HIGH |
| RM-010 | 13 Digitization | 3 child models | Placeholder relationship methods | MEDIUM |
| RM-011 | 14 OCR | 2 child models | Placeholder relationship methods | MEDIUM |
| RM-012 | 15 Citizen Portal | 3 child models | Placeholder relationship methods | MEDIUM |
| RM-013 | 16 Public Verification | 3 child models | Placeholder relationship methods | HIGH |
| RM-014 | 17 Reporting | 3 child models | Placeholder relationship methods | MEDIUM |
| RM-015 | 18 Audit | 5 child models | Placeholder relationship methods | CRITICAL |
| RM-016 | 19 Integration | 6 child models | Placeholder relationship methods | HIGH |
| RM-020 | 20 System Configuration | 4 child models | Placeholder relationship methods | MEDIUM |

## Base Model

`BaseUuidModel` uses `HasUuids` and `HasFactory`, but the majority of child models inherit it and still lack application relationships.

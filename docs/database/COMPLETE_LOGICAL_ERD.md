# Complete Logical ERD

The complete Mermaid source is maintained in [ERD/master_erd.mmd](./ERD/master_erd.mmd).

## Cardinality Summary

- User to status: many-to-one
- User to profile: one-to-zero-or-one
- Municipality to wards/organizations: one-to-many
- Organization to departments: one-to-many
- Organization hierarchy: effective-dated parent/child many-to-many
- Citizen/legal entity to ownership party: zero-or-one to zero-or-one, exactly-one party source
- Property to ownership party: many-to-many through historical owner relationships
- Property to land parcel: many-to-many through effective-dated relationships
- Property to building: many-to-many through effective-dated relationships
- Archive to property/building: optional many-to-many through explicit pivots
- Archive to versions: one-to-many append-only
- Document to versions: one-to-many append-only
- Permit to applicant/property/building: citizen/legal applicant relationships plus explicit property/building links
- Workflow instance to stages/actions/histories: one-to-many
- GIS dataset/feature to CRS: many-to-one source and optional target
- Public verification allowlist to tokens: one-to-many

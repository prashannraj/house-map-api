# Migration Dependency

## Executed in Development

All migrations are recorded in the live migration table.

1. Core Laravel: `users`, cache, jobs
2. Sanctum
3. Spatie Permission
4. Identity
5. Organization and wards
6. Departments and employees
7. Citizen, legal entity, ownership, property, and parcel
8. Building
9. Archive and documents
10. Permit, review, workflow, and inspection
11. GIS and PostGIS
12. Digitization, OCR, citizen portal, and public verification
13. Reports, audit, notifications, integration, and configuration

## Dependency Groups

### Core

- User before direct user foreign keys
- Spatie permissions after role/permission UUID tables
- Sanctum after UUID users

### Organization

- Municipality before organizations and wards
- Organization type before organizations
- Organizations before departments and assignments

### Ownership and Property

- Citizen and legal entity before ownership parties
- Property and ownership party before owner relationships
- Property and parcel before effective-dated property/parcel pivots

### Building and Archive

- Property/building before building-property pivots
- Archive roots/status before archive versions/metadata/pivots
- Documents before document pivots

### Permit and Workflow

- Permit/property/citizen/legal entity/organization before applications
- Workflow definitions/stages before instances/actions/histories
- Technical review before findings/assignments/attachments

### GIS

- PostGIS extension must be available
- CRS metadata before datasets
- Datasets/import histories before spatial features
- Features before property/building/parcel spatial pivots

## Safe Migration Rules

- Preserve applied migrations.
- Use additive reversible migrations for later changes.
- Back up live data before data transformation.
- Never drop or rewrite applied migration history.
- Never execute fresh, wipe, drop database, truncate, or destructive table operations without explicit disposable-development authorization.

# Database Audit Report

## Audit Scope

Read-only repository and development-database audit performed for the Janakpur House Map system.

Inspected:

- Laravel migrations
- 134 modular model source files
- Database configuration
- Seeders and factories
- API routes
- Live PostgreSQL 19.0 schema
- PostGIS 3.7.0 extensions
- Migration status
- Existing automated tests

## Executive Findings

| Area | Status | Evidence |
|---|---|---|
| Laravel/PostgreSQL configuration | VERIFIED | Development database is `house_map_db` over PostgreSQL 19.0. |
| Migration application | VERIFIED | All application migration batches are recorded as ran in development. |
| User UUID identity | VERIFIED | Live `users.id`, sessions, Sanctum, and Spatie morph IDs are UUID-compatible. |
| Business entity UUIDs | VERIFIED | Application primary keys use UUID. |
| PostGIS | VERIFIED | PostGIS, raster, topology, and address standardizer extensions are installed. |
| Spatial foundation | EXISTING | Geometry/geography columns and GiST indexes exist. |
| Models | EXISTING / INCORRECT | 134 model files exist; placeholder relationship implementations remain. |
| API application layer | MISSING | No module controllers, requests, resources, policies, or routes beyond `/api/user`. |
| Seed data | EXISTING | Only a basic example user seeder/factory exists; no municipal reference seed data exists. |
| Audit protection | MISSING | No database role or trigger protects audit rows. |
| Public verification behavior | MISSING | Table foundation exists; endpoints and allowlist enforcement do not. |
| Official numbering | BLOCKED | Configurable foundation exists, official format/reset rules are not confirmed. |
| Production CRS | BLOCKED | Source GIS data and official municipality CRS remain unavailable. |

## Existing Tables and Entities

The live development database contains migrated tables for Modules 01-20, plus Laravel/package and PostGIS system tables. Application inventory is documented in [DATA_DICTIONARY.md](./DATA_DICTIONARY.md).

## Existing Implementations

### Authentication and Organization

- UUID `users`
- User statuses, profiles, status histories, login activity
- Municipalities, organization types, organizations, wards
- Organization hierarchies, addresses, contacts, configurations
- User organization and ward assignments
- Departments, employee statuses/designations, assignments, contacts, and account mappings

### Citizen, Property, and Building

- Citizens, addresses, contacts, identity references, mappings, and documents
- External legal entities and exactly-one-source ownership parties
- Property, parcels, addresses, locations, registration references, historical records
- Property ownership and parcel relationships
- Buildings, floors, units, structures, classifications, usage types, and historical records

### Archive and Document

- House map archive roots, references, metadata, statuses, classifications, registrations, and versions
- Property/building archive relationship pivots
- Documents, versions, metadata, storage references, checksums, access permissions, download logs
- Explicit archive/property/building/citizen/permit/review document pivots

### Permit and Workflow

- Permit types/statuses/applications/relationships/submission/decisions
- Workflow definitions/stages/transitions/instances/actions/histories
- Technical reviews, assignments, findings, comments, approvals
- Inspections and reports

### GIS

- Spatial reference metadata
- GIS datasets/import histories
- Spatial features with geometry/geography
- Property/building/parcel spatial pivots

### Supporting Modules

- Digitization, OCR, citizen portal, public verification, reports, audit, notifications
- External integrations, API/webhook logs, settings, reference numbering, localization

## MISSING or PARTIAL Components

1. Complete Eloquent relationships for 66 remaining generated model files.
2. Controllers, API routes, validation requests, resources, and policies.
3. Audit database roles/triggers/retention implementation.
4. GIS import validation and transformation services.
5. Public-verification allowlist and token endpoint behavior.
6. Official reference numbering formats and reset policies.
7. Municipal CRS/SRID seed data.
8. Redis runtime verification.
9. S3/MinIO runtime verification.
10. Municipal approval/permission taxonomy seeds.

## INCORRECT or Risky Structures

| Component | Finding | Status |
|---|---|---|
| Building primary relationship | No exactly-one-current SQL rule is enforced | INCORRECT if business approval required exactly one |
| Audit logs | Schema exists but application roles/triggers absent | INCORRECT for claimed append-only protection |
| Version tables | Separate original/processed records exist | Existing, not application-protected |
| `building_document_references` | Module 06 and 08 merge by explicit document pivot | PROPOSED; metadata fields are outside this table |
| Soft deletion | Only mutable entities listed in migrations use soft deletes | VERIFIED for source migrations |

## Database Safety

No `migrate:fresh`, `db:wipe`, database drop, table drop, truncate, or destructive alteration was used. All implementation evidence came from additive migrations and development reads.

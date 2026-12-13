# Database Architecture

## Runtime

- Laravel 13
- PHP 8.5 verified in the development environment
- PostgreSQL 19.0
- PostGIS 3.7.0
- Sanctum
- Spatie Permission
- Redis configured but runtime unverified
- S3/MinIO integration configured as infrastructure dependency; runtime unverified

## Identity Strategy

**VERIFIED:** Business and authentication UUID identity is used in live development PostgreSQL.

- `users.id`: UUID
- Business entity primary keys: UUID
- Direct user foreign keys: UUID
- Sanctum `tokenable_id`: UUID
- Sanctum token primary key: bigint package-owned
- Spatie role/permission IDs: UUID
- Spatie morph/model IDs: UUID

Do not convert `users` to another key strategy without a migration, data mapping, backup, and package compatibility plan.

## Core Rules

- PostgreSQL is the system of record.
- UUIDv7 is preferred for generated application identities where practical.
- Explicit foreign keys are required.
- Polymorphic document relationships are not used.
- Historical relationships use effective dates or append-only history tables.
- Archive and document originals require restrictive deletion policies.
- JSONB is used only for flexible source metadata, snapshots, payloads, or approved allowlists.
- Organization and ward scope is explicit where the entity requires tenant-like authorization.
- Database constraints enforce only confirmed semantics.

## Normalization

The design uses normalized lookup tables and explicit relationship pivots. It avoids direct duplicated property/building owner foreign keys.

Justified denormalization:

- Workflow current-stage summary in `workflow_instances`
- Permit/status current summary in permit applications
- Document integrity summary and version references
- Report execution parameters and result metadata

## Delete Policy

Soft deletes are implemented only on migrations that define `deleted_at`.

Examples:

- Users
- Municipalities
- Organizations
- Wards
- Departments
- Employee statuses/designations
- Citizens
- Legal entities
- Properties
- Land parcels
- Buildings
- House map archives
- Documents
- Technical reviews
- External systems and API clients

Original archive and document versions use restrictive foreign keys and must not be silently replaced or deleted.

## Pending Decisions

These items are **BLOCKED** until municipal or technical approval:

- Official reference numbering formats
- Fiscal/calendar reset rules
- Legal entity identifier requirements
- Ownership share enforcement
- Official permit/inspection/building/archive classifications
- Public verification allowlist fields
- Production municipality CRS/SRID
- Audit database roles, triggers, and retention

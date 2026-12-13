# Migration Status Report

## Live Development Database

Connection: PostgreSQL 19.0 / `house_map_db`.

No production migration status was inferred.

## Applied Migration Status

All inspected migrations are recorded as ran:

- Foundation Laravel migrations
- Sanctum migration
- Spatie Permission migration
- Identity/organization/department migrations
- Citizen/property/building/archive/document migrations
- Permit/workflow/GIS/migration/public/supporting migrations

## Migration Safety

- No `migrate:fresh` executed.
- No `db:wipe` executed.
- No `TRUNCATE` executed.
- No database drop executed.
- No applied migration file was deleted or rewritten.

## Package Migrations

- Sanctum token table uses UUID `tokenable_id` and bigint token ID.
- Spatie permission and morph IDs use UUID.
- Laravel users and sessions use UUID.

## Remaining Migration Decisions

- Official numbering formats and reference seeds.
- Municipal CRS seeds.
- Audit role/trigger privileges.
- Exactly-one current building relationship SQL rule.
- Public-verification allowlist seeds and subject fields.

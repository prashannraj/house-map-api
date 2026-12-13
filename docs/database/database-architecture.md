# Database Architecture

## Repository State

- Laravel 13.46.0, PHP 8.5.13, Composer 2.11.4.
- PostgreSQL 19.0 is reachable at `127.0.0.1:5432`; the configured database is `house_map_db`.
- PostGIS 3.7.0 is enabled in the configured database.
- Laravel PDO PostgreSQL support is available.
- Redis is configured for cache and queues, but Redis runtime verification is required separately. The absence of `redis-cli` on the Windows `PATH` is not proof that Redis is unavailable.
- `.env.example` contains SQLite defaults, while the active `.env` uses PostgreSQL.
- Existing package installations include Sanctum, Spatie Permission, Spatie Activitylog, AWS S3 Flysystem, and Maatwebsite Excel.
- Actual tracked source migrations and models use UUID `users`, UUID package pivots, and UUIDv7 generation in Phase 3 application records.
- `migrate:status` cannot confirm live deployment because the configured PostgreSQL database reports that the migration table is absent.
- Package migration tracking is not confirmed to represent live database state. The absence of migration records does not prove that the database is empty or that tables do not exist.
- The repository currently contains Phase 3 source migrations/models that use UUID primary keys for the `users` table and business entities. These source changes are not evidence of formal architecture approval or successful live database deployment.

## UUID Identity Strategy

### Strategy A - Convert `users` to UUID

Advantages:

- Single UUID identity model across authentication and business entities.
- Sanctum `tokenable_id`, Spatie morph keys, sessions, audit, assignments, and review tables can use UUID foreign keys consistently.
- Simplifies future relationship design.

Costs and risks:

- Requires replacing or rebuilding the Laravel `users` primary key.
- Foreign keys in `sessions`, Sanctum, Spatie, application assignments, audit, employee mappings, and later citizen mappings must be rebuilt.
- Existing user data and data in package pivot tables require a mapped, staged migration.
- The migration may require application downtime or multi-step deployment.
- Sanctum and Spatie package migrations must use UUID-compatible columns; package behavior must be tested.

### Strategy B - Retain `users` as bigint

Advantages:

- Preserves Laravel and package-managed authentication tables and existing package IDs.
- Lower migration risk for populated installations.
- Business entities can use UUID keys independently.
- Sanctum and Spatie remain package-compatible without changing their ID assumptions.

Costs and risks:

- Authentication subjects use bigint IDs while business entities use UUID IDs.
- Every future user foreign key must explicitly choose the bigint or UUID type.
- Mixed IDs are manageable but require strict model/migration conventions.

### Confirmed Actual Source and Recommended Strategy

The repository source is internally aligned to **UUID `users`**: the base migration creates `users.id` as UUID, the Phase 3 migration uses `foreignUuid`, the Sanctum migration uses `uuidMorphs`, the Spatie migration uses UUID role/permission and model morph columns, and `User` uses `HasUuids`.

**Recommendation: retain and finish the current UUID Strategy A for source code and future migrations; do not execute or alter it as a live conversion until the target database is inspected and backed up.** This is not a recommendation to convert a live bigint database because the live database is not confirmed from migration status. If live schema inspection proves that bigint users already exist, stop and prepare a separate data-mapped, staged migration rather than running the tracked UUID migrations against it.

Business entities remain UUID keyed. Direct user foreign keys use `foreignUuid('user_id')` in the current source. Sanctum and Spatie pivots are UUID-compatible in the tracked package migrations. The package vendor stubs use bigint by default, so project package migrations must remain aligned to UUID and must not be recreated from vendor stubs.

## Core Architecture Decisions

- PostgreSQL is the system of record.
- Business entities use UUIDv7 primary keys where ordered generation is useful; UUIDv4 is also permitted for externally supplied identities.
- Tenant-like ownership is explicit through `municipality_id`, `organization_id`, and `ward_id` where applicable.
- Historical relationships use effective start/end dates or append-only history tables.
- Approved, archived, audit, and original document records are not silently deleted or overwritten.
- JSONB is limited to genuinely flexible payloads.
- PostGIS geometry and geography columns use source CRS metadata and GiST indexes.
- Soft deletes exist only on mutable/domain entities that are explicitly listed below.
- Application authorization does not replace database constraints or database role separation.

## Confirmed vs Pending Decisions

Confirmed:

- PostgreSQL/PostGIS and Laravel 13.
- REST API and modular monolith.
- 100,000+ archive record target.
- UUIDs for business entities.
- Sanctum and Spatie Permission.
- Object storage for binaries.
- Nepali/English content support.
- No public access to original house-map PDFs or sensitive ownership data.

Pending:

- Live target database/user-ID verification and migration-table backup status.
- Official numbering formats and prefixes.
- Municipality CRS and authoritative cadastral datasets.
- Ownership-share rules and legal entity identifier requirements.
- Whether every archive record is permitted to relate to one or multiple properties/buildings.
- Public verification allowlist fields.
- Audit database roles and retention periods.

## Recommended Modular Structure

```text
app/Modules/
  Identity/
  Organization/
  HumanResource/
  Citizen/
  Property/
  Building/
  Archive/
  Document/
  Permit/
  TechnicalReview/
  Workflow/
  GIS/
  Digitization/
  OCR/
  CitizenPortal/
  PublicVerification/
  Reporting/
  Audit/
  Integration/
  SystemConfiguration/
```

## Risks

1. Live data may exist despite missing migration records.
2. UUID conversion of `users` can invalidate package pivots and foreign keys.
3. Redis readiness is unverified.
4. S3/MinIO credentials must remain external to source control.
5. Official CRS and cadastral fields remain unknown.
6. Citizen identity and ownership data require restricted access and audit protection.
7. Polymorphic document relationships would weaken referential integrity and are therefore excluded.

## Implementation Status

- **Implemented:** Modules 01-20 database migrations exist and ran successfully in the disposable development PostgreSQL database.
- **Implemented:** UUID business keys, explicit ownership parties, historical pivots, document/archive versions, and PostGIS spatial foundations.
- **Partially implemented:** Eloquent models and relationship methods; 66 placeholder models remain after Module 04 Citizen completion.
- **Tested:** 9 PHPUnit tests and 25 assertions execute successfully for foundation and database integrity behavior.
- **Pending:** Municipal reference formats, CRS, ownership-share rules, permit classifications, public-verification allowlist, and audit retention.
- **Blocked:** Audit enforcement, public-verification behavior, Redis/object-storage runtime, and incomplete module relationship coverage.

# Database Consistency Report

## Verified Status

| Item | Documentation | Actual | Classification | Severity |
|---|---|---|---|---|
| PostgreSQL | PostgreSQL 19/PostGIS | PostgreSQL 19.0/PostGIS 3.7.0 live | MATCH | LOW |
| Migration application | Migration dependency order | All migration batches are recorded as ran | MATCH | LOW |
| Business UUID IDs | UUID for applicable entities | 150 application/package UUID columns verified by live schema | MATCH | LOW |
| `users` ID | UUID in tracked source | Live `users.id` is UUID | MATCH | LOW |
| Sessions user ID | UUID-compatible | Live `sessions.user_id` is UUID | MATCH | LOW |
| Sanctum tokenable ID | UUID-compatible | Live `personal_access_tokens.tokenable_id` is UUID | MATCH | LOW |
| Spatie morph IDs | UUID-compatible | Live morph `model_id` columns are UUID | MATCH | LOW |
| Package token IDs | Package-native bigint | Live `personal_access_tokens.id` is bigint | MATCH | LOW |
| Organization hierarchy | Effective-dated pivot | Migration and table exist | MATCH | LOW |
| Ownership party | Exactly one citizen/legal entity | PostgreSQL exactly-one check exists | MATCH | LOW |
| Property owner share | Decimal/rational proposed | Decimal columns and share check exist | MATCH | MEDIUM |
| Property/parcel history | Effective-dated pivot | Migration and table exist | MATCH | LOW |
| Building/property history | Effective-dated pivot | Migration and table exist | MATCH | LOW |
| Building primary rule | Exactly one current/primary pending | Not SQL-enforced | SCHEMA_MISMATCH | HIGH |
| Archive/property history | Explicit pivot | Migration and table exist | MATCH | LOW |
| Archive/building history | Explicit pivot | Migration and table exist | MATCH | LOW |
| Archive originals | Append-only/restrictive | `restrictOnDelete` archive version FK; no database update/delete trigger | UNVERIFIED | HIGH |
| Document originals | Append-only/restrictive | Document versions exist; no update/delete trigger | UNVERIFIED | HIGH |
| Document pivots | Explicit FKs | Migration and tables exist | MATCH | LOW |
| PostGIS geometry | Geometry/geography + GiST | Live geometry/geography columns and GiST indexes exist | MATCH | LOW |
| Municipality CRS | Pending; do not invent | No SRID values seeded | MATCH | LOW |
| `building_document_references` | Defined in both Module 06 and Module 08 | One pivot table exists for document_id; Module 06 metadata fields are absent | SCHEMA_MISMATCH | MEDIUM |
| Audit log protection | Insert-only/role or trigger | No role/triggers in migrations | SCHEMA_MISMATCH | CRITICAL |
| Public verification fields | Municipal allowlist pending | Generic allowlist table exists | UNVERIFIED | HIGH |
| Reference numbering | Configurable foundation | Tables and allocator exist | MATCH | LOW |
| Unsafe numbering | No MAX(id)+1 | Allocator uses locked sequence row | MATCH | LOW |

## Migration Status

All 15 migration source files are recorded as ran in the development database. Live application tables are 150+ when PostgreSQL/PostGIS package/system tables are included.

Package table tracking is not a production deployment guarantee.

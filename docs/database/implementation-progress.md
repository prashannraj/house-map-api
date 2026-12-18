# Database Implementation Progress

Status vocabulary:

- **Designed**: documented but not necessarily implemented.
- **Implemented**: migration and primary source implementation exist.
- **Tested**: applicable automated test has executed.
- **Pending**: awaits an approved municipal or technical decision.
- **Blocked**: cannot be safely completed until the identified dependency is resolved.

## Phase Summary

### Phase 1 - Documentation Review

Status: **Completed**

- Reviewed all database Markdown documents.
- Confirmed the UUID source strategy and live database state.
- Identified municipal and technical blockers.
- Added the final database approval checklist.

### Phase 2 - Schema Implementation

Status: **Implemented and migrated**

Created migrations:

- `2026_12_13_120100_create_phase4_citizen_ownership_property_tables.php`
- `2026_12_13_120200_create_phase5_building_tables.php`
- `2026_12_13_120300_create_phase6_archive_document_tables.php`
- `2026_12_13_120400_create_phase7_permit_review_workflow_tables.php`
- `2026_12_13_120500_create_phase8_gis_tables.php`
- `2026_12_13_120600_create_phase9_processing_public_tables.php`
- `2026_12_13_120700_create_phase10_supporting_tables.php`

Database changes:

- Added Modules 04-20 entity tables.
- Added UUID foreign keys and primary keys where documented.
- Added exactly-one ownership-party and permit-applicant checks.
- Added effective-dated pivots for property ownership, buildings, parcels, archives, and spatial references.
- Added original/processed archive and document version structure.
- Added PostGIS geometry/geography columns and GiST indexes.
- Preserved package-managed Sanctum, Spatie, jobs, cache, and migration tables.

Migration result:

- All migration batches ran successfully in the disposable development PostgreSQL database.
- Migration status records each implementation batch as ran.
- No destructive `fresh`, `wipe`, `DROP DATABASE`, or `TRUNCATE` command was used.

### Phase 3 - Database Validation

Status: **Tested for schema core**

- Verified live `users.id` and Sanctum/Spatie UUID types.
- Verified application foreign-key targets.
- Verified PostGIS GiST indexes.
- Verified ownership-party and permit-applicant constraints.
- Verified UUID application primary-key types.

Test result:

- PHPUnit suite passed 9 tests and 25 assertions after integrity-test creation.

### Phase 4 - Model and Numbering Implementation

Status: **Completed for model placeholder pass**

Completed:

- Created a shared `BaseUuidModel`.
- Created modular model directories for all proposed business entities.
- Implemented core relationships for citizen, property, building, archive, document, permit, ownership, workflow, technical review, GIS, digitization, OCR, and numbering entities.
- Added transaction-safe configurable reference-number allocation.
- Added focused UUID, relationship, historical-pivot, version, and numbering tests.

Not complete:

- No placeholder model bodies remain across modular model directories.
- Municipal numbering formats and reset policies remain pending.
- Audit database role/trigger enforcement remains pending.
- Redis and object-storage runtime readiness remain pending.
- Municipal CRS, ownership-share, permit, public-verification, and approval rules remain pending.

## Module Completion Status

| Module | Migration | Core Models | Relationships | Tests | Status |
|---|---|---|---|---|---|
| 01 Identity/User | Implemented | Implemented | Partial | Existing foundation test | Implemented |
| 02 Organization/Ward | Implemented | Implemented | Existing | Foundation test | Implemented |
| 03 Department/Employee | Implemented | Implemented | Existing | Foundation test | Implemented |
| 04 Citizen | Implemented | Complete | Complete | CitizenModelsTest and integrity test | Completed |
| 05 Property/Land Parcel | Implemented | Complete | Complete | DatabaseIntegrityTest | Completed |
| 05 Property/Land Parcel | Implemented | Generated | Core complete, children partial | Integrity test | Partially implemented |
| 06 Building | Implemented | Generated | Core complete, pivots complete | Integrity test | Partially implemented |
| 07 Archive | Implemented | Generated | Core complete, children partial | Integrity test | Partially implemented |
| 08 Document | Implemented | Generated | Core complete, versions complete | Integrity test | Partially implemented |
| 09 Permit | Implemented | Generated | Core complete, children partial | Not yet module-specific | Partially implemented |
| 10 Technical Review | Implemented | Generated | Core review complete | Not yet module-specific | Partially implemented |
| 11 Workflow/Inspection | Implemented | Generated | Workflow core complete | Not yet module-specific | Partially implemented |
| 12 GIS | Implemented | Generated | GIS core complete | Migration verified | Partially implemented |
| 13 Digitization | Implemented | Generated | Job core complete | Not yet module-specific | Partially implemented |
| 14 OCR/AI | Implemented | Generated | Result core complete | Not yet module-specific | Partially implemented |
| 15 Citizen Portal | Implemented | Complete | Complete | CitizenModelsTest | Completed |
| 16 Public Verification | Implemented | Generated | Placeholder | Pending municipal allowlist | Blocked |
| 17 Reporting | Implemented | Generated | Placeholder | Not yet module-specific | Partially implemented |
| 18 Audit/Notifications | Implemented | Generated | Placeholder | Pending DB protection | Blocked |
| 19 Integration | Implemented | Generated | Placeholder | Not yet module-specific | Partially implemented |
| 20 System Configuration | Implemented | Generated | Numbering core complete | Integrity test | Partially implemented |

## Created Files

Code:

- `app/Models/BaseUuidModel.php`
- `app/Services/ReferenceNumberAllocator.php`
- Modular model directories under `app/Models/Modules/`
- Seven grouped database migrations from Module 04 through Module 20
- `tests/Feature/DatabaseIntegrityTest.php`

Documentation:

- `docs/database/database-implementation-validation-report.md`
- `docs/database/final-database-approval-checklist.md`
- `docs/database/implementation-progress.md`

## Known Risks

- Placeholder model bodies have been removed; remaining work is module-specific API/business behavior and approved municipal policies.
- Official municipal formats must not be inferred.
- PostGIS development CRS fields remain unseeded.
- Audit protections remain application/database design only.
- Redis and object storage runtime readiness are unknown.
- Public verification and audit modules must remain gated on policy approval.

## Next Recommended Phase

### Authentication & RBAC Addendum

Status: **Authentication, lifecycle, RBAC, scope, and test foundations implemented**

- Added `HasApiTokens` to the User model.
- Added bearer-token login, logout, current-user, password-change, forgot-password, and reset-password APIs under `/api/v1/auth`.
- Migrated application API routes to the canonical `/api/v1/*` prefix. No unversioned application API aliases are retained.
- Added named login and password-recovery rate limiters.
- Added suspended status seeding as an additive data migration.
- Added login-activity insertion and bearer-token revocation behavior.
- Added focused authentication and authorization feature tests; authentication and authorization suites pass.
- Added lifecycle administrative APIs, role/permission management, user organization/ward assignments, account-status middleware, and centralized municipality/organization/ward scopes.
- Added property and citizen policies plus scoped property, parcel, citizen, building, and archive list/detail access.
- Added OpenAPI and Next.js integration documentation.
- Remaining work is production migration execution, complete module-by-module policy coverage, PostgreSQL append-only verification, and frontend implementation.

Migration status caveat:

- The new suspended-status migration has not been applied to the shared development PostgreSQL database until the target database and migration plan are explicitly approved.
- Existing permission and foundation migration batches remain pending in the live migration status output.

Complete one model module at a time, starting with Module 04 Citizen and Module 05 Property/Land Parcel. For each module:

1. Replace placeholders with exact documented relationships.
2. Add casts and historical-date handling.
3. Add model and foreign-key tests.
4. Update this progress file.
5. Only then move to the next module.

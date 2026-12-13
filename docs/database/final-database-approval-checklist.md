# Final Database Approval Checklist

This checklist records design status only. It is not formal project approval.

## Confirmed Architecture

- [x] PostgreSQL is the system of record.
- [x] PostGIS is enabled in the configured development database and remains a required target capability.
- [x] Business entities use UUID primary keys.
- [x] Tracked source `users` migration and `User` model use UUID.
- [x] Sanctum package migration and package pivot source have been inspected and aligned to UUID in tracked project code.
- [x] Spatie Permission project migration uses UUID role, permission, and model morph keys.
- [x] Package-managed Sanctum/Spatie tables are not duplicated.
- [x] Municipalities own wards and municipal organizations.
- [x] Departments belong to municipal organizations.
- [x] `organizations` is municipal-only and is not an ownership-party source.
- [x] `legal_entities` is separate from municipal organizations.
- [x] `ownership_parties` uses exactly one citizen or legal entity source.
- [x] Polymorphic document relationships are not used.
- [x] Archive/property/building relationships use explicit effective-dated pivots.
- [x] Archive/document original versions are append-only and protected.
- [x] PostGIS source and target CRS remain separate.
- [x] Modules 01-20 are identified with proposed entities.
- [x] Historical pivots use effective dates or append-only history rules where proposed.

## Technical Decisions Requiring Approval

- [ ] Confirm the live PostgreSQL `users` ID type and live package pivot types.
- [ ] Confirm that UUID migrations have not run against a live populated database.
- [ ] Approve a clean-migration or staged-live-migration execution plan.
- [ ] Approve exact database roles and privileges for application, migration, audit, and backup operations.
- [ ] Approve audit trigger enforcement versus application-only append-only behavior.
- [ ] Approve audit and notification retention periods.
- [ ] Approve Redis readiness and queue/cache infrastructure.
- [ ] Approve S3/MinIO bucket layout and credential storage.
- [ ] Approve API-client/secret reference storage design.
- [ ] Approve JSONB fields that genuinely justify GIN indexes.
- [ ] Approve partition/BRIN strategy at measured audit/history scale.
- [ ] Approve exactly one current primary building relationship enforcement mechanism.
- [ ] Approve overlap rules for current effective-dated pivots.
- [ ] Approve OCR provider/model retention and confidence semantics.
- [ ] Approve public verification token storage and QR privacy policy.

## Municipal Decisions Requiring Confirmation

- [ ] Official property, building, permit, archive, inspection, and verification reference formats.
- [ ] Fiscal/calendar reset and scope rules for reference sequences.
- [ ] Municipal cadastral CRS and authoritative geometry fields.
- [ ] Official permit, status, inspection, finding, and workflow classifications.
- [ ] Whether legal entities may submit permit applications.
- [ ] Legal entity identifier types and uniqueness rules.
- [ ] Ownership-share denominator/total-share rule and recording standard.
- [ ] Whether ownership, property, building, and permit records require transfer/legal event taxonomies.
- [ ] Public verification subject types and exact allowlisted fields.
- [ ] Citizen identity and sensitive data retention/access policy.
- [ ] Archive digitization and processed-version policy.
- [ ] Approval authority, reversal, correction, and signature rules.
- [ ] Ward/organization scope for every public and staff service.
- [ ] Nepali and English official labels for lookups and report fields.

## Pending Assumptions

- `users` live state is unknown despite tracked UUID source; migration status currently reports no migration table.
- Legal entity identifier fields and external ownership scope are pending.
- Permit applicant actor source may be citizen or legal entity; the final municipality policy is pending.
- Technical review actor may use user or employee identity; exactly-one-source enforcement is pending.
- Workflow subject links are allowlisted application relationships, not unrestricted polymorphic targets.
- Multiple property/building/archive links are effective-dated pivots until an approved current-row SQL rule is defined.
- GIS SRID values are not invented.
- Public verification fields are not assumed to include sensitive property or owner data.
- Archive and document original records remain protected; deletion semantics require approval.
- `migrate:status` cannot prove database emptiness or the absence of manually created tables.

## Risks

- A live bigint `users` database will conflict with tracked UUID migrations.
- Running migrations without live schema inspection can fail or alter existing package pivots.
- Municipal ownership and legal identity rules may change share or identifier constraints.
- Public verification or OCR payloads may expose PII if allowlists and retention are inadequate.
- Privileged database roles can bypass application append-only rules without trigger/procedure controls.
- Spatial imports can preserve invalid or wrong-CRS data unless validation/quarantine is implemented.
- Reference sequences can duplicate or reuse numbers if allocation is not transactional.
- Effective-dated pivots can overlap if partial unique constraints are not designed around the approved semantics.
- JSONB and report data can become unbounded without query, retention, and access policies.

## Implementation Blockers

- [ ] Live database schema and migration table must be inspected before migration execution.
- [ ] Live data and package table inventory must be backed up and mapped.
- [ ] Municipal ownership-share and legal entity identifiers must be confirmed if those constraints are required.
- [ ] Municipal reference formats and reset policies must be confirmed before sequence implementation.
- [ ] Cadastral CRS and source geometry authority must be confirmed before spatial import implementation.
- [ ] Public verification allowlist fields and QR lifecycle must be confirmed.
- [ ] Audit role/triggers/retention must be approved before treating audit data as append-only.
- [ ] Phase 3 Models and Migrations remain out of scope until this checklist is resolved.

## Final Consistency Audit

- [x] Module 01-20 inventory coverage exists.
- [x] Entities have purpose and key/relationship descriptions.
- [x] No `organization_id` is proposed as an ownership-party source.
- [x] External legal entities use `legal_entities`.
- [x] Existing package-managed tables are identified.
- [x] UUID source is consistent with tracked source migrations/models.
- [x] Live UUID/bigint state remains explicitly unconfirmed.
- [x] ERD cardinality now uses explicit pivots and optional relationships.
- [x] PostGIS source CRS, target CRS, original geometry, and GiST requirements remain intact.
- [x] Original archive/document versions remain protected and separate from processed versions.
- [ ] Every migration can be executed in a target database only after the blockers are closed.

## Phase 3 Validation Status

- [x] PostgreSQL migrations for Modules 01-20 were executed successfully in the development database.
- [x] All application primary keys use UUID except package-owned Laravel tables and package counters.
- [x] `users`, Sanctum `tokenable_id`, Spatie role/permission IDs, and Spatie morph IDs are UUID-compatible.
- [x] Package-owned jobs, cache, migration, and Sanctum token primary keys remain package-native where documented.
- [x] Foreign keys resolve to existing application or package tables.
- [x] PostGIS geometry/geography GiST indexes exist.
- [x] Ownership parties and permit applicant relationships have exactly-one-source PostgreSQL checks.
- [x] No placeholder model bodies remain across the modular model directories.
- [ ] Module-specific API and relationship behavior tests remain incomplete for Modules 06-20.
- [ ] Exactly-one current primary building relationship is not SQL-enforced because the municipal rule remains unresolved.
- [ ] Audit update/delete protections and retention roles are not implemented.
- [ ] Redis and object-storage runtime readiness is not verified.
- [ ] Municipal numbering, CRS, ownership-share, permit taxonomy, and public allowlist decisions remain pending.
- [x] Configurable reference numbering foundation exists with transaction and row-lock allocation.
- [x] No official numbering format or fiscal reset has been invented.
- [x] Focused database integrity tests execute successfully: 9 tests and 25 assertions.

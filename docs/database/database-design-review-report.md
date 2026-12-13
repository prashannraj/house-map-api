# Database Design Review Report

## 1. Original Design Findings

- The original Phase 2 documents did not fully distinguish package-managed and application-owned entities.
- The initial architecture said existing `users` should be converted to UUID without documenting a populated-data migration and foreign-key impact.
- Municipality, organization, and ward ownership lacked an explicit final relationship rule.
- Property ownership used `property_owners` and `property_owner_relationships` but did not define whether owners were citizens or legal organizations.
- Building-property relationships were not fully consistent.
- Archive relationships used direct and separate relationships inconsistently in the ERD and relationship text.
- `document_relationships` could imply a polymorphic `entity_type/entity_id` design without stating integrity tradeoffs.
- GIS entities lacked clear source CRS, target CRS, validity, and dataset responsibilities.
- Workflow actions/histories and approval decisions were not clearly separated.
- The audit design described append-only behavior without database-level enforcement.
- Several indexes referenced columns not yet established in the proposed entities.
- Soft-delete indexes were proposed without confirming `deleted_at` on all tables.
- Redis was described as unavailable partly by the absence of `redis-cli`, even though runtime availability was not checked.

## 2. Identified Inconsistencies

1. The original design recommended bigint `users`, but actual tracked source migrations/models and package pivots are UUID-based.
2. An organization could appear both municipal and subordinate without a clear ownership rule.
3. `property_owners` plus relationship tables were ambiguous; municipal organizations were not separated from external legal entities.
4. `building_property_relationships` and possible direct building/property ownership were not mutually exclusive.
5. Archive records could be linked through direct foreign keys or relationship tables without a single rule.
6. Polymorphic document relations were named but not assessed for referential integrity.
7. GIS references did not separate original source CRS from target CRS.
8. Audit and history immutability were represented as conventions rather than database controls.
9. The indexing guide included `active` and soft-delete columns that were not present in every proposed table.
10. Redis runtime requirements were inferred from a missing local command rather than infrastructure verification.

## 3. Corrections Made

- Corrected the UUID strategy: actual tracked source uses UUID users and UUID Sanctum/Spatie columns; live deployment state remains unverified.
- Added a final municipality/organization/ward ownership model.
- Added `legal_entities` and replaced the ownership-party organization source with explicit citizen/legal_entity foreign keys and a database-level exactly-one-party rule.
- Standardized building-property relationships through `building_property_relationships`.
- Standardized archive-property and archive-building relationships through explicit pivots.
- Removed the generic polymorphic document relationship and replaced it with explicit document pivot tables.
- Separated source CRS, target CRS, dataset, feature, and reference entities.
- Separated workflow execution, technical review responsibility, approval authority, and correction history.
- Expanded audit integrity controls to include application authorization, database roles, append-only operations, optional triggers, backups, and retention.
- Removed indexes not supported by confirmed proposed columns and added only existing-column or explicitly proposed-column indexes.
- Separated Redis runtime verification from database table design.

## 4. Final Recommended Architecture

- PostgreSQL remains the system of record.
- Business entities use UUID primary keys.
- Tracked source identity remains UUID; live bigint data is a conversion blocker requiring staged migration approval.
- Sanctum and Spatie Permission tables remain package-managed and package-compatible.
- Municipalities own wards and organizations. Organizations own departments and may form historical hierarchies.
- Municipal `organizations` remain administrative; external owners use `legal_entities` through `ownership_parties` and historical `property_owner_relationships`.
- Property-building and archive-property/archive-building relationships are explicit, effective-dated pivots.
- Archive versions and original documents are append-only immutable records.
- Document relationships use explicit foreign-key pivots.
- GIS relationships use explicit entity references and preserve source/target CRS and dataset provenance.
- Workflow/history tables and approval decisions have separate responsibilities.
- Audit records require database-level and operational protections.
- Reference numbering is configurable and transactionally allocated.

## 5. Pending Municipal Decisions

1. Final official prefixes and numbering formats.
2. Fiscal/calendar reset rules.
3. Ward and organization scope for each reference category.
4. Municipal cadastral CRS and authoritative geometry fields.
5. Approved ownership-share rules.
6. Legal entity identifiers and validation rules.
7. Official building/archive classifications.
8. Public verification allowlist fields.

## 6. Pending Technical Decisions

1. Whether the live `users` table is UUID or bigint and whether migration tracking/data exist.
2. Whether existing sessions/Sanctum/Spatie data is UUID-compatible or requires a staged conversion.
3. Redis endpoint, password/TLS, queue, and cache runtime verification.
4. S3/MinIO bucket layout and credentials.
5. Database role definitions for application, migration, audit, and backup operations.
6. Audit trigger implementation, retention period, and protected archive mechanism.
7. JSONB fields that justify GIN indexes.
8. Partitioning or BRIN use for audit/history at measured scale.

## 7. Database Risks

- UUID conversion of `users` can break live package data and foreign keys.
- Live data may exist even if migration tracking is incomplete.
- Ownership and legal identity models require privacy controls.
- Spatial imports can be irreversible if original CRS and geometry are replaced.
- Append-only audit can still be bypassed by a privileged database role.
- Excessive polymorphism or duplicate relationship tables can reduce integrity.
- Unsafe reference numbering or date reset logic can create duplicate or reused numbers.
- Public verification endpoints can leak sensitive data unless the allowlist is enforced.

## 8. Redis Runtime Verification

Redis absence cannot be concluded from missing `redis-cli`.

Verify in the deployed environment with:

1. `php -m` and confirmation that a Redis PHP extension is loaded.
2. `php artisan tinker --execute "dump(config('database.redis.default')); dump(Redis::ping());"` or an application-owned Laravel Redis ping through `Illuminate\Support\Facades\Redis`.
3. Test cache `php artisan tinker --execute "Cache::put('redis-readiness', true, 60); dump(Cache::get('redis-readiness'));"`
4. Confirm queue configuration and dispatch/receive of a disposable test job if queues are operationally tested.
5. Inspect host/port/TLS/password/firewall and confirm the runtime service from the application host.

Redis does not require dedicated database tables.

## 9. Workflow and Approval Integrity

- `workflow_actions` record actor, stage, action, timestamp, and outcome; they do not represent technical correctness.
- `workflow_histories` preserve append-only instance transitions.
- `technical_reviews` record engineering review responsibility, findings, comments, and completed status.
- `review_assignments` assign a technical reviewer and preserve reassignment history.
- `approval_decisions` record the accountable authority, scope, outcome, timestamp, and immutability marker.
- `approval_histories` record initial decision, correction, reversal, or supersession events.
- Corrections create a new correction/reversal record. Completed decisions are not updated silently.
- Decision authority must be enforceable through policies and database role restrictions.

## 10. Audit Integrity

Application append-only conventions alone are insufficient.

Recommended controls:

- Application roles must not receive UPDATE or DELETE privileges on audit tables.
- Migration/admin roles may perform schema changes only through controlled deployments.
- Optional PostgreSQL triggers reject UPDATE/DELETE except for an approved legal-retention role or migration process.
- Audit tables use append-only insert permissions for the application role.
- Audit data is exported to protected backup storage and cross-checked by periodic retention jobs.
- Retention and purge operations require explicit legal/configuration approval and are not ordinary application deletes.
- Audit entries include actor, entity type/ID, event, occurred-at timestamp, organization/ward scope, and safe metadata.
- Secrets and unnecessary citizen identity values are excluded.

## 11. Document Integrity

- Binaries remain outside PostgreSQL.
- `document_versions` is append-only.
- Original versions are protected from replacement/deletion.
- `document_storage_references` store bucket, key, object version, and storage metadata.
- `document_checksums` store algorithm and checksum.
- `document_access_permissions` enforce private access.
- Download activity is append-only.
- Explicit document pivots provide foreign-key constraints instead of polymorphic integrity gaps.

## 12. Consistency Validation

Cross-document checks completed:

- Package-managed RBAC/Sanctum tables are identified and not duplicated.
- Organization and ward relationships are consistent.
- Property ownership uses one explicit party entity.
- Building-property cardinality is explicit and effective-dated.
- Archive relationships use explicit property/building pivots only.
- Document relationships use explicit foreign-key pivots.
- GIS relationships use explicit business entity references.
- Workflow and approval responsibilities are separated.
- History tables have clear purposes.
- Soft-delete indexes refer only to entities with `deleted_at` in the index scope.
- Spatial columns are assigned GiST indexes.
- JSONB GIN indexes are deferred until a query requirement exists.
- Modules 09-20 have detailed proposed table purpose, column, FK, uniqueness, index, history, delete, and authorization entries.
- Municipal `organizations` are excluded from ownership-party sources; external `legal_entities` are explicit.
- `migrate:status` cannot verify live migration state because no migration table was reported.

## 12A. Historical and Ownership Integrity Rules

- Multiple buildings may belong to a property through `building_property_relationships`; historical and current associations are separate by effective dates and flags.
- One current/primary building relationship is a business invariant that is application-controlled unless confirmed SQL semantics support a partial unique constraint.
- Archive-property/archive-building links use pivots with effective dates; a single archive may have neither, one, or multiple documented relationships where approved.
- Archive versions are append-only. Original versions are immutable; processed versions are separate version records and may not replace originals.
- Document versions are append-only and storage references/checksums preserve original integrity.
- Ownership share validation belongs in Laravel and, when a total-is-required rule is legally confirmed, can be supported by SQL constraints or transaction checks; it is not assumed here.
- Property/parcel relationships use effective dates and remain historical/current pivots, not direct duplicate foreign keys.
- Historical pivots require `effective_from`, optional `effective_to`, and no overlapping-current-row condition unless the overlap rule is legally/municipally confirmed.

## 13. Approval Checklist

- [ ] Approve UUID continuation or live bigint conversion strategy after database inspection.
- [ ] Approve municipality/organization/ward ownership rules.
- [ ] Approve ownership party and joint share model.
- [ ] Approve building-property cardinality.
- [ ] Approve archive-property/building cardinality.
- [ ] Approve explicit document pivots.
- [ ] Approve GIS CRS and source-dataset process.
- [ ] Approve workflow and approval reversals.
- [ ] Approve audit database roles/triggers/retention.
- [ ] Approve numbering categories and scope.
- [ ] Approve Redis runtime and infrastructure dependencies.
- [ ] Approve the full reviewed entity inventory before migrations.
- [ ] Complete live UUID/bigint schema verification and data backup.
- [ ] Confirm the municipality/legal-entity ownership rules.

## 14. Changes Made to Each Document

- `database-architecture.md`: corrected repository audit, UUID strategy, risks, and approval gates.
- `entity-inventory.md`: corrected master relationship rules, ownership parties, building/archive/document entities, and package-managed tables.
- `database-erd.md`: replaced ambiguous links with explicit historical pivots and explicit document pivots.
- `migration-dependency-order.md`: added UUID decision gate and corrected phase dependencies.
- `model-relationships.md`: clarified ownership, building, archive, document, workflow, approval, GIS, and audit relationships.
- `database-indexing-strategy.md`: removed nonexistent-column assumptions and corrected composite/spatial/history indexes.
- `postgis-design.md`: clarified source/target CRS, spatial entities, validity, and GiST behavior.
- `reference-numbering-strategy.md`: specified category, scope, reset, atomic allocation, legacy references, rollback/reuse.
- `database-design-review-report.md`: records findings, corrections, risks, pending decisions, and approval checklist.

## Final Status

The revised design is ready for formal technical review. It is not approved for implementation until the pending municipal and technical decisions are resolved.

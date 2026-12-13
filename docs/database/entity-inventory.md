# Entity Inventory

This inventory lists proposed entities without claiming implementation approval. UUID primary keys apply to business entities. The actual tracked source uses UUID `users`; live database type remains to be verified before execution.

## Module 01 - Identity and User Management

Package-managed:

| Table | Purpose | Constraint |
|---|---|---|
| `users` | Authentication subject | Confirmed UUID in tracked source; live database type pending verification |
| `password_reset_tokens` | Laravel password reset state | Package-managed |
| `sessions` | Laravel database session state | Package-managed |
| `personal_access_tokens` | Sanctum API tokens | Package-managed; model foreign key remains polymorphic |
| `roles` | RBAC roles | Spatie-managed |
| `permissions` | RBAC permissions | Spatie-managed |
| `model_has_roles` | User/model role assignment | Spatie-managed pivot |
| `model_has_permissions` | User/model permission assignment | Spatie-managed pivot |
| `role_has_permissions` | Role permission assignment | Spatie-managed pivot |

Application entities:

| Table | Key columns | Relationships |
|---|---|---|
| `user_profiles` | UUID ID, UUID `user_id`, locale, phone, object key | One-to-one `users` |
| `user_statuses` | UUID ID, code, bilingual names | Lookup for `users.status_id` |
| `user_status_histories` | UUID ID, UUID `user_id`, UUID `status_id`, effective timestamp | Historical status record |
| `user_organization_assignments` | UUID ID, UUID `user_id`, UUID organization/ward IDs, effective dates | Historical organization scope |
| `user_ward_assignments` | UUID ID, UUID `user_id`, UUID ward/organization IDs, effective dates | Historical ward scope |
| `login_activity` | UUID ID, nullable UUID `user_id`, outcome, IP, user agent | Append-only authentication event |

## Module 02 - Organization and Municipality

| Table | Purpose |
|---|---|
| `municipalities` | Municipality master record |
| `organization_types` | Organization reference category |
| `organizations` | Municipal departments, offices, or future subordinate organizations |
| `organization_hierarchies` | Historical parent/child organization relationships |
| `wards` | Wards owned by one municipality |
| `organization_addresses` | Organization address records, optionally associated with a ward |
| `organization_contacts` | Organization contact channels |
| `organization_configurations` | Organization-scoped flexible settings |

Relationships:

- A municipality has many wards.
- A municipality has many organizations.
- An organization belongs to one municipality and one organization type.
- Organizations may have many historical parent relationships.
- A ward does not own organizations; organizations belong to a municipality and may have ward scopes through assignments or address relationships.
- Departments belong to one organization.

## Module 03 - Department and Employee

| Table | Purpose |
|---|---|
| `departments` | Department owned by an organization |
| `department_hierarchies` | Historical department reporting relationships |
| `employees` | Employee identity, not a citizen identity |
| `employee_statuses` | Employee lifecycle lookup |
| `employee_designations` | Organization designation lookup |
| `employee_department_assignments` | Historical employee department assignments |
| `employee_organization_assignments` | Historical employee organization assignments |
| `employee_contacts` | Employee contact channels |
| `employee_status_histories` | Historical employee lifecycle |
| `employee_user_account_mappings` | Optional employee/user account mapping |

## Module 04 - Citizen

`citizens`, `citizen_addresses`, `citizen_contacts`, `citizen_identity_references`, `citizen_user_mappings`, `citizen_statuses`, `citizen_documents`.

Citizen records may exist without portal accounts. Sensitive identity values require application and database access restrictions.

## Module 05 - Ownership, Property, and Land Parcel

| Table | Purpose |
|---|---|
| `properties` | Property reference and aggregate archive/permitting record |
| `land_parcels` | Cadastral/administrative land parcel record |
| `property_addresses` | Property address |
| `property_locations` | Non-authoritative property location metadata |
| `property_registration_references` | Legacy and external property references |
| `property_historical_records` | Historical property profile data |
| `legal_entities` | External company or other legal organization that may participate as an owner or applicant |
| `ownership_parties` | Common party record with exactly one citizen or legal entity party source |
| `property_owner_relationships` | Historical property ownership relationships and shares |
| `property_parcel_relationships` | Historical/current association between properties and parcels |

The proposed `properties` table includes UUID `id`, municipality/organization/ward UUID foreign keys, a human-readable reference, status, timestamps, and soft delete. It does not include direct owner or building foreign keys.

`legal_entities` specification: UUID `id`; optional `municipality_id` UUID foreign key (only if external entities are municipally scoped); `name_en` `TEXT NOT NULL`; `name_ne` `TEXT NULL`; `legal_identifier_type` `VARCHAR(50) NULL (pending)`; `legal_identifier_value` `TEXT NULL (pending)`; `status` `VARCHAR(30) NOT NULL DEFAULT 'active'`; timestamps; `deleted_at TIMESTAMPTZ NULL`. Official identifier requirements and uniqueness rules are municipal decisions. The table uses `(municipality_id, status)`, `(status, deleted_at)`, and any identifier index only after the identifier rules are confirmed.

Ownership party design:

- `ownership_parties` has nullable `citizen_id` and nullable `legal_entity_id`; `organization_id` is not a source column.
- PostgreSQL must enforce exactly one non-null party source with a CHECK constraint.
- Partial unique indexes prevent duplicate citizen or legal_entity party records.
- `legal_entities` is separate from `organizations`. `organizations` is municipal-only and is used for departments, offices, hierarchy, and employee administration.
- This common party avoids entity-type polymorphism while supporting individuals and external legal entities.
- Ownership share is stored with an exact decimal or rational numerator/denominator in `property_owner_relationships`.
- Joint and individual owners are represented as multiple relationship rows.
- Effective start/end dates preserve historical ownership; no legal transfer action is implied.

## Module 06 - Building

| Table | Purpose |
|---|---|
| `buildings` | Building identity |
| `building_property_relationships` | Historical/current property-building association |
| `building_structures` | Structural grouping |
| `building_floors` | Floors |
| `building_units` | Units |
| `building_usage_types` | Usage lookup |
| `building_classifications` | Classification lookup |
| `building_construction_information` | Construction information snapshot |
| `building_historical_records` | Historical building changes |
| `building_document_references` | Building document linkage |

Cardinality:

- A property may contain many buildings.
- A building may be linked to multiple properties only for a documented historical/ambiguous relationship; a normal current model should have at most one primary property relationship.
- `building_property_relationships` carries `effective_from`, `effective_to`, `is_primary`, and `is_current`.
- No duplicate direct `property_id` is stored on `buildings`.

## Module 07 - Digital House Map Archive

| Table | Purpose |
|---|---|
| `house_map_archives` | Archive root record |
| `archive_registrations` | Registration event metadata |
| `archive_references` | Legacy/external archive references |
| `archive_categories` | Category lookup |
| `archive_statuses` | Archive workflow/status lookup |
| `archive_classifications` | Classification lookup |
| `archive_metadata` | Controlled searchable metadata |
| `archive_versions` | Immutable/versioned archive documents |
| `archive_property_relationships` | Historical/current archive-property links |
| `archive_building_relationships` | Historical/current archive-building links |

Relationship rules:

- An archive may relate to zero or more properties and zero or more buildings depending on the digitized record.
- An archive should not be assigned to both a property and building if the property relationship is not meaningful; this is a validation/policy rule, not a database-only inference.
- A building may have many archive records.
- Legacy references are stored in `archive_references`, not by modifying the archive number.
- Original archive versions are append-only and protected from replacement/deletion.
- No direct `property_id` or `building_id` belongs on `house_map_archives`.

## Module 08 - Document

| Table | Purpose |
|---|---|
| `document_types` | Approved document categories |
| `document_categories` | Search/filter categories |
| `documents` | Document identity and current integrity state |
| `document_versions` | Original and subsequent immutable versions |
| `document_metadata` | Controlled metadata |
| `document_storage_references` | Object storage bucket/key/version |
| `document_checksums` | SHA-256 or approved algorithm checksum |
| `document_access_permissions` | Explicit actor/role/scoped authorization |
| `document_download_activity` | Append-only download audit |
| `archive_document_references` | Archive/document explicit pivot |
| `property_document_references` | Property/document explicit pivot |
| `building_document_references` | Building/document explicit pivot |
| `citizen_document_references` | Citizen/document explicit pivot |
| `permit_document_references` | Permit/document explicit pivot |
| `review_attachment_references` | Technical review/document explicit pivot |

Polymorphic `entity_type/entity_id` document relationships are excluded. Explicit pivot tables provide foreign keys and prevent orphan relationships.

## Modules 09-20 - Detailed Entity Specifications

Common conventions:

- UUID means `UUID` primary key, generated with UUIDv7 by the application/database strategy where practical.
- `created_at` and `updated_at` use `TIMESTAMPTZ NOT NULL` unless otherwise stated.
- A `*` in the soft-delete column means the table is mutable but soft deletion is not implemented unless explicitly approved.
- Organization/Ward authorization means the table or one of its business roots must carry or inherit an organization/ward scope; it does not mean every row copies every scope.
- “Pending” marks a municipal or operational field, format, or rule that must not be invented.

### Module 09 - Building Permit Management

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `permit_types` | Controlled permit category lookup | `id UUID PK`; `code VARCHAR(50) NOT NULL`; bilingual names; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | No legal permit category is invented | None | `code` | `(is_active, code)` | No soft delete unless municipal workflow requires retire-in-place |
| `permit_statuses` | Controlled permit lifecycle status lookup | `id UUID PK`; `code VARCHAR(50) NOT NULL`; bilingual names; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | Municipal status names require confirmation | None | `code` | `(is_active, code)` | Lookup-only; no soft delete |
| `building_permit_applications` | Permit application root and current summary | `id UUID PK`; `permit_number VARCHAR(100) NULL (pending format)`; `permit_type_id UUID NOT NULL`; `status_id UUID NOT NULL`; `citizen_id UUID NULL`; `legal_entity_id UUID NULL`; `property_id UUID NOT NULL`; `building_id UUID NULL`; `municipality_id UUID NOT NULL`; `organization_id UUID NOT NULL`; `ward_id UUID NULL`; submitted-at and timestamps; `deleted_at` | Exactly one of `citizen_id` or `legal_entity_id` is approved by application policy; business confirmation pending for legal applicants | Permit type/status/property/building/citizen/legal entity/municipality/org/ward FKs | Partial unique permit number only when municipality scope/format is confirmed | `(organization_id, ward_id, status_id, submitted_at)`, `(property_id, submitted_at)`, `(citizen_id, submitted_at)`, `(legal_entity_id, submitted_at)`, `(municipality_id, permit_number)` partial | History in submission/decision tables; soft delete for drafts only; restricted applicant, property, permit, and ward scopes |
| `permit_applicant_relationships` | Explicit applicant-to-permit relationship with source | `id UUID PK`; `permit_application_id UUID NOT NULL`; `citizen_id UUID NULL`; `legal_entity_id UUID NULL`; `relationship_type TEXT NOT NULL`; `effective_from TIMESTAMPTZ NOT NULL`; `effective_to TIMESTAMPTZ NULL`; timestamps | CHECK exactly one citizen/legal entity source; relationship_type values pending | Permit, citizen/legal entity FKs | `(permit_application_id, citizen_id, relationship_type, effective_from)` partial unique and equivalent legal entity key | `(permit_application_id, effective_to)`, `(citizen_id, effective_to)`, `(legal_entity_id, effective_to)` | Effective-dated; no soft delete |
| `permit_submission_histories` | Append-only permit submission/received state | `id UUID PK`; `permit_application_id UUID NOT NULL`; `submitted_by_user_id UUID NOT NULL if verified source exists`; `submission_type TEXT NOT NULL`; `submitted_at TIMESTAMPTZ NOT NULL`; `source_metadata JSONB NULL`; timestamps | JSONB only for source-specific metadata; no submitted document binary | Permit/application, user FKs | No overwrite; unique event ID not required | `(permit_application_id, submitted_at)`, `(submitted_by_user_id, submitted_at)` | Append-only; no soft delete |
| `permit_decisions` | Current or superseding permit decision summary | `id UUID PK`; `permit_application_id UUID NOT NULL`; `decision_status_id UUID NOT NULL`; `decided_by_user_id UUID NULL`; `decided_at TIMESTAMPTZ NOT NULL`; `reason TEXT NULL`; timestamps | Summary; detailed event in approval history | Permit, status, user FKs | Usually one current decision per status event, uniqueness not assumed | `(permit_application_id, decided_at)`, `(decided_by_user_id, decided_at)` | Corrections append approval history; no normal overwrite |
| `permit_application_references` | Legacy/external permit references | `id UUID PK`; `permit_application_id UUID NOT NULL`; `source_system TEXT NOT NULL`; `source_reference TEXT NOT NULL`; `observed_at TIMESTAMPTZ NULL`; `metadata JSONB NULL`; timestamps | Source values retained; no canonical format assumptions | Permit FK | `(source_system, source_reference)` | `(permit_application_id, source_system)`, `(source_system, source_reference)` | Append-only mapping; no soft delete |

### Module 10 - Technical Review and Approval

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `technical_reviews` | Technical review case for a permit/application | `id UUID PK`; `permit_application_id UUID NOT NULL`; `workflow_stage_id UUID NULL`; `status_id UUID NOT NULL pending lookup`; `started_at TIMESTAMPTZ NULL`; `completed_at TIMESTAMPTZ NULL`; timestamps; `deleted_at` | Status lookup name pending; not a permit decision | Permit/application, workflow stage FKs | Partial unique active review if municipal rule confirms | `(permit_application_id, status_id, created_at)`, `(workflow_stage_id, status_id)` | Soft delete not normally used; assigned scope by organization/ward |
| `review_assignments` | Responsible technical reviewer assignment | `id UUID PK`; `review_id UUID NOT NULL`; `reviewer_user_id UUID NULL`; `reviewer_employee_id UUID NULL`; `assigned_by UUID NULL`; `assigned_at TIMESTAMPTZ NOT NULL`; `unassigned_at TIMESTAMPTZ NULL`; timestamps | Exactly one responsible actor source (user or employee) requires municipality confirmation; CHECK pending until actor model approved | Review, users, employees, assigner FKs | Partial unique current assignment only if one-reviewer rule is confirmed | `(review_id, assigned_at)`, `(reviewer_user_id, assigned_at)`, `(reviewer_employee_id, assigned_at)` | Historical effective assignment; no soft delete |
| `review_findings` | Technical finding or comment entered by assigned reviewer | `id UUID PK`; `review_id UUID NOT NULL`; `finding_type_id UUID pending`; `severity TEXT NULL pending`; `finding_text TEXT NOT NULL`; `recorded_by UUID NOT NULL`; `recorded_at TIMESTAMPTZ NOT NULL`; timestamps | Finding taxonomy pending municipal standards | Review, actor FKs | None | `(review_id, recorded_at)`, `(recorded_by, recorded_at)` | Append-only correction policy; restricted review scope |
| `review_comments` | Reviewer review discussion event | `id UUID PK`; `review_id UUID NOT NULL`; `author_user_id UUID NOT NULL`; `comment TEXT NOT NULL`; `created_at TIMESTAMPTZ NOT NULL`; `updated_at` | No citizen-visible content assumption | Review, user FKs | None | `(review_id, created_at)`, `(author_user_id, created_at)` | Mutable comment or append-only pending approval; no soft delete unless approved |
| `approval_decisions` | Accountable permit/workflow decision | `id UUID PK`; `workflow_instance_id UUID NOT NULL`; `subject_type TEXT NOT NULL`; `subject_id UUID NOT NULL`; `actor_user_id UUID NOT NULL`; `outcome TEXT NOT NULL`; `decided_at TIMESTAMPTZ NOT NULL`; `reason TEXT NULL`; timestamps | Subject polymorphism is restricted to explicit subject type allowlist; polymorphic document relationships remain prohibited | Workflow instance, actor user FKs | No uniqueness; one append-only decision record per event | `(workflow_instance_id, decided_at)`, `(actor_user_id, decided_at)`, `(subject_type, subject_id, decided_at)` | Append-only; no silent overwrite |
| `approval_histories` | Initial, correction, reversal, or supersession event | `id UUID PK`; `approval_decision_id UUID NOT NULL`; `event_type TEXT NOT NULL`; `workflow_instance_id UUID NOT NULL`; `actor_user_id UUID NOT NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; `reason TEXT NULL`; `metadata JSONB NULL`; timestamps | Event types approved municipality; no raw signatures assumed | Decision/workflow/user FKs | None | `(approval_decision_id, occurred_at)`, `(workflow_instance_id, occurred_at)` | Append-only; no soft delete |

### Module 11 - Workflow and Inspection

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `workflow_definitions` | Named reusable workflow template | `id UUID PK`; `code VARCHAR(50) NOT NULL`; bilingual names; `version INTEGER NOT NULL`; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | Version immutable as a published definition | None | `(code, version)` | `(code, is_active)`, `(is_active, version)` | Soft delete no; organization scope can apply |
| `workflow_stages` | Ordered stage in a workflow definition | `id UUID PK`; `workflow_definition_id UUID NOT NULL`; `code VARCHAR(50) NOT NULL`; bilingual names; `sort_order SMALLINT NOT NULL`; timestamps | Stage is not a reusable municipal status | Workflow definition FK | `(workflow_definition_id, code)`, `(workflow_definition_id, sort_order)` | `(workflow_definition_id, sort_order)` | Mutable only while unpublished; no soft delete |
| `workflow_transitions` | Allowed directed stage transition | `id UUID PK`; `workflow_definition_id UUID NOT NULL`; `from_stage_id UUID NOT NULL`; `to_stage_id UUID NOT NULL`; `action_code VARCHAR(50) NOT NULL`; timestamps | Self-transition prohibited only if policy is approved | Definition/from/to stage FKs | `(workflow_definition_id, from_stage_id, to_stage_id, action_code)` | `(workflow_definition_id, from_stage_id)`, `(workflow_definition_id, to_stage_id)` | No soft delete |
| `workflow_instances` | Executable workflow attached to one process subject | `id UUID PK`; `workflow_definition_id UUID NOT NULL`; `current_stage_id UUID NOT NULL`; `subject_type TEXT NOT NULL`; `subject_id UUID NOT NULL`; `organization_id UUID NULL`; `ward_id UUID NULL`; `started_at TIMESTAMPTZ NOT NULL`; `completed_at TIMESTAMPTZ NULL`; timestamps | Subject is allowlisted in application; no generic link without target validation | Workflow definition/stage/org/ward FKs | Partial unique active instance for subject only when single-current-workflow rule is confirmed | `(workflow_definition_id, current_stage_id)`, `(subject_type, subject_id)`, `(organization_id, ward_id, completed_at)` | Append transition history; current stage summary is mutable |
| `workflow_actions` | Actor and action applied to an instance | `id UUID PK`; `workflow_instance_id UUID NOT NULL`; `stage_id UUID NOT NULL`; `actor_user_id UUID NULL`; `actor_employee_id UUID NULL`; `action_code VARCHAR(50) NOT NULL`; `outcome TEXT NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; timestamps | Exactly one actor source pending | Instance/stage/user/employee FKs | None | `(workflow_instance_id, occurred_at)`, `(stage_id, occurred_at)`, `(actor_user_id, occurred_at)` | Append-only; no soft delete |
| `workflow_histories` | Append-only workflow state transition record | `id UUID PK`; `workflow_instance_id UUID NOT NULL`; `from_stage_id UUID NULL`; `to_stage_id UUID NOT NULL`; `workflow_action_id UUID NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; `reason TEXT NULL`; timestamps | Never updates the prior row | Instance/stage/action FKs | None | `(workflow_instance_id, occurred_at)`, `(from_stage_id, occurred_at)`, `(to_stage_id, occurred_at)` | Append-only; no soft delete |
| `inspection_types` | Controlled inspection category lookup | `id UUID PK`; `code VARCHAR(50) UNIQUE`; bilingual names; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | Categories require municipal confirmation | None | `code` | `(is_active, code)` | No soft delete |
| `inspections` | Inspection assignment/event | `id UUID PK`; `permit_application_id UUID NOT NULL`; `workflow_instance_id UUID NULL`; `inspection_type_id UUID NOT NULL`; `status_id UUID NOT NULL pending`; `scheduled_at TIMESTAMPTZ NULL`; `started_at TIMESTAMPTZ NULL`; `completed_at TIMESTAMPTZ NULL`; `assigned_to_user_id UUID NULL`; `assigned_to_employee_id UUID NULL`; timestamps | Status/actor rules pending | Permit/workflow/type/status/user/employee FKs | None | `(permit_application_id, scheduled_at)`, `(assigned_to_user_id, scheduled_at)`, `(assigned_to_employee_id, scheduled_at)`, `(status_id, scheduled_at)` | Historical status separate; no soft delete for completed inspections |
| `inspection_reports` | Completed inspection report record | `id UUID PK`; `inspection_id UUID NOT NULL`; `reported_by_user_id UUID NULL`; `reported_by_employee_id UUID NULL`; `report_text TEXT NULL`; `result TEXT NULL pending`; `reported_at TIMESTAMPTZ NOT NULL`; timestamps | PDF remains in document storage; exactly one reporter pending | Inspection/user/employee FKs | Unique one submitted report per inspection only if confirmed | `(inspection_id, reported_at)`, `(reported_by_user_id, reported_at)` | Append-only correction policy; no soft delete |

### Module 12 - GIS and Spatial Management

Existing PostGIS design is authoritative for CRS behavior.

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `spatial_reference_system_metadata` | CRS and authority metadata | `id UUID PK`; `authority TEXT NOT NULL`; `srid INTEGER NOT NULL`; `name TEXT NOT NULL`; `source_version TEXT NULL`; timestamps | Municipality cadastral SRID pending; values only from confirmed metadata | None | `(authority, srid)` | `(srid)`, `(authority, srid)` | Reference lookup; no soft delete |
| `gis_datasets` | Source dataset/import record | `id UUID PK`; `name TEXT NOT NULL`; `source_uri TEXT NOT NULL`; `source_crs_id UUID NOT NULL`; `target_crs_id UUID NULL`; `municipality_id UUID NULL`; `status TEXT NOT NULL`; timestamps | Source URI is not public; original source retained | CRS, municipality FKs | Dataset identity uniqueness pending source URI provenance | `(municipality_id, status)`, `(source_crs_id)`, `(target_crs_id)` | Mutable status with import history; no soft delete |
| `gis_import_histories` | Dataset import validation and counts | `id UUID PK`; `dataset_id UUID NOT NULL`; `source_crs_id UUID NOT NULL`; `target_crs_id UUID NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NOT NULL`; `completed_at TIMESTAMPTZ NULL`; `imported_count BIGINT NOT NULL DEFAULT 0`; `rejected_count BIGINT NOT NULL DEFAULT 0`; `errors JSONB NULL`; timestamps | Counts exact at batch status | Dataset/CRS FKs | None | `(dataset_id, started_at)`, `(status, started_at)` | Append-only; no soft delete |
| `spatial_features` | PostGIS geometry/geography and provenance | `id UUID PK`; `dataset_id UUID NULL`; `import_history_id UUID NULL`; `source_crs_id UUID NOT NULL`; `target_crs_id UUID NULL`; `geometry GEOMETRY NULL`; `geography GEOGRAPHY NULL`; `validity_status TEXT NOT NULL`; `validation_result JSONB NULL`; `validated_at TIMESTAMPTZ NULL`; timestamps | One of geometry/geography should be populated per policy; source CRS/geometry retained | Dataset/import/CRS FKs | None; geometry exact uniqueness is not assumed | GiST `(geometry)`, GiST `(geography)`, `(dataset_id)`, `(source_crs_id)`, `(validity_status)` | Original remains protected; no soft delete |
| `property_spatial_references` | Property-to-feature/dataset relationship | `id UUID PK`; `property_id UUID NOT NULL`; `spatial_feature_id UUID NOT NULL`; `dataset_id UUID NULL`; `is_current BOOLEAN NOT NULL DEFAULT true`; `effective_from DATE NOT NULL`; `effective_to DATE NULL`; timestamps | No direct geometry on property unless measured need; one current relationship policy | Property/feature/dataset FKs | `(property_id, spatial_feature_id, effective_from)` | `(property_id, is_current)`, `(spatial_feature_id)`, `(property_id, effective_to)` | Effective-dated |
| `building_spatial_references` | Building-to-feature/dataset relationship | `id UUID PK`; `building_id UUID NOT NULL`; `spatial_feature_id UUID NOT NULL`; `dataset_id UUID NULL`; `is_current BOOLEAN NOT NULL DEFAULT true`; `effective_from DATE NOT NULL`; `effective_to DATE NULL`; timestamps | Effective-dated relationship | Building/feature/dataset FKs | `(building_id, spatial_feature_id, effective_from)` | `(building_id, is_current)`, `(spatial_feature_id)`, `(building_id, effective_to)` | Effective-dated |
| `land_parcel_spatial_references` | Parcel-to-feature/dataset relationship | `id UUID PK`; `land_parcel_id UUID NOT NULL`; `spatial_feature_id UUID NOT NULL`; `dataset_id UUID NULL`; `is_current BOOLEAN NOT NULL DEFAULT true`; `effective_from DATE NOT NULL`; `effective_to DATE NULL`; timestamps | No cadastral geometry assumptions | Parcel/feature/dataset FKs | `(land_parcel_id, spatial_feature_id, effective_from)` | `(land_parcel_id, is_current)`, `(spatial_feature_id)`, `(land_parcel_id, effective_to)` | Effective-dated |

### Module 13 - Digitization and Data Migration

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `digitization_batches` | Batch of physical/digital archive ingestion | `id UUID PK`; `batch_number VARCHAR(100) NULL pending`; `organization_id UUID NOT NULL`; `ward_id UUID NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NOT NULL`; `completed_at TIMESTAMPTZ NULL`; timestamps | Batch number format pending; no image bytes in DB | Organization/ward FKs | Partial unique batch number after format/scope approval | `(organization_id, ward_id, status)`, `(status, started_at)` | Historical counts in jobs/errors; no soft delete |
| `digitization_jobs` | Processing item within batch | `id UUID PK`; `batch_id UUID NOT NULL`; `source_object_key TEXT NULL`; `source_checksum TEXT NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NULL`; `completed_at TIMESTAMPTZ NULL`; `archive_id UUID NULL`; `archive_version_id UUID NULL`; timestamps | Source object is immutable/original; keys are storage identifiers | Batch/archive/archive version FKs | `(batch_id, source_object_key)` only if source key is scoped and non-null | `(batch_id, status)`, `(archive_id)`, `(archive_version_id)`, `(status, started_at)` | Append status history or immutable job lifecycle; no soft delete |
| `digitization_source_mappings` | Source-to-target record mapping | `id UUID PK`; `job_id UUID NOT NULL`; `source_system TEXT NOT NULL`; `source_reference TEXT NOT NULL`; `target_entity_type TEXT NOT NULL`; `target_entity_id UUID NOT NULL`; `mapped_at TIMESTAMPTZ NOT NULL`; `confidence NUMERIC(5,4) NULL pending`; timestamps | Target entity type allowlist; confidence rule pending | Job FK; target is validated explicitly in application | `(job_id, source_system, source_reference, target_entity_type, target_entity_id)` | `(source_system, source_reference)`, `(target_entity_type, target_entity_id)`, `(job_id, mapped_at)` | Historical mapping, no soft delete |
| `digitization_errors` | Quarantined or failed ingestion detail | `id UUID PK`; `job_id UUID NOT NULL`; `error_code VARCHAR(100) NOT NULL`; `error_message TEXT NOT NULL`; `payload JSONB NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; timestamps | Payload must not include secrets | Job FK | None | `(job_id, occurred_at)`, `(error_code, occurred_at)` | Append-only; no soft delete |

### Module 14 - OCR and AI Metadata Extraction

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `ocr_jobs` | OCR/AI processing run | `id UUID PK`; `document_version_id UUID NOT NULL`; `provider TEXT NOT NULL`; `model_identifier TEXT NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NULL`; `completed_at TIMESTAMPTZ NULL`; `input_checksum TEXT NULL`; timestamps | Provider/model values are system metadata, not legal determinations | Document version FK | `(document_version_id, provider, model_identifier, started_at)` if provider/model values are present | `(document_version_id, status)`, `(status, started_at)` | Append-only run; no soft delete |
| `ocr_results` | Raw model result for one job | `id UUID PK`; `ocr_job_id UUID NOT NULL`; `raw_payload JSONB NULL`; `normalized_payload JSONB NULL`; `result_checksum TEXT NULL`; `created_at TIMESTAMPTZ NOT NULL`; `updated_at` | Raw/normalized payload retention policy pending; no trust as canonical metadata | OCR job FK | None | `(ocr_job_id)`, GIN only when a real JSON query is approved | Mutable pre-review or append-only depending on provider; no soft delete |
| `ocr_extracted_fields` | Individual extracted candidate value | `id UUID PK`; `ocr_result_id UUID NOT NULL`; `field_name VARCHAR(100) NOT NULL`; `field_value TEXT NULL`; `confidence NUMERIC(5,4) NULL`; `bbox JSONB NULL`; `is_canonical BOOLEAN NOT NULL DEFAULT false`; timestamps | Confidence semantics and bbox format pending provider | OCR result FK | None | `(ocr_result_id, field_name)`, `(ocr_result_id, is_canonical)`, GIN on bbox deferred | Review creates explicit approval row; no soft delete |
| `ocr_human_reviews` | Human verification of extracted metadata | `id UUID PK`; `ocr_result_id UUID NOT NULL`; `reviewer_user_id UUID NOT NULL`; `review_status TEXT NOT NULL`; `corrections JSONB NULL`; `reviewed_at TIMESTAMPTZ NOT NULL`; timestamps | Corrections are review facts, not authoritative identity until approved | OCR result/user FKs | `(ocr_result_id, reviewer_user_id, reviewed_at)` not unique unless one reviewer rule | `(ocr_result_id, review_status)`, `(reviewer_user_id, reviewed_at)` | Append-only human review; no soft delete |

### Module 15 - Citizen Portal

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `citizen_portal_preferences` | Citizen-specific presentation settings | `id UUID PK`; `citizen_id UUID NOT NULL`; `preferred_locale VARCHAR(5) NOT NULL`; `notification_preferences JSONB NULL`; timestamps | Duplicate of user profile is prohibited; only citizen-specific portal data belongs here | Citizen FK | `citizen_id` | `(citizen_id)` | Mutable; no soft delete |
| `citizen_portal_drafts` | Saved applicant form draft | `id UUID PK`; `citizen_id UUID NOT NULL`; `draft_type TEXT NOT NULL`; `payload JSONB NOT NULL`; `expires_at TIMESTAMPTZ NULL`; timestamps | Payload can contain PII and must be encrypted/protected according to policy | Citizen FK | None | `(citizen_id, draft_type)`, `(expires_at)` | Soft delete only if draft policy confirms; otherwise delete by approved retention |
| `citizen_portal_access_logs` | Citizen portal action audit | `id UUID PK`; `citizen_id UUID NULL`; `user_id UUID NULL`; `action VARCHAR(100) NOT NULL`; `resource_type VARCHAR(100) NULL`; `resource_id UUID NULL`; `ip_address INET NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; timestamps | Do not store secrets or unnecessary identity fields | Citizen/user FKs | None | `(citizen_id, occurred_at)`, `(user_id, occurred_at)`, `(resource_type, resource_id, occurred_at)` | Append-only protected audit record |

### Module 16 - QR-Based Public Verification

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `public_verification_allowlists` | Explicitly approved public fields/records | `id UUID PK`; `subject_type TEXT NOT NULL`; `subject_id UUID NOT NULL`; `allowed_fields JSONB NOT NULL`; `municipality_id UUID NOT NULL`; `organization_id UUID NULL`; `effective_from TIMESTAMPTZ NOT NULL`; `effective_to TIMESTAMPTZ NULL`; timestamps | Subject allowlist is municipal approval; no broad document/property data | Municipality/org FKs | `(subject_type, subject_id, effective_from)` | `(subject_type, subject_id, effective_to)`, `(municipality_id, effective_to)` | Effective-dated; no soft delete |
| `public_verification_tokens` | Time-limited public verification token | `id UUID PK`; `token_hash CHAR(64) NOT NULL`; `subject_type TEXT NOT NULL`; `subject_id UUID NOT NULL`; `allowlist_id UUID NOT NULL`; `expires_at TIMESTAMPTZ NULL`; `revoked_at TIMESTAMPTZ NULL`; `created_at TIMESTAMPTZ NOT NULL`; `updated_at` | Store hash only, never raw QR token | Allowlist FK | `token_hash` | `(subject_type, subject_id)`, `(allowlist_id)`, `(expires_at)`, `(revoked_at)` | Append/revoke; no soft delete |
| `public_verification_access_logs` | Public verification lookup event | `id UUID PK`; `token_id UUID NULL`; `subject_type TEXT NOT NULL`; `subject_id UUID NOT NULL`; `outcome TEXT NOT NULL`; `ip_address INET NULL`; `accessed_at TIMESTAMPTZ NOT NULL`; timestamps | IP retention and privacy policy pending | Token FK | None | `(token_id, accessed_at)`, `(subject_type, subject_id, accessed_at)`, `(accessed_at)` | Append-only and retention-controlled |

### Module 17 - Reports and Analytics

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `report_definitions` | Named approved report specification | `id UUID PK`; `code VARCHAR(100) NOT NULL`; `name_en TEXT NOT NULL`; `name_ne TEXT NULL`; `parameter_schema JSONB NULL`; `query_version TEXT NOT NULL`; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | Parameters must be allowlisted; no raw SQL stored | None | `code` | `(is_active, code)` | Soft delete optional; municipal report scope |
| `report_runs` | Report execution audit | `id UUID PK`; `report_definition_id UUID NOT NULL`; `requested_by_user_id UUID NOT NULL`; `municipality_id UUID NULL`; `organization_id UUID NULL`; `ward_id UUID NULL`; `parameters JSONB NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NOT NULL`; `completed_at TIMESTAMPTZ NULL`; timestamps | Parameters must exclude secrets | Report, user, municipality/org/ward FKs | None | `(report_definition_id, started_at)`, `(requested_by_user_id, started_at)`, `(municipality_id, organization_id, ward_id)`, `(status, started_at)` | Append-only execution record; no soft delete |
| `report_artifacts` | Stored report export metadata | `id UUID PK`; `report_run_id UUID NOT NULL`; `format TEXT NOT NULL`; `object_bucket TEXT NOT NULL`; `object_key TEXT NOT NULL`; `object_version_id TEXT NULL`; `row_count BIGINT NULL`; `created_at TIMESTAMPTZ NOT NULL`; `expires_at TIMESTAMPTZ NULL`; `updated_at` | Binary outside PostgreSQL; format allowlist pending | Report run FK | `(object_bucket, object_key, object_version_id)` | `(report_run_id)`, `(expires_at)`, `(object_bucket, object_key)` | Retention policy; no soft delete |

### Module 18 - Audit Trail and Notifications

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `audit_events` | Controlled audit event/category lookup | `id UUID PK`; `code VARCHAR(100) NOT NULL`; `description TEXT NULL`; timestamps | Event codes are application-managed | None | `code` | `(code)` | Lookup, no soft delete |
| `audit_logs` | Append-only event audit | `id UUID PK`; `audit_event_id UUID NULL`; `actor_user_id UUID NULL`; `entity_type TEXT NOT NULL`; `entity_id UUID NULL`; `action VARCHAR(100) NOT NULL`; `municipality_id UUID NULL`; `organization_id UUID NULL`; `ward_id UUID NULL`; `metadata JSONB NULL`; `ip_address INET NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; `created_at TIMESTAMPTZ NOT NULL`; | Metadata must exclude secrets and unnecessary PII | Event/user/municipality/org/ward FKs | None | `(entity_type, entity_id, occurred_at)`, `(actor_user_id, occurred_at)`, `(organization_id, occurred_at)`, `(ward_id, occurred_at)`, `(occurred_at)` | Insert-only application role; optional trigger/DB privilege enforcement; retention purge separately approved |
| `notification_templates` | Reusable notification content | `id UUID PK`; `code VARCHAR(100) NOT NULL`; `channel TEXT NOT NULL`; `name_en TEXT NOT NULL`; `name_ne TEXT NULL`; `subject_template TEXT NULL`; `body_template TEXT NOT NULL`; `is_active BOOLEAN NOT NULL DEFAULT true`; timestamps | Language variables must be documented | None | `(code, channel)` | `(channel, is_active)`, `(code, is_active)` | Versioning policy pending; no soft delete |
| `notification_recipients` | Notification target render record | `id UUID PK`; `template_id UUID NOT NULL`; `recipient_type TEXT NOT NULL`; `recipient_citizen_id UUID NULL`; `recipient_user_id UUID NULL`; `recipient_address TEXT NULL`; `rendered_subject TEXT NULL`; `rendered_body TEXT NOT NULL`; `scheduled_at TIMESTAMPTZ NOT NULL`; `municipality_id UUID NULL`; timestamps | Recipient source exactly one is policy; direct address is sensitive | Template/citizen/user/municipality FKs | None | `(template_id, scheduled_at)`, `(recipient_citizen_id, scheduled_at)`, `(recipient_user_id, scheduled_at)`, `(municipality_id, scheduled_at)` | Retention/delete policy pending |
| `notification_deliveries` | Delivery attempt outcome | `id UUID PK`; `recipient_id UUID NOT NULL`; `provider TEXT NOT NULL`; `status TEXT NOT NULL`; `attempt_count SMALLINT NOT NULL DEFAULT 1`; `provider_message_id TEXT NULL`; `attempted_at TIMESTAMPTZ NOT NULL`; `delivered_at TIMESTAMPTZ NULL`; `error_code TEXT NULL`; timestamps | Provider credentials never stored here | Recipient FK | None | `(recipient_id, attempted_at)`, `(status, attempted_at)`, `(provider, status)` | Append attempts; no soft delete |

### Module 19 - Integration and API Management

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `external_systems` | Registered external system | `id UUID PK`; `code VARCHAR(100) NOT NULL`; `name TEXT NOT NULL`; `base_uri TEXT NULL`; `status TEXT NOT NULL DEFAULT active`; timestamps; `deleted_at` | No credentials or secrets | None | `code` | `(status, deleted_at)` | Soft delete allowed |
| `api_clients` | API client identity/reference | `id UUID PK`; `external_system_id UUID NOT NULL`; `name TEXT NOT NULL`; `public_identifier TEXT NOT NULL`; `credential_reference TEXT NULL`; `status TEXT NOT NULL DEFAULT active`; timestamps | Credential secret is in secret manager, not DB | External system FK | `(external_system_id, public_identifier)` | `(external_system_id, status)`, `(public_identifier)` | Soft delete optional; full audit |
| `api_access_logs` | API request outcome | `id UUID PK`; `api_client_id UUID NULL`; `route VARCHAR(255) NOT NULL`; `method VARCHAR(10) NOT NULL`; `status_code SMALLINT NOT NULL`; `request_id VARCHAR(100) NULL`; `ip_address INET NULL`; `occurred_at TIMESTAMPTZ NOT NULL`; timestamps | Request/response bodies are not stored unless approved | API client FK | None | `(api_client_id, occurred_at)`, `(request_id)`, `(occurred_at)`, `(status_code, occurred_at)` | Append-only protected record |
| `webhook_endpoints` | External webhook destination | `id UUID PK`; `external_system_id UUID NOT NULL`; `url TEXT NOT NULL`; `event_codes JSONB NOT NULL`; `secret_reference TEXT NOT NULL`; `status TEXT NOT NULL DEFAULT active`; timestamps | Secret itself in secret manager | External system FK | `(external_system_id, url)` | `(external_system_id, status)`, `(status)` | Soft delete optional |
| `webhook_deliveries` | Webhook delivery attempts | `id UUID PK`; `endpoint_id UUID NOT NULL`; `event_code VARCHAR(100) NOT NULL`; `payload_checksum TEXT NULL`; `status TEXT NOT NULL`; `attempt_count SMALLINT NOT NULL DEFAULT 1`; `attempted_at TIMESTAMPTZ NOT NULL`; `delivered_at TIMESTAMPTZ NULL`; `response_status SMALLINT NULL`; timestamps | Payload in external queue/object store only if approved | Endpoint FK | None | `(endpoint_id, attempted_at)`, `(event_code, attempted_at)`, `(status, attempted_at)` | Append-only attempts |
| `integration_sync_runs` | External data synchronization batch | `id UUID PK`; `external_system_id UUID NOT NULL`; `sync_type TEXT NOT NULL`; `status TEXT NOT NULL`; `started_at TIMESTAMPTZ NOT NULL`; `completed_at TIMESTAMPTZ NULL`; `imported_count BIGINT NOT NULL DEFAULT 0`; `rejected_count BIGINT NOT NULL DEFAULT 0`; `error_summary JSONB NULL`; timestamps | Source/target mapping remains in source-specific mapping table | External system FK | None | `(external_system_id, sync_type, started_at)`, `(status, started_at)` | Append-only run |

### Module 20 - System Configuration

| Table | Business purpose | Key/columns | PostgreSQL types and rules | Foreign keys | Unique constraints | Indexes | History/delete/auth |
|---|---|---|---|---|---|---|---|
| `system_settings` | Current application setting by scope | `id UUID PK`; `scope_type TEXT NOT NULL`; `scope_id UUID NULL`; `key VARCHAR(100) NOT NULL`; `value JSONB NOT NULL`; `value_type TEXT NOT NULL`; `is_encrypted BOOLEAN NOT NULL DEFAULT false`; timestamps | Scope allowlist; secrets must use secret manager | Scope FK cannot be generic; validate in application | `(scope_type, scope_id, key)` | `(scope_type, scope_id)`, `(key)` | Historical changes in setting histories; no soft delete |
| `system_setting_histories` | Append-only setting change history | `id UUID PK`; `setting_id UUID NOT NULL`; `previous_value JSONB NULL`; `new_value JSONB NULL`; `changed_by_user_id UUID NULL`; `changed_at TIMESTAMPTZ NOT NULL`; `reason TEXT NULL`; timestamps | Secret values must not be stored | Setting/user FKs | None | `(setting_id, changed_at)`, `(changed_by_user_id, changed_at)` | Append-only |
| `numbering_configurations` | Configurable reference allocation format | `id UUID PK`; `category VARCHAR(100) NOT NULL`; `prefix VARCHAR(50) NULL`; `separator VARCHAR(10) NULL`; `padding_width SMALLINT NOT NULL DEFAULT 1`; `municipality_id UUID NULL`; `organization_id UUID NULL`; `ward_id UUID NULL`; `reset_period TEXT NOT NULL`; `reset_timezone VARCHAR(50) NOT NULL`; `reset_key VARCHAR(20) NOT NULL`; `initial_value BIGINT NOT NULL DEFAULT 1`; `is_active BOOLEAN NOT NULL DEFAULT true`; effective dates; timestamps | Exact official format remains pending | Municipality/org/ward FKs | `(category, municipality_id, organization_id, ward_id, effective_from)` uniqueness is nullable-safe pending SQL design | `(category, is_active)`, `(municipality_id, organization_id, ward_id)`, `(effective_from, effective_to)` | Effective-dated |
| `reference_sequences` | Atomic next-value state per numbering scope/reset | `id UUID PK`; `numbering_configuration_id UUID NOT NULL`; `scope_key TEXT NOT NULL`; `reset_key VARCHAR(50) NOT NULL`; `next_value BIGINT NOT NULL`; timestamps | Increment only inside transaction/lock; no duplicate period scope | Numbering configuration FK | `(numbering_configuration_id, scope_key, reset_key)` | `(numbering_configuration_id, reset_key)`, `(scope_key, reset_key)` | Operational state; no soft delete |
| `localization_strings` | Controlled bilingual UI/API text | `id UUID PK`; `namespace VARCHAR(100) NOT NULL`; `key VARCHAR(100) NOT NULL`; `locale VARCHAR(10) NOT NULL`; `text TEXT NOT NULL`; timestamps | Nepali/English support confirmed, exact translations pending | None | `(namespace, key, locale)` | `(namespace, locale)`, `(key, locale)` | No soft delete |
| `system_feature_flags` | Scoped feature enablement | `id UUID PK`; `key VARCHAR(100) NOT NULL`; `scope_type TEXT NOT NULL`; `scope_id UUID NULL`; `is_enabled BOOLEAN NOT NULL DEFAULT false`; `effective_from TIMESTAMPTZ NOT NULL`; `effective_to TIMESTAMPTZ NULL`; timestamps | Scope allowlist; no secrets | None generic; application validates scope | `(key, scope_type, scope_id, effective_from)` | `(key, is_enabled)`, `(scope_type, scope_id, effective_to)` | Effective-dated |

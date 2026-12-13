# Database Indexing Strategy

## General Rules

- Indexes correspond only to proposed columns that exist in an entity definition.
- Unique indexes reflect enforced business rules.
- Composite indexes follow real filters and leading-column selectivity.
- Soft-delete indexes exist only where `deleted_at` is defined.
- GiST indexes are required for PostGIS geometry/geography columns.
- GIN indexes are used only for demonstrated JSONB/search/filter needs.
- Historical and audit tables use time plus parent IDs for append-only range queries.

## Identity

`users` (confirmed as UUID in tracked source):

- Unique lower-normalized email.
- Unique or scoped username, if confirmed.
- Index `(status_id, deleted_at)` only if status and soft deletion are implemented.

Other identity tables:

- `user_statuses`: unique `(code)`.
- `user_status_histories`: `(user_id, effective_at)`, `(status_id, effective_at)`.
- `user_profiles`: unique `(user_id)`.
- `user_organization_assignments`: `(user_id, effective_to, organization_id)`, `(organization_id, ward_id, effective_to)`.
- `user_ward_assignments`: `(user_id, effective_to, ward_id)`, `(ward_id, effective_to)`.
- `login_activity`: `(user_id, occurred_at)`, `(email, occurred_at)`, `(successful, occurred_at)`.

Package-managed Spatie/Sanctum indexes remain package-defined.

## Organization and Ward

- `municipalities`: unique `(code)`, `(status, deleted_at)`.
- `organizations`: unique `(municipality_id, code)`, `(municipality_id, status)`, `(organization_type_id, status)`, `(deleted_at)`.
- `organization_hierarchies`: `(organization_id, effective_to)`, `(parent_organization_id, effective_to)`.
- `wards`: unique `(municipality_id, ward_number)`, unique `(municipality_id, code)` with a nullable-code rule appropriate to PostgreSQL, `(municipality_id, status)`.
- `departments`: unique `(organization_id, code)` where code is present, `(organization_id, status)`, `(deleted_at)`.

## Property and Ownership

- `properties`: unique `(municipality_id, ward_id, reference_number)` only when the reference is present and municipal scope is confirmed.
- `legal_entities`: `(municipality_id, status)`, `(status, deleted_at)`; identifier indexes only after municipal identifier rules are confirmed.
- `ownership_parties`: partial unique `(citizen_id) WHERE citizen_id IS NOT NULL`, partial unique `(legal_entity_id) WHERE legal_entity_id IS NOT NULL`.
- `property_owner_relationships`: `(property_id, effective_to)`, `(ownership_party_id, effective_to)`, `(property_id, ownership_party_id, effective_to)`.
- `property_parcel_relationships`: `(property_id, effective_to)`, `(land_parcel_id, effective_to)`.

No `active` column is assumed unless implemented in the actual table.

## Building and Archive

- `building_property_relationships`: `(building_id, is_current)`, `(property_id, is_current)`, `(building_id, effective_to)`, `(property_id, effective_to)`.
- `buildings`: `(status, deleted_at)` only if both columns exist.
- `house_map_archives`: `(organization_id, ward_id, status_id, created_at)`, unique `(archive_number)` if the format is confirmed.
- `archive_references`: unique `(source_system, source_reference)` and `(archive_id, reference_type)`.
- `archive_versions`: unique `(archive_id, version_number)`, `(archive_id, created_at)`.
- `archive_property_relationships`: `(archive_id, effective_to)`, `(property_id, effective_to)`.
- `archive_building_relationships`: `(archive_id, effective_to)`, `(building_id, effective_to)`.

## Document

- `documents`: unique `(document_number)` if confirmed.
- `document_versions`: unique `(document_id, version_number)`, `(document_id, created_at)`.
- `document_storage_references`: unique `(bucket, object_key, object_version_id)`.
- `document_checksums`: `(document_version_id, algorithm)`, unique `(document_version_id, algorithm, checksum)` if duplicate checksum records are prohibited.
- Explicit document pivots use `(document_id, source_id)` and `(source_id, document_id)` according to the query direction.
- `document_download_activity`: `(document_id, occurred_at)`, `(actor_user_id, occurred_at)` if actor is stored by user ID.

## Permit and Workflow

- `building_permit_applications`: `(organization_id, ward_id, status_id, submitted_at)`, `(property_id, submitted_at)`, `(citizen_id, submitted_at)`.
- `permit_submission_histories`: `(permit_application_id, submitted_at)`.
- `technical_reviews`: `(permit_application_id, status_id, created_at)`.
- `review_assignments`: `(review_id, reviewer_user_id, assigned_at)`, `(reviewer_user_id, status, assigned_at)`.
- `approval_decisions`: `(workflow_instance_id, decided_at)`, `(actor_user_id, decided_at)`.
- `approval_histories`: `(approval_decision_id, occurred_at)`, `(workflow_instance_id, occurred_at)`.
- `workflow_histories`: `(workflow_instance_id, occurred_at)`, `(stage_id, occurred_at)`.
- `workflow_actions`: `(workflow_instance_id, occurred_at)`, `(actor_user_id, occurred_at)`.

## GIS

- GiST on every proposed geometry and geography column.
- `property_spatial_references`: `(property_id, is_current)`, `(spatial_feature_id)`.
- `building_spatial_references`: `(building_id, is_current)`, `(spatial_feature_id)`.
- `land_parcel_spatial_references`: `(land_parcel_id, is_current)`, `(spatial_feature_id)`.
- `gis_import_histories`: `(dataset_id, started_at)`, `(status, started_at)`.

## Digitization, OCR, Public Verification, and Reporting

- `digitization_jobs`: `(batch_id, status)`, `(status, started_at)`, `(archive_id)`, `(archive_version_id)`.
- `digitization_source_mappings`: `(source_system, source_reference)`, `(target_entity_type, target_entity_id)`.
- `digitization_errors`: `(job_id, occurred_at)`, `(error_code, occurred_at)`.
- `ocr_jobs`: `(document_version_id, status)`, `(status, started_at)`.
- `ocr_extracted_fields`: `(ocr_result_id, field_name)`, `(ocr_result_id, is_canonical)`.
- `citizen_portal_drafts`: `(citizen_id, draft_type)`, `(expires_at)`.
- `public_verification_tokens`: `(token_hash)`, `(subject_type, subject_id)`, `(expires_at)`, `(revoked_at)`.
- `public_verification_access_logs`: `(token_id, accessed_at)`, `(subject_type, subject_id, accessed_at)`.
- `report_runs`: `(report_definition_id, started_at)`, `(requested_by_user_id, started_at)`, `(status, started_at)`.
- `report_artifacts`: `(report_run_id)`, `(expires_at)`.

## Integration and Configuration

- `api_access_logs`: `(api_client_id, occurred_at)`, `(request_id)`, `(occurred_at)`.
- `webhook_deliveries`: `(endpoint_id, attempted_at)`, `(event_code, attempted_at)`, `(status, attempted_at)`.
- `integration_sync_runs`: `(external_system_id, sync_type, started_at)`, `(status, started_at)`.
- `numbering_configurations`: `(category, is_active)`, `(municipality_id, organization_id, ward_id)`.
- `reference_sequences`: `(numbering_configuration_id, scope_key, reset_key)` unique.
- `system_setting_histories`: `(setting_id, changed_at)`.
- `localization_strings`: `(namespace, key, locale)` unique.

## Audit and Scale

- `audit_logs`: `(entity_type, entity_id, occurred_at)`, `(organization_id, occurred_at)`, `(actor_user_id, occurred_at)`.
- `audit_events`: unique `(code)`.
- `audit_logs` also needs a non-null monotonic/database timestamp.
- Large append-only history tables may use BRIN on a database timestamp after measured workload analysis.
- JSONB GIN indexes are deferred until a real JSON containment/key-search use case is confirmed.

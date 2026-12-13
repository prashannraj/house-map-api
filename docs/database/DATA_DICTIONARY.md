# Data Dictionary

## Scope

This dictionary documents application-owned and package-managed tables verified in the live development PostgreSQL database. Package/system/PostGIS support tables are identified separately.

Primary key convention:

- Application entities: `UUID`
- `users` and direct user references: UUID
- Sanctum token primary key: bigint
- Laravel jobs/cache/migration tables: package-native types

Timestamp convention:

- `TIMESTAMPTZ` for application timestamp columns unless a migration explicitly uses timezone-less timestamps.
- Some Laravel package migrations use package-native timestamp types.

## Module 1 - Authentication and User Management

| Table | Purpose | Key Columns | PK/FK | Special Rules |
|---|---|---|---|---|
| `users` | Authentication subject | `id`, `name`, `email`, `password`, `status_id`, timestamps, deleted_at | UUID PK; status FK | Soft delete; live UUID |
| `password_reset_tokens` | Laravel reset token | `email`, `token`, `created_at` | Email PK | Package-managed |
| `sessions` | Laravel session state | `id`, `user_id`, IP, payload, last_activity | String PK; UUID user FK | Package-managed |
| `personal_access_tokens` | Sanctum tokens | `id`, `tokenable_type`, `tokenable_id`, `name`, `token`, abilities | bigint PK; UUID morph ID | Package-managed |
| `roles` | RBAC roles | `id`, `name`, `guard_name`, timestamps | UUID PK | Package/Spatie |
| `permissions` | RBAC permissions | `id`, `name`, `guard_name`, timestamps | UUID PK | Package/Spatie |
| `model_has_roles` | Model-role pivot | `role_id`, `model_type`, `model_id` | Composite PK | UUID role/model |
| `model_has_permissions` | Model-permission pivot | `permission_id`, `model_type`, `model_id` | Composite PK | UUID permission/model |
| `role_has_permissions` | Role-permission pivot | `permission_id`, `role_id` | Composite PK | UUID IDs |
| `user_statuses` | User lifecycle lookup | `id`, `code`, bilingual names, `is_active` | UUID PK | Code unique |
| `user_status_histories` | Historical user status | `id`, `user_id`, `status_id`, `effective_at` | UUID PK; UUID FKs | Append-only in application policy |
| `user_profiles` | Optional user profile | `id`, `user_id`, locale, phone, avatar key | UUID PK; unique UUID FK | One-to-zero-or-one |
| `login_activity` | Authentication event | `id`, `user_id`, email, outcome, IP, occurred_at | UUID PK | Append-only |

## Module 2 - Organization and Ward

| Table | Purpose | Key Columns | PK/FK | Special Rules |
|---|---|---|---|---|
| `municipalities` | Municipality master | `id`, code, names, status, timestamps, deleted_at | UUID PK | Soft delete |
| `organization_types` | Organization category | `id`, code, names, sort_order | UUID PK | Code unique |
| `organizations` | Municipal administrative organization | municipality/type/codes/names/status | UUID PK | Municipal only; soft delete |
| `organization_hierarchies` | Historical organization hierarchy | organization/parent/effective dates | UUID PK | Self-link prohibited |
| `wards` | Municipality ward | municipality/number/code/names/status | UUID PK | Positive ward number |
| `organization_addresses` | Organization addresses | organization/ward/address/is_primary | UUID PK | Ward optional |
| `organization_contacts` | Organization contacts | organization/type/value/is_primary | UUID PK | Organization/contact unique |
| `organization_configurations` | Organization JSON settings | organization/key/value | UUID PK | Unique organization/key |
| `user_organization_assignments` | Historical user organization scope | user/org/ward/effective dates | UUID PK | Assignment history |
| `user_ward_assignments` | Historical user ward scope | user/ward/org/effective dates | UUID PK | Assignment history |

## Module 3 - Department and Employee

| Table | Purpose | Key Columns |
|---|---|---|
| `departments` | Organization department | UUID ID, organization FK, code, names, status, soft delete |
| `department_hierarchies` | Historical department hierarchy | UUID ID, department/parent/effective dates, self-link check |
| `employee_statuses` | Employee lifecycle lookup | UUID ID, code, names, active flag |
| `employee_designations` | Organization designation lookup | UUID ID, organization, code, names, level, soft delete |
| `employees` | Employee identity | UUID ID, employee number, status, designation, names, lifecycle dates |
| `employee_department_assignments` | Employee department history | UUID ID, employee/department/designation/effective dates |
| `employee_organization_assignments` | Employee organization history | UUID ID, employee/org/effective dates |
| `employee_contacts` | Employee contact channels | UUID ID, employee/type/value/primary |
| `employee_status_histories` | Employee status history | UUID ID, employee/status/effective dates |
| `employee_user_account_mappings` | One employee/user mapping | UUID ID, unique employee/user, mapped dates |

## Module 4 - Citizen

| Table | Purpose | Key Columns |
|---|---|---|
| `citizen_statuses` | Citizen status lookup | UUID ID, code, names, active |
| `citizens` | Citizen identity | UUID ID, status, names, DOB, gender, soft delete |
| `citizen_addresses` | Citizen addresses | UUID ID, citizen, address, municipality, ward, primary |
| `citizen_contacts` | Citizen contact channels | UUID ID, citizen/type/value/primary |
| `citizen_identity_references` | Sensitive external identity references | UUID ID, citizen/type/value, JSONB metadata |
| `citizen_user_mappings` | Citizen/account relation | UUID ID, unique citizen/user, mapping dates |
| `citizen_documents` | Citizen document metadata | UUID ID, citizen/type/reference/JSONB |
| `citizen_portal_preferences` | Citizen portal preferences | UUID ID, unique citizen, locale, JSONB notification preferences |
| `citizen_portal_drafts` | Draft portal form | UUID ID, citizen, draft type, JSONB payload, expiry |
| `citizen_portal_access_logs` | Portal access audit | UUID ID, citizen/user, action/resource, IP, occurred_at |

## Module 5 - Property and Land

| Table | Purpose | Key Columns |
|---|---|---|
| `legal_entities` | External owner/applicant legal entity | UUID ID, optional municipality, names, pending identifier fields, status, soft delete |
| `ownership_parties` | Exactly-one citizen/legal party | UUID ID, nullable citizen/legal entity, check constraint |
| `properties` | Property master | UUID ID, municipality/org/ward, reference/status, soft delete |
| `land_parcels` | Cadastral parcel | UUID ID, municipality/ward/reference/status, soft delete |
| `property_addresses` | Property address | UUID ID, property/ward/address/primary |
| `property_locations` | Non-authoritative location metadata | UUID ID, property/type/text/JSONB |
| `property_registration_references` | Legacy/external property references | UUID ID, property, source/ref, observed_at, JSONB |
| `property_historical_records` | Property snapshot history | UUID ID, property/effective_at/JSONB snapshot |
| `property_owner_relationships` | Historical ownership/share | UUID ID, property/party/effective dates/numerator/denominator |
| `property_parcel_relationships` | Historical property-parcel association | UUID ID, property/parcel/effective dates/current flag |

## Module 6 - Building

| Table | Purpose | Key Columns |
|---|---|---|
| `building_usage_types` | Controlled usage lookup | UUID ID, code, names, active |
| `building_classifications` | Controlled classification lookup | UUID ID, code, names, active |
| `buildings` | Building master | UUID ID, usage/classification/reference/status, soft delete |
| `building_property_relationships` | Historical building/property relationship | UUID ID, building/property/effective dates/current/primary |
| `building_structures` | Building structure grouping | UUID ID, building/type/description |
| `building_floors` | Building floors | UUID ID, building/floor number/names |
| `building_units` | Building units | UUID ID, building/floor/usage/unit number |
| `building_construction_information` | Construction snapshot | UUID ID, building/effective_at/JSONB |
| `building_historical_records` | Building change history | UUID ID, building/effective_at/JSONB |
| `building_document_references` | Explicit building/document pivot | UUID ID, building/document, unique pair |

## Module 7 - Archive

| Table | Purpose | Key Columns |
|---|---|---|
| `archive_categories/statuses/classifications` | Controlled archive lookups | UUID IDs, code/names/active |
| `house_map_archives` | Archive root | UUID ID, organization/ward/category/status/classification/reference |
| `archive_registrations` | Registration event | UUID ID, archive/user/registered_at/metadata |
| `archive_references` | Legacy/external archive reference | UUID ID, archive/type/source/ref/metadata |
| `archive_metadata` | Controlled searchable metadata | UUID ID, archive/key/JSONB value |
| `archive_versions` | Original/processed archive versions | UUID ID, archive/version number/type/created_at |
| `archive_property_relationships` | Historical archive/property pivot | UUID ID, archive/property/effective dates/current |
| `archive_building_relationships` | Historical archive/building pivot | UUID ID, archive/building/effective dates/current |
| `archive_document_references` | Explicit archive/document pivot | UUID ID, archive/document |

## Module 8 - Document

| Table | Purpose | Key Columns |
|---|---|---|
| `document_types/categories` | Controlled document lookup | UUID IDs, code/names/active |
| `documents` | Document identity | UUID ID, type/category/number/status, soft delete |
| `document_versions` | Original/processed immutable version | UUID ID, document/version number/type/timestamps |
| `document_metadata` | Controlled document metadata | UUID ID, document/key/JSONB value |
| `document_storage_references` | Object storage location | UUID ID, unique document version, bucket/key/object version |
| `document_checksums` | Integrity checksum | UUID ID, version/algorithm/checksum |
| `document_access_permissions` | Explicit document authorization | UUID ID, document, role/user/org/ward/permission |
| `document_download_activity` | Append-only download event | UUID ID, document/actor/IP/occurred_at |
| `property_document_references` | Explicit property/document pivot | UUID ID, property/document |
| `citizen_document_references` | Explicit citizen/document pivot | UUID ID, citizen/document |
| `permit_document_references` | Explicit permit/document pivot | UUID ID, permit/document |
| `review_attachment_references` | Explicit review/document pivot | UUID ID, review/document |

## Module 9 - Permit and Workflow

`permit_types`, `permit_statuses`, `building_permit_applications`, `permit_applicant_relationships`, `permit_submission_histories`, `permit_decisions`, `permit_application_references`, `workflow_definitions`, `workflow_stages`, `workflow_transitions`, `workflow_instances`, `workflow_actions`, `workflow_histories`, `technical_reviews`, `review_assignments`, `review_findings`, `review_comments`, `approval_decisions`, `approval_histories`, `inspection_types`, `inspections`, `inspection_reports`.

All primary keys are UUID. User and employee actor fields use UUID foreign keys. Exact official statuses and actor rules are pending where marked in source migrations/documentation.

## Modules 10-20

GIS: `spatial_reference_system_metadata`, `gis_datasets`, `gis_import_histories`, `spatial_features`, `property_spatial_references`, `building_spatial_references`, `land_parcel_spatial_references`.

Digitization/OCR: `digitization_batches`, `digitization_jobs`, `digitization_source_mappings`, `digitization_errors`, `ocr_jobs`, `ocr_results`, `ocr_extracted_fields`, `ocr_human_reviews`.

Public/reporting: `public_verification_allowlists`, `public_verification_tokens`, `public_verification_access_logs`, `report_definitions`, `report_runs`, `report_artifacts`.

Audit/integration: `audit_events`, `audit_logs`, `notification_templates`, `notification_recipients`, `notification_deliveries`, `external_systems`, `api_clients`, `api_access_logs`, `webhook_endpoints`, `webhook_deliveries`, `integration_sync_runs`.

Configuration: `system_settings`, `system_setting_histories`, `numbering_configurations`, `reference_sequences`, `localization_strings`, `system_feature_flags`.

## Package/System Tables

Package or system managed:

- `users`, `password_reset_tokens`, `sessions`, `personal_access_tokens`
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`
- `migrations`
- PostGIS views/support: `geometry_columns`, `geography_columns`, `spatial_ref_sys`, `raster_columns`, `raster_overviews`, `pointcloud_*`, topology views, and MobilityDB support tables

## Live Reference

The live audit found 164 public/application/system tables in the read-only table inventory, with 150 application/package-style table entries and 14 PostGIS/package support entries. Exact live table inventory is available in PostgreSQL `information_schema`.

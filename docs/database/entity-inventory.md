# Entity Inventory

This inventory lists proposed entities without claiming implementation approval. UUID primary keys apply to business entities. `users` follows the recommended bigint strategy until approved otherwise.

## Module 01 - Identity and User Management

Package-managed:

| Table | Purpose | Constraint |
|---|---|---|
| `users` | Authentication subject | Recommended bigint ID; not a business-entity UUID |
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
| `user_profiles` | UUID ID, bigint `user_id`, locale, phone, object key | One-to-one `users` |
| `user_statuses` | UUID ID, code, bilingual names | Lookup for `users.status_id` |
| `user_status_histories` | UUID ID, bigint `user_id`, UUID `status_id`, effective timestamp | Historical status record |
| `user_organization_assignments` | UUID ID, bigint `user_id`, UUID organization/ward IDs, effective dates | Historical organization scope |
| `user_ward_assignments` | UUID ID, bigint `user_id`, UUID ward/organization IDs, effective dates | Historical ward scope |
| `login_activity` | UUID ID, nullable bigint `user_id`, outcome, IP, user agent | Append-only authentication event |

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
| `ownership_parties` | Common party record with exactly one citizen or organization owner |
| `property_owner_relationships` | Historical property ownership relationships and shares |
| `property_parcel_relationships` | Historical/current association between properties and parcels |

The proposed `properties` table includes UUID `id`, municipality/organization/ward UUID foreign keys, a human-readable reference, status, timestamps, and soft delete. It does not include direct owner or building foreign keys.

Ownership party design:

- `ownership_parties` may have a nullable `citizen_id` and nullable `organization_id`.
- PostgreSQL must enforce exactly one non-null party source.
- Partial unique indexes prevent duplicate citizen or organization party records.
- This common party avoids entity-type polymorphism while supporting individual citizens and legal organizations.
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

## Modules 09-20

- Permit entities use explicit property/building/applicant/document relationship tables.
- Technical review entities use explicit users/employees as assignees and review actors.
- Workflow and inspection entities preserve append-only transitions and reports.
- GIS entities use explicit property, building, and parcel reference tables.
- Digitization/OCR/AI entities preserve source-to-target mappings and review history.
- Citizen portal entities relate to the core citizen rather than duplicating it.
- Public verification entities expose curated allowlisted approval records only.
- Reporting, audit, notification, integration, and system configuration entities follow the same explicit-FK and history rules.

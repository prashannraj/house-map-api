# Migration Dependency Order

No migration should be generated or executed until formal approval.

## Identity Decision Gate

Before Phase 3 implementation, verify live database data and choose Strategy A or B:

- Strategy A: staged `users` bigint-to-UUID conversion.
- Strategy B: retain bigint `users` and use UUID business entities.

The recommended gate result is Strategy B. Package tables must remain package-managed.

## 1. Foundation

1. Confirm existing Laravel `users` and package tables; do not recreate them.
2. Create `user_statuses`, `user_status_histories`, `user_profiles`, and `login_activity` only after the user-ID decision.
3. Create/publish Sanctum and Spatie migrations/configuration without duplicate tables.
4. Create `municipalities`, `organization_types`, `organizations`, `wards`.
5. Create `organization_hierarchies`, addresses, contacts, configurations.
6. Create `user_organization_assignments` and `user_ward_assignments`.

## 2. Departments and Employees

1. Create `departments` and `department_hierarchies`.
2. Create `employee_statuses`, `employee_designations`, `employees`.
3. Create employee assignment, contact, status history, and account mapping tables.

## 3. Citizen, Ownership, Property, Building

1. Create citizen and citizen status tables.
2. Create `ownership_parties`.
3. Create `properties`, `land_parcels`, and property/parcel relationships.
4. Create `property_owner_relationships`.
5. Create `buildings` and `building_property_relationships`.
6. Create building structures, floors, units, history, and lookup tables.

## 4. Archive and Documents

1. Create archive lookup and archive root tables.
2. Create `archive_references`, `archive_versions`, archive metadata, and property/building pivots.
3. Create document lookup/root tables.
4. Create versions, storage references, checksums, and access permissions.
5. Create explicit document relationship pivots for archive, property, building, citizen, permit, and review.

## 5. Permit and Workflow

1. Create permit types/statuses and application roots.
2. Create explicit applicant/property/building/document relationships.
3. Create submission histories and decisions.
4. Create workflow definitions/stages/transitions/instances/actions/histories.
5. Create technical review, assignments, findings, approval decisions, and immutable approval histories.
6. Create inspections and reports.

## 6. GIS

1. Create `spatial_reference_system_metadata`.
2. Create `gis_datasets`, import histories, and `spatial_features`.
3. Create property, parcel, and building spatial reference tables.
4. Verify PostGIS and add GiST indexes.
5. Never drop shared PostGIS extensions in a project migration down method.

## 7. Processing and Public Services

1. Create digitization/migration batches, jobs, source mappings, and errors.
2. Create OCR/AI jobs, results, extracted fields, and human review tables.
3. Create citizen portal tables.
4. Create public verification allowlist/tokens/access logs.

## 8. Supporting Services

1. Create report and dashboard tables.
2. Create audit events/logs and notification tables.
3. Create integration, credentials references, webhook, and API access tables.
4. Create system settings, reference data, numbering, language, and configuration history.

## Rollback Rules

- Package migrations roll back only package-owned tables.
- Project migrations must drop project tables explicitly.
- Live-data migrations and backfills require forward-fix or phased rollback procedures.
- PostGIS migrations verify the extension and never drop it.

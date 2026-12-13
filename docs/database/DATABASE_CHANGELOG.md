# Database Changelog

## 2026-12-13

### Added

- Completed Module 04 Citizen Eloquent relationships, casts, soft-delete behavior, and focused tests.
- Completed Module 05 Property/Land Parcel relationships, casts, and API foundation.
- Completed the remaining modular model placeholder pass.
- Added PostgreSQL append-only audit trigger migration.
- Added public verification service and authenticated/unauthenticated core API routes.

- Foundation UUID users, Sanctum, and Spatie migrations
- Identity, organization, ward, department, and employee migrations
- Citizen, legal entity, ownership, property, parcel, and building migrations
- Archive and document migrations
- Permit, technical review, workflow, inspection, and approval migrations
- GIS/PostGIS migrations
- Digitization, OCR, citizen portal, public-verification migrations
- Reporting, audit, notification, integration, and configuration migrations
- Transaction-safe configurable reference-number allocator foundation
- PostgreSQL exactly-one-source constraints for ownership parties and permit applicants
- PostGIS geometry/geography columns and GiST indexes
- Complete database audit/design documents

### Corrected

- Removed duplicate `building_document_references` migration entity
- Corrected permit applicant foreign key target to `building_permit_applications`
- Standardized municipal organizations as administrative entities, separate from legal entities
- Standardized explicit archive/document/property/building pivots

### Pending

- Complete Eloquent relationship implementations
- Audit database protections
- Public-verification behavior
- Municipal numbering formats and CRS
- GIS import/spatial validation services
- API controllers, requests, resources, policies, and routes

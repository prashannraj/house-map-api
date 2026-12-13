# Model Relationship Map

## Identity

- `User`
  - Belongs to `UserStatus`.
  - Has one `UserProfile`.
  - Has many login activities and status histories.
  - Has many organization and ward assignments.
- `Role` and `Permission` use package-managed many-to-many pivots.
- Package pivot tables must not be duplicated by application models.

## Organization and Ward

- `Municipality`: has many `Organization` and `Ward`.
- `OrganizationType`: has many `Organization`.
- `Organization`: belongs to municipality/type; has many departments, addresses, contacts, configurations, assignments, and historical hierarchy rows.
- `Ward`: belongs to municipality; has many user/organization scopes.
- `OrganizationHierarchy`: belongs to an organization and a parent organization; effective-dated.
- `Department`: belongs to organization; has historical hierarchy and employee assignments.

## Citizen and Ownership

- `Citizen`: has many addresses, contacts, identity references, and ownership parties.
- `Organization`: may be represented by an `OwnershipParty` for legal ownership.
- `OwnershipParty`: belongs to one citizen or one organization. It does not use polymorphic foreign keys.
- `PropertyOwnerRelationship`: belongs to property and ownership party; has share/effective dates.
- `Property`: has many parcel relationships and many ownership relationships.
- `LandParcel`: has many property/parcel relationships.

## Property and Building

- `Property`: has many `BuildingPropertyRelationship` rows.
- `Building`: has many `BuildingPropertyRelationship` rows.
- A building-property pivot row has `effective_from`, `effective_to`, `is_primary`, and `is_current`.
- `Building`: has many floors, units, structures, history, spatial references, and archive relationships.
- No direct duplicate `property_id` is required on `buildings`.

## House Map Archive

- `HouseMapArchive`: has many versions and archive references.
- `HouseMapArchive`: has many property relationships through `ArchivePropertyRelationship`.
- `HouseMapArchive`: has many building relationships through `ArchiveBuildingRelationship`.
- `Property`/`Building`: may have many archive relationships.
- Original versions are append-only and protected from ordinary update/delete operations.

## Documents

- `Document`: has many document versions.
- `DocumentVersion`: belongs to one storage reference and has one or more checksum records.
- Explicit relationship models connect documents to archive, property, building, citizen, permit, or technical review.
- No generic polymorphic `entity_type/entity_id` document relationship is used.

## Permit and Review

- `BuildingPermitApplication`: belongs to citizen/applicant and property; may belong to building; has submission history and one workflow instance.
- `TechnicalReview`: belongs to an application/workflow stage and has many assignments/findings/comments/attachments.
- `ReviewAssignment`: belongs to a technical review and a responsible user/employee.
- `ApprovalDecision`: belongs to a process instance and accountable actor; must not be overwritten.
- `ApprovalHistory`: append-only record of a decision or reversal/correction.

## Workflow

- `WorkflowDefinition`: has stages and transitions.
- `WorkflowInstance`: belongs to one process subject and one definition.
- `WorkflowAction`: belongs to an instance, stage, and acting user/employee.
- `WorkflowHistory`: append-only transition/result history.
- Workflow action state and technical review responsibility are separate concerns.

## GIS

- `SpatialReferenceSystemMetadata`: has datasets/features that use or target it.
- `GisDataset`: belongs to source CRS metadata and has import history.
- `SpatialFeature`: may belong to source/target CRS metadata and optional source dataset.
- `PropertySpatialReference`, `BuildingSpatialReference`, `LandParcelSpatialReference`: belong to one business entity and one spatial feature/dataset as applicable.

## Audit and Supporting Services

- `AuditEvent`: categorizes append-only `AuditLog` rows.
- `NotificationTemplate`: renders recipients and deliveries.
- `ExternalSystem`: has API clients and webhooks.
- `WebhookEndpoint`: has many deliveries.
- Public verification relationships expose allowlisted approved records only.

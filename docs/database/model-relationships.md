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
- `LegalEntity`: may participate as an owner or applicant; is distinct from municipal `Organization`.
- `Organization`: is municipal/administrative only and may not be assigned as an `OwnershipParty` source.
- `OwnershipParty`: belongs to exactly one citizen or one legal entity. It does not use polymorphic foreign keys.
- `PropertyOwnerRelationship`: belongs to property and ownership party; has share/effective dates.
- `Property`: has many parcel relationships and many ownership relationships.
- `LandParcel`: has many property/parcel relationships.

## Property and Building

- `Property`: has many `BuildingPropertyRelationship` rows.
- `Building`: has many `BuildingPropertyRelationship` rows.
- A building-property pivot row has `effective_from`, `effective_to`, `is_primary`, and `is_current`.
- A property may have many buildings; the relationship pivots preserve history and no direct `property_id` is duplicated on `buildings`.
- Exactly one current/primary relationship should be enforced by application validation plus partial PostgreSQL indexes/constraints where semantics are confirmed.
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

- `BuildingPermitApplication`: belongs to property and optional building; has one or more explicit applicant relationships to either citizen or legal entity; has submission history and one workflow instance.
- `PermitApplicantRelationship`: belongs to an application and exactly one citizen or legal entity.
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

## Digitization, OCR, and Public Services

- `DigitizationBatch`: has many jobs; belongs to organization/ward scope.
- `DigitizationJob`: belongs to a batch and may create an archive and/or archive version; has source mappings and errors.
- `DigitizationSourceMapping`: belongs to a job and maps a source reference to an explicitly allowlisted target entity.
- `OcrJob`: belongs to one document version and has many OCR results.
- `OcrResult`: has many extracted fields and human reviews.
- `OcrExtractedField`: is a candidate only until human approval or a separately confirmed canonicalization rule.
- `Citizen`: has optional portal preferences, many drafts, and many access log rows.
- `PublicVerificationAllowlist`: has many tokens and effective-date versions.
- `PublicVerificationToken`: belongs to an allowlist and may have many access log rows.

## GIS

- `SpatialReferenceSystemMetadata`: has datasets/features that use or target it.
- `GisDataset`: belongs to source CRS metadata and has import history.
- `SpatialFeature`: may belong to source/target CRS metadata and optional source dataset.
- `PropertySpatialReference`, `BuildingSpatialReference`, `LandParcelSpatialReference`: belong to one business entity and one spatial feature/dataset as applicable.

## Audit and Supporting Services

- `AuditEvent`: categorizes append-only `AuditLog` rows.
- `NotificationTemplate`: renders recipients and deliveries.
- `ExternalSystem`: has API clients and webhooks.
- `ApiClient`: belongs to an external system and has access logs.
- `WebhookEndpoint`: has many deliveries.
- `ReportDefinition`: has many report runs.
- `ReportRun`: belongs to one requesting user and has zero or more report artifacts.
- `NumberingConfiguration`: has many reference sequences; sequences are scoped by organization/ward/reset key.
- `SystemSetting`: has many append-only setting history rows.
- Public verification relationships expose allowlisted approved records only.

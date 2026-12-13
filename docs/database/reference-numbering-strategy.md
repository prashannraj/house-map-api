# Reference Numbering Strategy

## Confirmed Principles

- Official prefixes and formats are not assumed.
- Human-readable references are unique at the configured scope.
- UUID/primary IDs remain independent from reference numbers.
- Legacy references are stored separately and may be duplicated across sources.
- Concurrent-safe allocation is required.

## Number Categories

Candidate categories:

- `property`
- `building`
- `house_map_archive`
- `permit_application`
- `inspection`
- `digitization_batch`
- `migration_batch`
- `ocr_job`
- `public_verification`

Exact categories are implemented only after the owning modules are confirmed.

## Configuration Entity

`numbering_configurations` stores:

- `id`
- `category`
- `prefix`
- `separator`
- `padding_width`
- `organization_id` nullable
- `ward_id` nullable
- `reset_period` (`none`, `calendar_year`, `fiscal_year`, or approved custom value)
- `reset_timezone`
- `reset_key`
- `suffix_template` or controlled suffix configuration
- `is_active`
- `effective_from`
- `effective_to`

The exact official format remains a municipal approval item.

## Sequence Entity

`reference_sequences` stores:

- `id`
- `numbering_configuration_id`
- `organization_id` nullable
- `ward_id` nullable
- `reset_key` (calendar/fiscal period key)
- `next_value`
- `created_at`
- `updated_at`

For a global category, organization and ward fields may be null. For organization/ward-scoped categories, the configuration or sequence requires the correct scope.

## Atomic Allocation

Allocation must occur in a database transaction or with a PostgreSQL sequence/function row lock:

1. Select the matching configuration.
2. Resolve organization/ward scope.
3. Resolve reset key.
4. Lock or atomically increment the matching sequence row.
5. Format and insert the complete reference.
6. Commit the entity and reference atomically.

Use database sequences or `SELECT ... FOR UPDATE` counters. `MAX(id) + 1`, application-only counters, and non-transactional reads are prohibited.

## Legacy and External References

Legacy references are stored in dedicated reference tables such as `property_registration_references`, `archive_references`, and `permit_application_references`.

Each legacy reference stores source system, source reference, observed date, and optional source metadata.

## Reset Policy

For calendar/fiscal reset:

- The reset key is derived in a defined timezone.
- Fiscal year start/end are a municipal configuration, not an invented default.
- A sequence row is isolated per reset key and scope.
- New periods start at the configured initial value.

## Rollback and Reuse

- A failed transaction must not permanently consume the number when the business record is rolled back.
- A committed and exposed or printed number is never silently reused.
- A cancelled draft may use a policy-defined release state, but release/reuse is not the default.
- Corrections require a new reference history record or a replacement transaction; they do not overwrite audit history.

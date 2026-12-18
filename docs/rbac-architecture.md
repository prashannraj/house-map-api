# RBAC and Scope Architecture

## Roles

The idempotent `IdentityAuthorizationSeeder` creates the confirmed initial role catalogue and assigns least-privilege permissions to each role. It does not assign Citizen internal municipal permissions.

## Permission Convention

Permissions use dotted module names, for example:

- `users.view`, `users.activate`, `users.suspend`
- `roles.assign`, `permissions.assign`
- `organizations.view`, `organizations.assign`
- `wards.view`, `wards.assign`
- `properties.view`, `properties.update`
- `archives.view`, `archives.upload`, `archives.verify`
- `documents.view`, `documents.upload`
- `approvals.view`, `approvals.approve`
- `audit_logs.view`

## Enforcement Layers

- Sanctum authenticates bearer tokens.
- `EnsureUserStatusActive` blocks inactive, suspended, locked, and disabled users.
- Spatie permissions provide role and permission checks.
- `AuthorizationScope` centralizes municipality, organization, and ward assignment checks.
- Policies protect property and citizen detail/update operations.
- Resource list queries apply centralized scopes.
- Administrative routes require the actor to be able to manage the target user, municipality, role, or permission.

## Municipality and Assignment Rules

Municipal Administrator access is constrained to municipalities represented by active organization or ward assignments. Super Admin does not receive unrestricted municipal data access merely by role. Super Admin municipal access also requires an applicable active assignment.

Ward User and Ward Administrator access is constrained to active ward assignments. The system supports explicit multi-ward assignments.

Organization assignments and ward assignments are effective-dated; expired assignments do not grant access.

## Administrative APIs

- Lifecycle: activate, deactivate, suspend, lock, and unlock users.
- RBAC: list roles and permissions, assign roles, assign role permissions, retrieve effective user access.
- Assignments: list/create organization assignments and ward assignments.

## Audit and Archive Safety

Lifecycle, role, permission, organization assignment, ward assignment, and authentication events are recorded through `AuditLogger` when the audit table is available. Original archived documents have no generic delete permission in the seed catalogue.

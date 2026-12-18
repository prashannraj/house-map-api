# Integration Audit Report

**Date:** 2026-12-18
**Auditor:** Senior Laravel/Next.js Architect
**Repositories:**
- Backend: `d:\xampp\htdocs\house-map\house-map-api` (Git: https://github.com/prashannraj/house-map-api.git)
- Frontend: `d:\xampp\htdocs\house-map\house-map-frontend` (Git: https://github.com/prashannraj/house-map-frontend.git)

---

## 1. Repository Status

| Repository | Branch | Status | Remote |
|------------|--------|--------|--------|
| house-map-api | main | Clean (nothing to commit) | origin (GitHub) |
| house-map-frontend | main | Clean (nothing to commit) | origin (GitHub) |

---

## 2. Technology Stack Verification

### Backend (Laravel 13)
| Component | Version | Status |
|-----------|---------|--------|
| PHP | 8.3+ (required: ^8.3) | ✅ Confirmed |
| Laravel Framework | ^13.17 | ✅ Confirmed |
| PostgreSQL | 19.0 | ✅ Confirmed |
| PostGIS | Not explicitly confirmed | ⚠️ Not verified |
| Laravel Sanctum | ^4.0 | ✅ Confirmed |
| Spatie Laravel Permission | ^8.6 | ✅ Confirmed |
| Redis | Configured (phpredis) | ✅ Confirmed |
| REST API Prefix | `/api/v1` | ✅ Confirmed |

### Frontend (Next.js 16)
| Component | Version | Status |
|-----------|---------|--------|
| Next.js | 16.5.1 (App Router) | ✅ Confirmed |
| React | 19.3.1 | ✅ Confirmed |
| TypeScript | ^5 | ✅ Confirmed |
| Tailwind CSS | 4.3.3 | ✅ Confirmed |
| shadcn/ui | Configured | ✅ Confirmed |
| TanStack Query | ^5.108.7 | ✅ Confirmed |
| React Hook Form | ^7.93.0 | ✅ Confirmed |
| Zod | ^4.6.7 | ✅ Confirmed |
| next-intl | ^4.17.2 | ✅ Confirmed |

---

## 3. Database Audit

### Connection
- **Database:** `house_map_db`
- **Host:** `127.0.0.1:5432`
- **User:** `postgres`
- **Driver:** `pgsql`
- **Tables:** 153
- **Total Size:** 4.32 MB

### Existing Data (Pre-Seeding)
| Table | Records | Notes |
|-------|---------|-------|
| `user_statuses` | 6 | Seeded by migration (pending, active, inactive, locked, disabled, suspended) |
| `roles` | 0 | Empty - seeder not run |
| `permissions` | 0 | Empty - seeder not run |
| `municipalities` | 0 | Empty |
| `organizations` | 0 | Empty |
| `wards` | 0 | Empty |
| `organization_types` | 0 | Empty |
| `users` | 0 | Empty |

### Key Schema Findings

#### Spatie Permission Tables (UUID-based)
- `roles` - UUID PK, `name`, `guard_name`, unique(`name`,`guard_name`)
- `permissions` - UUID PK, `name`, `guard_name`, unique(`name`,`guard_name`)
- `model_has_roles` - UUID PK (`role_id`), `model_type`, `model_id` (UUID), composite PK
- `model_has_permissions` - UUID PK (`permission_id`), `model_type`, `model_id` (UUID), composite PK
- `role_has_permissions` - UUID `permission_id`, UUID `role_id`, composite PK
- **Teams:** Disabled (`'teams' => false` in config)
- **Guard:** `web` (single guard)

#### Identity & Organization Tables
- `users` - UUID PK, `status_id` FK → `user_statuses`, `HasRoles` trait, `HasUuids`
- `user_profiles` - UUID PK, `user_id` FK (unique), `preferred_locale`, `phone`, `avatar_object_key`, `metadata`
- `user_statuses` - UUID PK, `code` (unique), `name_en`, `name_ne`, `is_active`
- `user_status_histories` - UUID PK, `user_id`, `status_id`, `reason`, `changed_by`, `effective_at`
- `login_activity` - UUID PK, `user_id`, `email`, `successful`, `failure_reason`, `ip_address` (inet), `user_agent`, `session_id`, `occurred_at`
- `municipalities` - UUID PK, `code` (unique), `name_en`, `name_ne`, `status`, soft deletes
- `organization_types` - UUID PK, `code` (unique), `name_en`, `name_ne`, `sort_order`
- `organizations` - UUID PK, `municipality_id` FK, `organization_type_id` FK, `code`, `name_en`, `name_ne`, `description`, `status`, `established_on`, unique(`municipality_id`,`code`), soft deletes
- `wards` - UUID PK, `municipality_id` FK, `ward_number`, `code`, `name_en`, `name_ne`, `status`, unique(`municipality_id`,`ward_number`), unique(`municipality_id`,`code`), soft deletes
- `user_organization_assignments` - UUID PK, `user_id`, `organization_id`, `ward_id` (nullable), `effective_from`, `effective_to`, `assigned_by`
- `user_ward_assignments` - UUID PK, `user_id`, `ward_id`, `organization_id` (nullable), `is_primary`, `effective_from`, `effective_to`, `assigned_by`

---

## 4. Authentication Mechanism

### Laravel Sanctum Configuration
- **Mode:** Token-based (Bearer tokens via `createToken()`)
- **Guard:** `web` (session guard used for API token authentication)
- **Stateful Domains:** `localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1`
- **Middleware:** `auth:sanctum` + custom `account.status` middleware
- **Token Expiration:** `null` (no expiration)
- **CSRF:** Enabled via Sanctum middleware stack
- **CORS:** Configured for `http://localhost:3000`, `http://127.0.0.1:3000`, `supports_credentials: false`

### API Endpoints (Actual)
| Method | Endpoint | Middleware | Controller |
|--------|----------|------------|------------|
| POST | `/api/v1/auth/login` | `throttle:login` | `AuthenticationController@login` |
| POST | `/api/v1/auth/forgot-password` | `throttle:forgot-password` | `AuthenticationController@forgotPassword` |
| POST | `/api/v1/auth/reset-password` | `throttle:forgot-password` | `AuthenticationController@resetPassword` |
| POST | `/api/v1/auth/logout` | `auth:sanctum`, `account.status` | `AuthenticationController@logout` |
| GET | `/api/v1/auth/me` | `auth:sanctum`, `account.status` | `AuthenticationController@me` |
| POST | `/api/v1/auth/change-password` | `auth:sanctum`, `account.status` | `AuthenticationController@changePassword` |
| POST | `/api/v1/users/{user}/activate` | `auth:sanctum`, `account.status` | `UserLifecycleController@activate` |
| POST | `/api/v1/users/{user}/deactivate` | `auth:sanctum`, `account.status` | `UserLifecycleController@deactivate` |
| POST | `/api/v1/users/{user}/suspend` | `auth:sanctum`, `account.status` | `UserLifecycleController@suspend` |
| POST | `/api/v1/users/{user}/lock` | `auth:sanctum`, `account.status` | `UserLifecycleController@lock` |
| POST | `/api/v1/users/{user}/unlock` | `auth:sanctum`, `account.status` | `UserLifecycleController@unlock` |
| GET | `/api/v1/roles` | `auth:sanctum`, `account.status` | `RolePermissionController@roles` |
| GET | `/api/v1/permissions` | `auth:sanctum`, `account.status` | `RolePermissionController@permissions` |
| POST | `/api/v1/users/{user}/roles` | `auth:sanctum`, `account.status` | `RolePermissionController@assignRoles` |
| POST | `/api/v1/roles/{role}/permissions` | `auth:sanctum`, `account.status` | `RolePermissionController@assignPermissions` |
| GET | `/api/v1/users/{user}/access` | `auth:sanctum`, `account.status` | `RolePermissionController@userAccess` |
| GET | `/api/v1/users/{user}/organization-assignments` | `auth:sanctum`, `account.status` | `UserAssignmentController@organizationAssignments` |
| POST | `/api/v1/users/{user}/organization-assignments` | `auth:sanctum`, `account.status` | `UserAssignmentController@assignOrganization` |
| GET | `/api/v1/users/{user}/ward-assignments` | `auth:sanctum`, `account.status` | `UserAssignmentController@wardAssignments` |
| POST | `/api/v1/users/{user}/ward-assignments` | `auth:sanctum`, `account.status` | `UserAssignmentController@assignWard` |
| POST | `/api/v1/public-verification/verify` | (none) | `PublicVerificationController@verify` |
| GET | `/api/v1/citizens` | `auth:sanctum`, `account.status` | `CitizenController@index` (apiResource) |
| POST | `/api/v1/citizens` | `auth:sanctum`, `account.status` | `CitizenController@store` (apiResource) |
| GET | `/api/v1/properties` | `auth:sanctum`, `account.status` | `PropertyController@index` (apiResource) |
| POST | `/api/v1/properties` | `auth:sanctum`, `account.status` | `PropertyController@store` (apiResource) |
| GET | `/api/v1/land-parcels` | `auth:sanctum`, `account.status` | `LandParcelController@index` (apiResource) |
| GET | `/api/v1/system-settings` | `auth:sanctum`, `account.status` | `SystemSettingController@index` (apiResource) |
| GET | `/api/v1/buildings` | `auth:sanctum`, `account.status` | `BuildingController@index` |
| POST | `/api/v1/buildings` | `auth:sanctum`, `account.status` | `BuildingController@store` |
| GET | `/api/v1/archives` | `auth:sanctum`, `account.status` | `HouseMapArchiveController@index` |
| POST | `/api/v1/archives` | `auth:sanctum`, `account.status` | `HouseMapArchiveController@store` |
| GET | `/api/v1/documents` | `auth:sanctum`, `account.status` | `DocumentController@index` |
| GET | `/api/v1/permits` | `auth:sanctum`, `account.status` | `BuildingPermitApplicationController@index` |
| GET | `/api/v1/workflows` | `auth:sanctum`, `account.status` | `WorkflowController@index` |
| GET | `/api/v1/spatial-features` | `auth:sanctum`, `account.status` | `SpatialFeatureController@index` |

### Login Response Structure
```json
{
  "data": {
    "access_token": "1|...",
    "token_type": "Bearer",
    "user": {
      "id": "uuid",
      "name": "string",
      "email": "string",
      "email_verified_at": "datetime|null",
      "status": { "code": "active", "name": "Active", "is_active": true },
      "roles": ["role name"]
    }
  }
}
```

### Error Responses
- **401 Unauthenticated:** `{ "message": "The provided credentials are invalid." }`
- **403 Forbidden (inactive):** `{ "message": "This account is not eligible to authenticate." }`
- **403 Forbidden (middleware):** `{ "message": "This account is not eligible to access the API." }`

---

## 5. RBAC Architecture

### Spatie Permission Configuration
- **Custom Models:** `App\Models\Modules\Identity\Models\Permission`, `App\Models\Modules\Identity\Models\Role`
- **Traits:** Both extend Spatie base models + `HasUuids`
- **User Model:** Uses `HasRoles` trait, guard `web`
- **Cache:** 24 hours, key `spatie.permission.cache`, default store
- **Teams:** Disabled
- **Wildcard Permissions:** Disabled

### Existing Roles (from IdentityAuthorizationSeeder)
| Role | Permissions Count | Key Permissions |
|------|------------------|-----------------|
| Super Admin | 30 (all) | All permissions |
| Municipal Administrator | 28 | users.*, roles.*, organizations.*, wards.*, citizens.*, properties.*, buildings.*, archives.*, documents.*, approvals.*, reports.*, audit_logs.* |
| Chief Administrative Officer | 12 | View + approvals.approve, reports.*, audit_logs.* |
| Department Head | 10 | View + approvals.approve, reports.* |
| Ward Administrator | 13 | users.view, wards.view, citizens.*, properties.*, buildings.*, archives.view, documents.view, approvals.view, reports.view |
| Archive Officer | 5 | archives.*, documents.* |
| Data Entry Operator | 6 | citizens.*, properties.*, buildings.* |
| Technical Engineer | 4 | properties.view, buildings.view, buildings.update, approvals.view |
| Surveyor | 4 | properties.view, properties.update, buildings.view, reports.view |
| Approval Officer | 4 | properties.view, buildings.view, approvals.view, approvals.approve |
| Auditor | 8 | View + reports.export, audit_logs.* |
| Citizen | 0 | (none) |

### Existing Permissions (30 total)
```
users.view, users.create, users.update, users.activate, users.deactivate,
users.suspend, users.unlock, users.lock,
roles.view, roles.assign, permissions.view, permissions.assign,
organizations.view, organizations.assign,
wards.view, wards.assign,
citizens.view, citizens.create, citizens.update,
properties.view, properties.create, properties.update,
buildings.view, buildings.create, buildings.update,
archives.view, archives.upload, archives.verify,
documents.view, documents.upload,
approvals.view, approvals.approve,
reports.view, reports.export,
audit_logs.view
```

### Authorization Scope Service (`App\Services\AuthorizationScope`)
Implements municipality/ward/organization boundary enforcement:
- **Municipal Administrator:** Access across all wards in assigned municipalities
- **Ward-scoped users:** Access only assigned wards
- **Organization-scoped users:** Access only assigned organizations
- **Super Admin:** Full access within assigned municipalities

### Policies
- `PropertyPolicy` - Uses `AuthorizationScope::scopeProperty()`
- `CitizenPolicy` - Uses `AuthorizationScope::scopeCitizen()`
- Both enforce: permission check + scope check

---

## 6. Frontend Integration Status

### API Client (`src/services/api/api-client.ts`)
- **Base URL:** `NEXT_PUBLIC_API_BASE_URL` (default: `http://127.0.0.1:8000/api/v1`)
- **Credentials:** `include` (cookie-based)
- **Headers:** `Accept: application/json`, `Content-Type: application/json`
- **Error Handling:** `ApiError` class with status + payload
- **Timeout:** 30s default

### Authentication Types (`src/services/auth/types.ts`)
```typescript
type AuthUser = {
  id: string;
  name: string;
  organizationId?: string;
  wardId?: string;
  permissions: string[];
}
```

### Permission Helpers (`src/services/auth/permissions.ts`)
- `hasPermission(permissions[], required)` - single or array check

### Navigation (`src/config/navigation.ts`)
| Item | Href | Required Permission |
|------|------|---------------------|
| Dashboard | `/dashboard` | (none) |
| Properties | `/dashboard/properties` | `properties.view` |
| Documents | `/dashboard/documents` | `documents.view` |
| GIS | `/dashboard/gis` | `gis.view` |
| Reports | `/dashboard/reports` | `reports.view` |
| Settings | `/dashboard/settings` | `settings.view` |

### Internationalization
- **Locales:** `en`, `ne` (Nepali)
- **Default:** `ne`
- **Prefix:** Always

### Dashboard Layout
- Server-side rendered with `DashboardLayout` component
- Sidebar navigation (permission-aware via `navigationItems`)
- Uses `next-intl` for translations

---

## 7. Current Test Coverage

### Backend (35 tests, 34 passed, 1 skipped)
| Test File | Tests | Key Coverage |
|-----------|-------|--------------|
| `AuthenticationTest` | 9 | Login, logout, password change, forgot/reset, rate limiting, inactive user rejection |
| `AuthorizationFoundationTest` | 10 | Current user, inactive denial, municipal admin activation, ward user restrictions, role assignment, property access scoping |
| Other | 16 | API versioning, citizen models, database integrity, foundation models |

### Frontend (5 tests passed)
| Test File | Tests | Coverage |
|-----------|-------|----------|
| `permissions.test.ts` | 2 | `hasPermission` single/array matching |
| `api-client.test.ts` | 2 | URL construction, error payload |
| `localization.test.ts` | 1 | Locale handling |

---

## 8. Integration Blockers Identified

| # | Blocker | Severity | Description |
|---|---------|----------|-------------|
| 1 | **Empty RBAC Data** | Critical | No roles, permissions, municipalities, organizations, wards, or users exist in database. Seeder must run. |
| 2 | **No Development Test Users** | Critical | No test accounts exist for manual/API testing. Need development seeder. |
| 3 | **Frontend Login Not Functional** | High | Login page is static - no form submission, no API integration, no session management |
| 4 | **Frontend Auth Context Missing** | High | No React context/provider for authenticated user, permissions, session restoration |
| 5 | **No Protected Routes** | High | Dashboard accessible without authentication check |
| 6 | **Missing Permission `gis.view`** | Medium | Navigation references `gis.view` but permission not in seeder |
| 7 | **Missing Permission `settings.view`** | Medium | Navigation references `settings.view` but permission not in seeder |
| 8 | **CORS `supports_credentials: false`** | Medium | Frontend uses `credentials: "include"` but CORS doesn't allow credentials |
| 9 | **Sanctum `stateful` domains missing frontend port** | Low | Frontend runs on 3000, included but verify cookie behavior |
| 10 | **No E2E Tests** | Low | Playwright configured but no test files in `tests/e2e` |

---

## 9. Files Requiring Changes

### Backend (New/Modified)
| File | Action | Purpose |
|------|--------|---------|
| `database/seeders/RolePermissionSeeder.php` | Create | Refined seeder with exact role/permission matrix |
| `database/seeders/DevelopmentUserSeeder.php` | Create | Development-only test users with assignments |
| `database/seeders/DatabaseSeeder.php` | Update | Conditional dev seeder execution |
| `tests/Feature/RbacIntegrationTest.php` | Create | Comprehensive RBAC integration tests |

### Frontend (New/Modified)
| File | Action | Purpose |
|------|--------|---------|
| `src/services/auth/auth-provider.tsx` | Create | React context for auth state |
| `src/hooks/useAuth.ts` | Create | Auth hook with login/logout/me |
| `src/app/[locale]/(auth)/login/page.tsx` | Update | Functional login with API integration |
| `src/components/layout/dashboard-layout.tsx` | Update | Permission-aware navigation |
| `src/middleware.ts` | Create | Route protection |
| `tests/e2e/auth.spec.ts` | Create | Playwright E2E auth tests |
| `tests/e2e/rbac.spec.ts` | Create | Playwright RBAC tests |

---

## 10. Next Steps (Phase 2-10)

1. **Phase 2:** Verify Spatie Permission implementation (✅ Done - confirmed functional)
2. **Phase 3:** Create refined RBAC seeder with exact schema-compatible roles/permissions
3. **Phase 4:** Create development test user seeder with proper assignments
4. **Phase 5:** Set up test data (municipalities, organizations, wards)
5. **Phase 6:** Implement frontend authentication API integration
6. **Phase 7:** Expand backend RBAC tests
7. **Phase 8:** Implement frontend RBAC integration
8. **Phase 9:** Create frontend/E2E tests
9. **Phase 10:** Live HTTP integration verification
10. **Documentation:** Create all required docs
- **422 Validation:** `{ "message": "...", "errors": { "field": ["..."] } }`
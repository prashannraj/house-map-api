# Authentication API

## Implementation Status

Phase 1 is implemented and covered by focused feature tests.

## Authentication Mode

The API uses Laravel Sanctum bearer tokens. All application API endpoints are canonical under `/api/v1`; authentication endpoints are under `/api/v1/auth`. No unversioned application API aliases are retained.

## Endpoints

| Method | Endpoint | Authentication | Limit |
|---|---|---|---|
| POST | `/api/v1/auth/login` | Public | 5 requests/minute per email and IP |
| POST | `/api/v1/auth/logout` | Bearer token | Default |
| GET | `/api/v1/auth/me` | Bearer token | Default |
| POST | `/api/v1/auth/change-password` | Bearer token | Default |
| POST | `/api/v1/auth/forgot-password` | Public | 3 requests/hour per email and IP |
| POST | `/api/v1/auth/reset-password` | Public | 3 requests/hour per email and IP |

## Account Eligibility

Login is allowed only when the user's status code is `active`. Existing inactive, locked, suspended, and disabled statuses are denied authentication.

## Login

Request:

```json
{
  "email": "user@example.com",
  "password": "current-password"
}
```

Successful response:

```json
{
  "data": {
    "access_token": "plain-text-sanctum-token",
    "token_type": "Bearer",
    "user": {
      "id": "uuid",
      "name": "User Name",
      "email": "user@example.com"
    }
  }
}
```

Invalid credentials return `401`. An existing but inactive account returns `403`.

## Password Management

Change-password requests require `current_password`, `password`, and `password_confirmation`. Successful password changes revoke existing personal access tokens and issue a replacement token.

Forgot-password responses deliberately do not disclose whether an account exists. Laravel's password broker sends reset notifications and stores only the hashed reset token. Reset-password requests require `email`, `token`, `password`, and `password_confirmation`.

## Login Activity

Successful and failed authentication attempts are recorded in `login_activity` with user ID when known, email, success/failure reason, IP address, user agent, and timestamp. Raw passwords and bearer tokens are not recorded.

## SPA Integration

The implementation is currently bearer-token based. No SPA cookie authentication is enabled. If first-party cookie authentication is required later, enable Sanctum stateful domains and CSRF middleware deliberately; that would supplement or replace the bearer-token workflow rather than silently changing the API contract.

# Next.js Integration Guide

## Existing Front Repository

A sibling Next.js repository is available at `D:\xampp\htdocs\house-map-frontend`. It currently uses Next.js 16.5.1, React 19.3.1, TanStack Query 5, React Hook Form 7, Zod 4, and a minimal App Router page. Authentication and authorization UI are not implemented yet.

## Recommended Authentication Mode

Use bearer tokens for the existing API contract. Store the access token in an HTTP-only, secure, same-site cookie managed by a Next.js server route or an authenticated BFF session. Do not store passwords or access tokens in `localStorage`, `sessionStorage`, or JavaScript-readable cookies.

The API does not currently enable Sanctum SPA stateful cookie authentication.

## API Base URL

Configure the frontend backend API base URL in `.env.local` as:

```dotenv
NEXT_PUBLIC_API_BASE_URL=http://127.0.0.1:8000/api/v1
```

Build endpoint paths relative to this base URL. For example, `GET /archives` resolves to `http://127.0.0.1:8000/api/v1/archives`.

## Login Flow

1. Submit email and password to `POST /api/v1/auth/login`.
2. Never log the response token.
3. Move the returned token into server-managed HTTP-only session storage.
4. Fetch `GET /api/v1/auth/me` after login.
5. Store only non-sensitive user, role, and permission metadata in client state.
6. Treat `401` as expired/invalid session and `403` as inactive or forbidden.

Example request:

```ts
const response = await fetch("/api/v1/auth/login", {
  method: "POST",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify({ email, password }),
});
```

In browser code, route API calls through a server-side proxy so bearer tokens remain outside JavaScript.

## Authorization UI

Frontend role and permission checks are display conveniences only:

- Use `GET /api/v1/auth/me` for user status and basic role data.
- Use `GET /api/v1/users/{id}/access` for roles and effective permissions.
- Hide navigation for missing permissions.
- Continue to rely on backend policies, middleware, and query scopes for security.
- Return a clear forbidden/unauthorized screen for `401` and `403`.

## Protected Routes

Create a server-side session guard for `/dashboard`, `/users`, `/wards`, `/organizations`, and module pages. Redirect unauthenticated users to login. Redirect forbidden users to an access-denied page. Do not assume route presence grants data access.

## Password Management

- Use React Hook Form plus Zod for password validation.
- Change password calls `POST /api/v1/auth/change-password`.
- Forgot password calls `POST /api/v1/auth/forgot-password`.
- Reset password calls `POST /api/v1/auth/reset-password`.
- Expect password changes to revoke existing API tokens and require the returned replacement token or a fresh login.

## Suggested TanStack Query Use

Use separate query keys for:

- `["auth", "me"]`
- `["auth", "access", userId]`
- `["properties", municipalityId, organizationId, wardId]`
- `["users", "roles"]`
- `["users", "permissions"]`

Invalidate authentication queries after login, logout, password change, role assignment, status change, or assignment changes.

## Error Handling

- `401`: clear local session and redirect to login.
- `403`: show forbidden state; for account status, require reauthentication or administrator recovery.
- `422`: map field errors from `errors`.
- `429`: show retry-after guidance and disable the submit action temporarily.

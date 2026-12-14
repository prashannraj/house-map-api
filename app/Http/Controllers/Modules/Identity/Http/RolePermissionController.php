<?php

namespace App\Http\Controllers\Modules\Identity\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Identity\Models\Permission;
use App\Models\Modules\Identity\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RolePermissionController extends Controller
{
    public function roles(Request $request): JsonResponse
    {
        abort_unless($this->canManageRoles($request), 403);

        $roles = Role::query()->orderBy('name')->get()->map(fn (Role $role): array => [
            'id' => $role->id,
            'name' => $role->name,
            'permissions' => $role->permissions()->pluck('name')->values()->all(),
        ]);

        return response()->json(['data' => $roles]);
    }

    public function permissions(Request $request): JsonResponse
    {
        abort_unless($this->canManageRoles($request), 403);

        $permissions = Permission::query()->orderBy('name')->get(['id', 'name']);

        return response()->json(['data' => $permissions]);
    }

    public function assignRoles(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        abort_unless($scope->canManageUser($request->user(), $user), 403);

        $validated = $request->validate([
            'roles' => ['required', 'array'],
            'roles.*' => ['required', 'string', 'distinct', 'exists:roles,name'],
        ]);

        if (in_array('Super Admin', $validated['roles'], true) && ! $request->user()->hasRole('Super Admin')) {
            abort(403, 'Only a Super Admin can assign the Super Admin role.');
        }

        DB::transaction(function () use ($request, $user, $validated, $audit): void {
            $before = $user->getRoleNames()->all();
            $user->syncRoles($validated['roles']);

            $audit->record(
                $request->user()->id,
                'User',
                $user->id,
                'user.roles_assigned',
                null,
                null,
                null,
                ['before' => $before, 'after' => $validated['roles']],
                $request->ip(),
            );
        });

        return response()->json([
            'message' => 'Roles assigned successfully.',
            'data' => ['roles' => $user->fresh()->getRoleNames()->values()->all()],
        ]);
    }

    public function assignPermissions(Request $request, Role $role, AuditLogger $audit): JsonResponse
    {
        abort_unless($this->canManageRoles($request), 403);

        $validated = $request->validate([
            'permissions' => ['required', 'array'],
            'permissions.*' => ['required', 'string', 'distinct', 'exists:permissions,name'],
        ]);

        DB::transaction(function () use ($request, $role, $validated, $audit): void {
            $before = $role->permissions()->pluck('name')->all();
            $role->syncPermissions($validated['permissions']);

            $audit->record(
                $request->user()->id,
                'Role',
                $role->id,
                'role.permissions_assigned',
                null,
                null,
                null,
                ['before' => $before, 'after' => $validated['permissions']],
                $request->ip(),
            );
        });

        return response()->json([
            'message' => 'Permissions assigned successfully.',
            'data' => ['permissions' => $role->fresh()->permissions()->pluck('name')->values()->all()],
        ]);
    }

    public function userAccess(Request $request, User $user, AuthorizationScope $scope): JsonResponse
    {
        abort_unless($scope->canManageUser($request->user(), $user), 403);

        return response()->json([
            'data' => [
                'roles' => $user->getRoleNames()->values()->all(),
                'permissions' => $user->getAllPermissions()->pluck('name')->values()->all(),
            ],
        ]);
    }

    private function canManageRoles(Request $request): bool
    {
        $user = $request->user();

        return $user !== null
            && ($user->hasRole('Super Admin')
                || $user->can('roles.assign')
                || $user->can('permissions.assign'));
    }
}

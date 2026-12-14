<?php

namespace App\Http\Controllers\Modules\Identity\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\UserOrganizationAssignment;
use App\Models\Modules\Organization\Models\UserWardAssignment;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserAssignmentController extends Controller
{
    public function organizationAssignments(User $user): JsonResponse
    {
        return response()->json([
            'data' => $user->organizationAssignments()->with(['organization', 'ward'])->get(),
        ]);
    }

    public function assignOrganization(
        Request $request,
        User $user,
        AuthorizationScope $scope,
        AuditLogger $audit,
    ): JsonResponse {
        abort_unless($scope->canManageUser($request->user(), $user), 403);

        $validated = $request->validate([
            'organization_id' => ['required', 'uuid', 'exists:organizations,id'],
            'ward_id' => ['nullable', 'uuid', 'exists:wards,id'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);

        $organization = Organization::query()->findOrFail($validated['organization_id']);
        if (isset($validated['ward_id'])) {
            $ward = Ward::query()->findOrFail($validated['ward_id']);
            abort_unless($ward->municipality_id === $organization->municipality_id, 422, 'Ward and organization must belong to the same municipality.');
        }

        $assignment = DB::transaction(function () use ($request, $user, $validated, $audit): UserOrganizationAssignment {
            $assignment = UserOrganizationAssignment::query()->create([
                'user_id' => $user->id,
                'organization_id' => $validated['organization_id'],
                'ward_id' => $validated['ward_id'] ?? null,
                'effective_from' => $validated['effective_from'],
                'effective_to' => $validated['effective_to'] ?? null,
                'assigned_by' => $request->user()->id,
            ]);

            $audit->record(
                $request->user()->id,
                'UserOrganizationAssignment',
                $assignment->id,
                'user.organization_assigned',
                null,
                $assignment->organization_id,
                $assignment->ward_id,
                ['organization_id' => $assignment->organization_id, 'ward_id' => $assignment->ward_id],
                $request->ip(),
            );

            return $assignment;
        });

        return response()->json(['message' => 'Organization assignment created.', 'data' => $assignment], 201);
    }

    public function wardAssignments(User $user): JsonResponse
    {
        return response()->json([
            'data' => $user->wardAssignments()->with(['ward', 'organization'])->get(),
        ]);
    }

    public function assignWard(
        Request $request,
        User $user,
        AuthorizationScope $scope,
        AuditLogger $audit,
    ): JsonResponse {
        abort_unless($scope->canManageUser($request->user(), $user), 403);

        $validated = $request->validate([
            'ward_id' => ['required', 'uuid', 'exists:wards,id'],
            'organization_id' => ['nullable', 'uuid', 'exists:organizations,id'],
            'is_primary' => ['sometimes', 'boolean'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);

        $ward = Ward::query()->findOrFail($validated['ward_id']);
        if (isset($validated['organization_id'])) {
            $organization = Organization::query()->findOrFail($validated['organization_id']);
            abort_unless($ward->municipality_id === $organization->municipality_id, 422, 'Ward and organization must belong to the same municipality.');
        }

        $assignment = DB::transaction(function () use ($request, $user, $validated, $audit, $ward): UserWardAssignment {
            $assignment = UserWardAssignment::query()->create([
                'user_id' => $user->id,
                'ward_id' => $ward->id,
                'organization_id' => $validated['organization_id'] ?? null,
                'is_primary' => $validated['is_primary'] ?? false,
                'effective_from' => $validated['effective_from'],
                'effective_to' => $validated['effective_to'] ?? null,
                'assigned_by' => $request->user()->id,
            ]);

            $audit->record(
                $request->user()->id,
                'UserWardAssignment',
                $assignment->id,
                'user.ward_assigned',
                null,
                $assignment->organization_id,
                $assignment->ward_id,
                ['ward_id' => $assignment->ward_id, 'organization_id' => $assignment->organization_id],
                $request->ip(),
            );

            return $assignment;
        });

        return response()->json(['message' => 'Ward assignment created.', 'data' => $assignment], 201);
    }
}

<?php

namespace App\Http\Controllers\Modules\Identity\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Identity\Models\UserStatus;
use App\Models\Modules\Identity\Models\UserStatusHistory;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserLifecycleController extends Controller
{
    public function activate(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        return $this->changeStatus($request, $user, 'active', 'activated', $scope, $audit);
    }

    public function deactivate(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        return $this->changeStatus($request, $user, 'inactive', 'deactivated', $scope, $audit);
    }

    public function suspend(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        return $this->changeStatus($request, $user, 'suspended', 'suspended', $scope, $audit);
    }

    public function lock(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        return $this->changeStatus($request, $user, 'locked', 'locked', $scope, $audit);
    }

    public function unlock(Request $request, User $user, AuthorizationScope $scope, AuditLogger $audit): JsonResponse
    {
        return $this->changeStatus($request, $user, 'active', 'unlocked', $scope, $audit);
    }

    private function changeStatus(
        Request $request,
        User $target,
        string $statusCode,
        string $action,
        AuthorizationScope $scope,
        AuditLogger $audit,
    ): JsonResponse {
        $actor = $request->user();

        abort_unless($scope->canManageUser($actor, $target), 403, 'You cannot change this user status.');

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:1000'],
        ]);

        $status = UserStatus::query()->where('code', $statusCode)->first();
        abort_if($status === null, 422, "User status '{$statusCode}' is unavailable.");

        DB::transaction(function () use ($request, $target, $status, $validated, $action, $actor, $audit): void {
            $previousStatusId = $target->status_id;

            $target->forceFill([
                'status_id' => $status->id,
                'activated_at' => $action === 'activated' || $action === 'unlocked' ? now() : $target->activated_at,
                'deactivated_at' => in_array($action, ['deactivated', 'suspended', 'locked'], true) ? now() : null,
            ])->save();

            UserStatusHistory::query()->create([
                'user_id' => $target->id,
                'status_id' => $status->id,
                'reason' => $validated['reason'] ?? null,
                'changed_by' => $actor->id,
                'effective_at' => now(),
            ]);

            if (in_array($action, ['deactivated', 'suspended', 'locked'], true)) {
                $target->tokens()->delete();
            }

            $audit->record(
                $actor->id,
                'User',
                $target->id,
                'user.'.$action,
                null,
                null,
                null,
                [
                    'previous_status_id' => $previousStatusId,
                    'status_code' => $status->code,
                    'reason' => $validated['reason'] ?? null,
                ],
                $request->ip(),
            );
        });

        return response()->json([
            'message' => "User {$action} successfully.",
            'data' => [
                'id' => $target->id,
                'status' => $statusCode,
            ],
        ]);
    }
}

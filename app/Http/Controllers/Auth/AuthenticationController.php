<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\Auth\ForgotPasswordRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Resources\Auth\UserResource;
use App\Models\Modules\Identity\Models\LoginActivity;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AuthenticationController extends Controller
{
    public function login(LoginRequest $request, AuditLogger $audit): JsonResponse
    {
        $email = Str::lower($request->string('email')->trim()->toString());
        $user = User::query()->with('status')->where('email', $email)->first();

        if (! $user || ! Hash::check($request->string('password')->toString(), $user->password)) {
            $this->recordLoginActivity(null, $email, false, 'invalid_credentials', $request);
            $audit->record(null, 'Authentication', null, 'auth.login_failed', null, null, null, [
                'email' => $email,
                'reason' => 'invalid_credentials',
            ], $request->ip());

            return response()->json([
                'message' => 'The provided credentials are invalid.',
            ], 401);
        }

        if (! $user->status || ! $user->status->is_active || $user->status->code !== 'active') {
            $this->recordLoginActivity($user->id, $email, false, 'account_not_active', $request);
            $audit->record($user->id, 'Authentication', $user->id, 'auth.login_failed', null, null, null, [
                'reason' => 'account_not_active',
            ], $request->ip());

            return response()->json([
                'message' => 'This account is not eligible to authenticate.',
            ], 403);
        }

        $user->forceFill(['last_login_at' => now()])->save();
        $this->recordLoginActivity($user->id, $email, true, null, $request);
        $audit->record($user->id, 'Authentication', $user->id, 'auth.login_success', null, null, null, null, $request->ip());

        $token = $user->createToken('api')->plainTextToken;

        return response()->json([
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => (new UserResource($user->load(['status', 'roles'])))->resolve($request),
            ],
        ]);
    }

    public function logout(Request $request, AuditLogger $audit): JsonResponse
    {
        $user = $request->user();
        $token = $user?->currentAccessToken();

        if ($token instanceof PersonalAccessToken) {
            $token->delete();
        }
        $audit->record($user?->id, 'Authentication', $user?->id, 'auth.logout', null, null, null, null, $request->ip());

        return response()->json([
            'message' => 'Successfully logged out.',
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load(['status', 'roles']);

        return response()->json([
            'data' => (new UserResource($user))->resolve($request),
        ]);
    }

    public function changePassword(ChangePasswordRequest $request, AuditLogger $audit): JsonResponse
    {
        $user = $request->user();

        if (! Hash::check($request->string('current_password')->toString(), $user->password)) {
            return response()->json([
                'message' => 'The current password is incorrect.',
            ], 422);
        }

        $user->forceFill([
            'password' => Hash::make($request->string('password')->toString()),
        ])->save();

        $user->tokens()->delete();
        $token = $user->createToken('api')->plainTextToken;
        $audit->record($user->id, 'Authentication', $user->id, 'auth.password_changed', null, null, null, null, $request->ip());

        return response()->json([
            'message' => 'Password changed successfully.',
            'data' => [
                'access_token' => $token,
                'token_type' => 'Bearer',
            ],
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        Password::sendResetLink([
            'email' => Str::lower($request->string('email')->trim()->toString()),
        ]);

        return response()->json([
            'message' => 'If the account exists, password reset instructions have been sent.',
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request, AuditLogger $audit): JsonResponse
    {
        $resetUserId = null;
        $status = Password::reset(
            [
                'email' => Str::lower($request->string('email')->trim()->toString()),
                'password' => $request->string('password')->toString(),
                'password_confirmation' => $request->string('password_confirmation')->toString(),
                'token' => $request->string('token')->toString(),
            ],
            function (User $user, string $password) use (&$resetUserId): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                ])->save();

                $user->tokens()->delete();
                $resetUserId = $user->id;
            },
        );

        if ($status !== Password::PasswordReset) {
            return response()->json([
                'message' => 'The password reset request is invalid or has expired.',
            ], 422);
        }

        $audit->record($resetUserId, 'Authentication', $resetUserId, 'auth.password_reset', null, null, null, null, $request->ip());

        return response()->json([
            'message' => 'Password reset successfully.',
        ]);
    }

    private function recordLoginActivity(
        ?string $userId,
        string $email,
        bool $successful,
        ?string $failureReason,
        Request $request,
    ): void {
        LoginActivity::query()->create([
            'user_id' => $userId,
            'email' => $email,
            'successful' => $successful,
            'failure_reason' => $failureReason,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'session_id' => null,
            'occurred_at' => now(),
            'created_at' => now(),
        ]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Modules\Identity\Models\UserStatus;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_login_creates_bearer_token_for_active_user(): void
    {
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['access_token', 'token_type', 'user' => ['id', 'name', 'email']],
            ]);
        $this->assertDatabaseHas('login_activity', [
            'user_id' => $user->id,
            'successful' => true,
        ]);
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        $response = $this->postJson('/api/v1/auth/login', [
            'email' => 'missing@example.com',
            'password' => 'incorrect-password',
        ]);

        $response->assertUnauthorized();
        $this->assertDatabaseHas('login_activity', [
            'email' => 'missing@example.com',
            'successful' => false,
            'failure_reason' => 'invalid_credentials',
        ]);
    }

    public function test_login_rejects_inactive_user(): void
    {
        $inactive = UserStatus::query()->firstOrCreate(
            ['code' => 'inactive'],
            [
                'name_en' => 'Inactive',
                'name_ne' => 'निष्क्रिय',
                'is_active' => false,
            ],
        );
        $user = User::factory()->create(['status_id' => $inactive->id]);

        $response = $this->postJson('/api/v1/auth/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseHas('login_activity', [
            'user_id' => $user->id,
            'successful' => false,
            'failure_reason' => 'account_not_active',
        ]);
    }

    public function test_logout_revokes_current_bearer_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('api');

        $response = $this->withToken($token->plainTextToken)
            ->postJson('/api/v1/auth/logout');

        $response->assertOk()
            ->assertJsonPath('message', 'Successfully logged out.');
        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $token->accessToken->id,
        ]);
    }

    public function test_change_password_revokes_existing_tokens(): void
    {
        $user = User::factory()->create();
        $oldToken = $user->createToken('old');

        $response = $this->withToken($oldToken->plainTextToken)
            ->postJson('/api/v1/auth/change-password', [
                'current_password' => 'password',
                'password' => 'A-new-secure-password-123!',
                'password_confirmation' => 'A-new-secure-password-123!',
            ]);

        $response->assertOk()
            ->assertJsonStructure([
                'data' => ['access_token', 'token_type'],
            ]);
        $this->assertTrue(Hash::check(
            'A-new-secure-password-123!',
            $user->fresh()->password,
        ));
        $this->assertSame(1, $user->tokens()->count());
    }

    public function test_forgot_password_returns_non_disclosing_success(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $response = $this->postJson('/api/v1/auth/forgot-password', [
            'email' => $user->email,
        ]);

        $response->assertOk();
        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_reset_password_accepts_valid_token(): void
    {
        $user = User::factory()->create();
        $token = Password::broker()->createToken($user);

        $response = $this->postJson('/api/v1/auth/reset-password', [
            'email' => $user->email,
            'token' => $token,
            'password' => 'A-reset-secure-password-123!',
            'password_confirmation' => 'A-reset-secure-password-123!',
        ]);

        $response->assertOk();
        $this->assertTrue(Hash::check(
            'A-reset-secure-password-123!',
            $user->fresh()->password,
        ));
    }

    public function test_current_user_requires_a_bearer_token(): void
    {
        $response = $this->getJson('/api/v1/auth/me');

        $response->assertUnauthorized();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        for ($attempt = 0; $attempt < 6; $attempt++) {
            $response = $this->postJson('/api/v1/auth/login', [
                'email' => 'rate-limit@example.com',
                'password' => 'incorrect-password',
            ]);
        }

        $response->assertTooManyRequests();
    }
}

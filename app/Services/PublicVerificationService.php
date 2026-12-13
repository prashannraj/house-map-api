<?php

namespace App\Services;

use App\Models\Modules\PublicVerification\Models\PublicVerificationToken;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicVerificationService
{
    public function verify(string $rawToken, ?string $ipAddress = null): ?array
    {
        $hash = hash('sha256', $rawToken);

        $token = PublicVerificationToken::query()
            ->where('token_hash', $hash)
            ->where(function ($query): void {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->whereNull('revoked_at')
            ->with('allowlist')
            ->first();

        if (! $token) {
            return null;
        }

        DB::table('public_verification_access_logs')->insert([
            'id' => (string) Str::uuid7(),
            'token_id' => $token->id,
            'subject_type' => $token->subject_type,
            'subject_id' => $token->subject_id,
            'outcome' => 'verified',
            'ip_address' => $ipAddress,
            'accessed_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return [
            'subject_type' => $token->subject_type,
            'allowed_fields' => $token->allowlist->allowed_fields,
        ];
    }
}

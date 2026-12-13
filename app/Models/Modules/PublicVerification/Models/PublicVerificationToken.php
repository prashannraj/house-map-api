<?php

namespace App\Models\Modules\PublicVerification\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicVerificationToken extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'expires_at' => 'datetime',
            'revoked_at' => 'datetime',
        ];
    }

    public function allowlist(): BelongsTo
    {
        return $this->belongsTo(PublicVerificationAllowlist::class, 'allowlist_id');
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(PublicVerificationAccessLog::class, 'token_id');
    }
}

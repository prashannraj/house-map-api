<?php

namespace App\Models\Modules\PublicVerification\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicVerificationAllowlist extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'allowed_fields' => 'array',
            'effective_from' => 'datetime',
            'effective_to' => 'datetime',
        ];
    }

    public function tokens(): HasMany
    {
        return $this->hasMany(PublicVerificationToken::class, 'allowlist_id');
    }
}

<?php

namespace App\Models\Modules\PublicVerification\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicVerificationAccessLog extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['accessed_at' => 'datetime'];
    }

    public function token(): BelongsTo
    {
        return $this->belongsTo(PublicVerificationToken::class);
    }
}

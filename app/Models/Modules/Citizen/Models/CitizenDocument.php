<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenDocument extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }
}

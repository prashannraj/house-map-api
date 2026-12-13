<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenUserMapping extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'mapped_at' => 'datetime',
            'unmapped_at' => 'datetime',
        ];
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mappedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mapped_by');
    }
}

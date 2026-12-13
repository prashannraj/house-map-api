<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitApplicationReference extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'observed_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }
}

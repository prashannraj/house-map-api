<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenAddress extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}

<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyAddress extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}

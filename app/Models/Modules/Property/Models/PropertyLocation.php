<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyLocation extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['metadata' => 'array'];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}

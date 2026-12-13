<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyHistoricalRecord extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'effective_at' => 'datetime',
            'snapshot' => 'array',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}

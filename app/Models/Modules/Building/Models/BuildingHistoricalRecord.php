<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingHistoricalRecord extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'effective_at' => 'datetime',
            'snapshot' => 'array',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}

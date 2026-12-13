<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingConstructionInformation extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'data' => 'array',
            'effective_at' => 'datetime',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}

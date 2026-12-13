<?php

namespace App\Models\Modules\GIS\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Building\Models\Building;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingSpatialReference extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'is_current' => 'boolean',
            'effective_from' => 'date',
            'effective_to' => 'date',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function spatialFeature(): BelongsTo
    {
        return $this->belongsTo(SpatialFeature::class);
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(GisDataset::class);
    }
}

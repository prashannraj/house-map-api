<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Property\Models\Property;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingPropertyRelationship extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_primary' => 'boolean',
            'is_current' => 'boolean',
        ];
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}

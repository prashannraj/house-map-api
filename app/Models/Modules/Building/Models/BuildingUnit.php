<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingUnit extends BaseUuidModel
{
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }

    public function floor(): BelongsTo
    {
        return $this->belongsTo(BuildingFloor::class, 'floor_id');
    }

    public function usageType(): BelongsTo
    {
        return $this->belongsTo(BuildingUsageType::class, 'usage_type_id');
    }
}

<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuildingStructure extends BaseUuidModel
{
    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}

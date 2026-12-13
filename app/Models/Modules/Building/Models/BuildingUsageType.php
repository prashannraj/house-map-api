<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuildingUsageType extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class, 'usage_type_id');
    }

    public function units(): HasMany
    {
        return $this->hasMany(BuildingUnit::class, 'usage_type_id');
    }
}

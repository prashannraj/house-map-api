<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BuildingClassification extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function buildings(): HasMany
    {
        return $this->hasMany(Building::class, 'classification_id');
    }
}

<?php

namespace App\Models\Modules\Workflow\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InspectionType extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(Inspection::class, 'inspection_type_id');
    }
}

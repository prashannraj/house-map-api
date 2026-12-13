<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PermitType extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function applications(): HasMany
    {
        return $this->hasMany(BuildingPermitApplication::class, 'permit_type_id');
    }
}

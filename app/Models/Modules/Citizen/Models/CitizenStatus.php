<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CitizenStatus extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function citizens(): HasMany
    {
        return $this->hasMany(Citizen::class, 'status_id');
    }
}

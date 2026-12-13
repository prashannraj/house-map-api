<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ArchiveCategory extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function archives(): HasMany
    {
        return $this->hasMany(HouseMapArchive::class, 'category_id');
    }
}

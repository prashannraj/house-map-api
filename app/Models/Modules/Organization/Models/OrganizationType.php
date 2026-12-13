<?php

namespace App\Models\Modules\Organization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OrganizationType extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'name_en', 'name_ne', 'sort_order'];

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }
}

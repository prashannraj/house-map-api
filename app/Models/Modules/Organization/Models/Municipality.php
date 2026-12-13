<?php

namespace App\Models\Modules\Organization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Municipality extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['code', 'name_en', 'name_ne', 'status'];

    public function organizations(): HasMany
    {
        return $this->hasMany(Organization::class);
    }

    public function wards(): HasMany
    {
        return $this->hasMany(Ward::class);
    }
}

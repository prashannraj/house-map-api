<?php

namespace App\Models\Modules\Organization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Organization extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['municipality_id', 'organization_type_id', 'code', 'name_en', 'name_ne', 'description', 'status', 'established_on'];

    protected function casts(): array
    {
        return ['established_on' => 'date'];
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function organizationType(): BelongsTo
    {
        return $this->belongsTo(OrganizationType::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(OrganizationAddress::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(OrganizationContact::class);
    }

    public function configurations(): HasMany
    {
        return $this->hasMany(OrganizationConfiguration::class);
    }

    public function hierarchyRelations(): HasMany
    {
        return $this->hasMany(OrganizationHierarchy::class);
    }

    public function childHierarchyRelations(): HasMany
    {
        return $this->hasMany(OrganizationHierarchy::class, 'parent_organization_id');
    }
}

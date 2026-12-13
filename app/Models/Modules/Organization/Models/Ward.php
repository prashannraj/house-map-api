<?php

namespace App\Models\Modules\Organization\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ward extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['municipality_id', 'ward_number', 'code', 'name_en', 'name_ne', 'status'];

    protected function casts(): array
    {
        return ['ward_number' => 'integer'];
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function organizationAddresses(): HasMany
    {
        return $this->hasMany(OrganizationAddress::class);
    }

    public function userOrganizationAssignments(): HasMany
    {
        return $this->hasMany(UserOrganizationAssignment::class);
    }

    public function userWardAssignments(): HasMany
    {
        return $this->hasMany(UserWardAssignment::class);
    }
}

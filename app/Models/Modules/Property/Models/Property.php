<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Building\Models\BuildingPropertyRelationship;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Property extends BaseUuidModel
{
    use SoftDeletes;

    public function addresses(): HasMany
    {
        return $this->hasMany(PropertyAddress::class);
    }

    public function locations(): HasMany
    {
        return $this->hasMany(PropertyLocation::class);
    }

    public function registrationReferences(): HasMany
    {
        return $this->hasMany(PropertyRegistrationReference::class);
    }

    public function historicalRecords(): HasMany
    {
        return $this->hasMany(PropertyHistoricalRecord::class);
    }

    public function ownerRelationships(): HasMany
    {
        return $this->hasMany(PropertyOwnerRelationship::class);
    }

    public function parcelRelationships(): HasMany
    {
        return $this->hasMany(PropertyParcelRelationship::class);
    }

    public function buildingRelationships(): HasMany
    {
        return $this->hasMany(BuildingPropertyRelationship::class);
    }
}

<?php

namespace App\Models\Modules\Building\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Building extends BaseUuidModel
{
    use SoftDeletes;

    public function propertyRelationships(): HasMany
    {
        return $this->hasMany(BuildingPropertyRelationship::class);
    }

    public function structures(): HasMany
    {
        return $this->hasMany(BuildingStructure::class);
    }

    public function floors(): HasMany
    {
        return $this->hasMany(BuildingFloor::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(BuildingUnit::class);
    }

    public function constructionInformation(): HasMany
    {
        return $this->hasMany(BuildingConstructionInformation::class);
    }

    public function historicalRecords(): HasMany
    {
        return $this->hasMany(BuildingHistoricalRecord::class);
    }
}

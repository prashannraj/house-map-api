<?php

namespace App\Models\Modules\GIS\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SpatialReferenceSystemMetadata extends BaseUuidModel
{
    public function datasets(): HasMany
    {
        return $this->hasMany(GisDataset::class, 'source_crs_id');
    }

    public function spatialFeatures(): HasMany
    {
        return $this->hasMany(SpatialFeature::class, 'source_crs_id');
    }
}

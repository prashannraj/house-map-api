<?php

namespace App\Models\Modules\GIS\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GisDataset extends BaseUuidModel
{
    public function sourceCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'source_crs_id');
    }

    public function targetCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'target_crs_id');
    }

    public function importHistories(): HasMany
    {
        return $this->hasMany(GisImportHistory::class, 'dataset_id');
    }

    public function spatialFeatures(): HasMany
    {
        return $this->hasMany(SpatialFeature::class, 'dataset_id');
    }
}

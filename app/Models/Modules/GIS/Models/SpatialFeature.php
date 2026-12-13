<?php

namespace App\Models\Modules\GIS\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpatialFeature extends BaseUuidModel
{
    public function sourceCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'source_crs_id');
    }

    public function targetCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'target_crs_id');
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(GisDataset::class, 'dataset_id');
    }
}

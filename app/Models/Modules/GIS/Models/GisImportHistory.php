<?php

namespace App\Models\Modules\GIS\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GisImportHistory extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'imported_count' => 'integer',
            'rejected_count' => 'integer',
            'errors' => 'array',
        ];
    }

    public function dataset(): BelongsTo
    {
        return $this->belongsTo(GisDataset::class);
    }

    public function sourceCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'source_crs_id');
    }

    public function targetCrs(): BelongsTo
    {
        return $this->belongsTo(SpatialReferenceSystemMetadata::class, 'target_crs_id');
    }
}

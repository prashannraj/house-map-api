<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Building\Models\Building;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchiveBuildingRelationship extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_current' => 'boolean',
        ];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(HouseMapArchive::class, 'archive_id');
    }

    public function building(): BelongsTo
    {
        return $this->belongsTo(Building::class);
    }
}

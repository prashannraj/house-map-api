<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Property\Models\Property;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchivePropertyRelationship extends BaseUuidModel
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

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }
}

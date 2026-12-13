<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchiveMetadata extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(HouseMapArchive::class, 'archive_id');
    }
}

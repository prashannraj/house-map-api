<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchiveVersion extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(HouseMapArchive::class, 'archive_id');
    }
}

<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ArchiveRegistration extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(HouseMapArchive::class, 'archive_id');
    }

    public function registeredBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}

<?php

namespace App\Models\Modules\Digitization\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Archive\Models\ArchiveVersion;
use App\Models\Modules\Archive\Models\HouseMapArchive;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DigitizationJob extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(DigitizationBatch::class, 'batch_id');
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(HouseMapArchive::class);
    }

    public function archiveVersion(): BelongsTo
    {
        return $this->belongsTo(ArchiveVersion::class);
    }

    public function sourceMappings(): HasMany
    {
        return $this->hasMany(DigitizationSourceMapping::class, 'job_id');
    }

    public function errors(): HasMany
    {
        return $this->hasMany(DigitizationError::class, 'job_id');
    }
}

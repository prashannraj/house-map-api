<?php

namespace App\Models\Modules\OCR\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Document\Models\DocumentVersion;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OcrJob extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function documentVersion(): BelongsTo
    {
        return $this->belongsTo(DocumentVersion::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(OcrResult::class);
    }
}

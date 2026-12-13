<?php

namespace App\Models\Modules\OCR\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OcrResult extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'raw_payload' => 'array',
            'normalized_payload' => 'array',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(OcrJob::class, 'ocr_job_id');
    }

    public function extractedFields(): HasMany
    {
        return $this->hasMany(OcrExtractedField::class);
    }

    public function humanReviews(): HasMany
    {
        return $this->hasMany(OcrHumanReview::class);
    }
}

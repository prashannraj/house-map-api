<?php

namespace App\Models\Modules\OCR\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OcrExtractedField extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'confidence' => 'decimal:4',
            'bbox' => 'array',
            'is_canonical' => 'boolean',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(OcrResult::class, 'ocr_result_id');
    }
}

<?php

namespace App\Models\Modules\OCR\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OcrHumanReview extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'corrections' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(OcrResult::class, 'ocr_result_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_user_id');
    }
}

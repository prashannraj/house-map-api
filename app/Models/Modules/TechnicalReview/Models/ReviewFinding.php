<?php

namespace App\Models\Modules\TechnicalReview\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewFinding extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['recorded_at' => 'datetime'];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(TechnicalReview::class, 'review_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}

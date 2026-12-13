<?php

namespace App\Models\Modules\Digitization\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitizationError extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'payload' => 'array',
            'occurred_at' => 'datetime',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(DigitizationJob::class, 'job_id');
    }
}

<?php

namespace App\Models\Modules\Digitization\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DigitizationSourceMapping extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'mapped_at' => 'datetime',
            'confidence' => 'decimal:4',
        ];
    }

    public function job(): BelongsTo
    {
        return $this->belongsTo(DigitizationJob::class, 'job_id');
    }
}

<?php

namespace App\Models\Modules\Digitization\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DigitizationBatch extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function jobs(): HasMany
    {
        return $this->hasMany(DigitizationJob::class, 'batch_id');
    }
}

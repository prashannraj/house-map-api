<?php

namespace App\Models\Modules\Integration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationSyncRun extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'imported_count' => 'integer',
            'rejected_count' => 'integer',
            'error_summary' => 'array',
        ];
    }

    public function externalSystem(): BelongsTo
    {
        return $this->belongsTo(ExternalSystem::class);
    }
}

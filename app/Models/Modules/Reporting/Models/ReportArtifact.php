<?php

namespace App\Models\Modules\Reporting\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportArtifact extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'row_count' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function reportRun(): BelongsTo
    {
        return $this->belongsTo(ReportRun::class);
    }
}

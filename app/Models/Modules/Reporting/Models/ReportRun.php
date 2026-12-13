<?php

namespace App\Models\Modules\Reporting\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportRun extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'parameters' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function definition(): BelongsTo
    {
        return $this->belongsTo(ReportDefinition::class, 'report_definition_id');
    }

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by_user_id');
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function artifacts(): HasMany
    {
        return $this->hasMany(ReportArtifact::class);
    }
}

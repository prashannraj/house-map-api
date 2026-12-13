<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuildingPermitApplication extends BaseUuidModel
{
    use SoftDeletes;

    public function type(): BelongsTo
    {
        return $this->belongsTo(PermitType::class, 'permit_type_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(PermitStatus::class, 'status_id');
    }

    public function applicantRelationships(): HasMany
    {
        return $this->hasMany(PermitApplicantRelationship::class, 'permit_application_id');
    }

    public function submissionHistories(): HasMany
    {
        return $this->hasMany(PermitSubmissionHistory::class, 'permit_application_id');
    }

    public function decisions(): HasMany
    {
        return $this->hasMany(PermitDecision::class, 'permit_application_id');
    }
}

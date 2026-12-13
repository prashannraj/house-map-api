<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitSubmissionHistory extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'source_metadata' => 'array',
        ];
    }

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }

    public function submittedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by_user_id');
    }
}

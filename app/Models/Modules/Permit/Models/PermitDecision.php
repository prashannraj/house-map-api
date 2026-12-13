<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitDecision extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['decided_at' => 'datetime'];
    }

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(PermitStatus::class, 'decision_status_id');
    }

    public function decidedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'decided_by_user_id');
    }
}

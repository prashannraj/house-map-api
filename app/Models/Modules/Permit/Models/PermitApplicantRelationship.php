<?php

namespace App\Models\Modules\Permit\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Citizen\Models\Citizen;
use App\Models\Modules\Property\Models\LegalEntity;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermitApplicantRelationship extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'effective_from' => 'datetime',
            'effective_to' => 'datetime',
        ];
    }

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function legalEntity(): BelongsTo
    {
        return $this->belongsTo(LegalEntity::class);
    }
}

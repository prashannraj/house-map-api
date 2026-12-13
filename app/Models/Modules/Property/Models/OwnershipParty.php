<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Citizen\Models\Citizen;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class OwnershipParty extends BaseUuidModel
{
    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }

    public function legalEntity(): BelongsTo
    {
        return $this->belongsTo(LegalEntity::class);
    }

    public function propertyOwnerRelationships(): HasMany
    {
        return $this->hasMany(PropertyOwnerRelationship::class, 'ownership_party_id');
    }
}

<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PropertyOwnerRelationship extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'share_numerator' => 'decimal:10',
            'share_denominator' => 'decimal:10',
            'effective_from' => 'date',
            'effective_to' => 'date',
        ];
    }

    public function property(): BelongsTo
    {
        return $this->belongsTo(Property::class);
    }

    public function ownershipParty(): BelongsTo
    {
        return $this->belongsTo(OwnershipParty::class);
    }
}

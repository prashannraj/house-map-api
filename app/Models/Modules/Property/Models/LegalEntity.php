<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LegalEntity extends BaseUuidModel
{
    use SoftDeletes;

    public function ownershipParties(): HasMany
    {
        return $this->hasMany(OwnershipParty::class);
    }
}

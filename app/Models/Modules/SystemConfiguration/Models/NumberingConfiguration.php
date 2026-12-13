<?php

namespace App\Models\Modules\SystemConfiguration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NumberingConfiguration extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'padding_width' => 'integer',
            'initial_value' => 'integer',
            'is_active' => 'boolean',
            'effective_from' => 'datetime',
            'effective_to' => 'datetime',
        ];
    }

    public function sequences(): HasMany
    {
        return $this->hasMany(ReferenceSequence::class, 'numbering_configuration_id');
    }
}

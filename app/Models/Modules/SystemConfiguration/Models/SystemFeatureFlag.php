<?php

namespace App\Models\Modules\SystemConfiguration\Models;

use App\Models\BaseUuidModel;

class SystemFeatureFlag extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'is_enabled' => 'boolean',
            'effective_from' => 'datetime',
            'effective_to' => 'datetime',
        ];
    }
}

<?php

namespace App\Models\Modules\SystemConfiguration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SystemSetting extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'value' => 'array',
            'is_encrypted' => 'boolean',
        ];
    }

    public function histories(): HasMany
    {
        return $this->hasMany(SystemSettingHistory::class, 'setting_id');
    }
}

<?php

namespace App\Models\Modules\Audit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NotificationTemplate extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(NotificationRecipient::class, 'template_id');
    }
}

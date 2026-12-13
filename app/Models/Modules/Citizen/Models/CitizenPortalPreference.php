<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CitizenPortalPreference extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['notification_preferences' => 'array'];
    }

    public function citizen(): BelongsTo
    {
        return $this->belongsTo(Citizen::class);
    }
}

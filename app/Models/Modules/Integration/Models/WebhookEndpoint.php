<?php

namespace App\Models\Modules\Integration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WebhookEndpoint extends BaseUuidModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'event_codes' => 'array',
            'deleted_at' => 'datetime',
        ];
    }

    public function externalSystem(): BelongsTo
    {
        return $this->belongsTo(ExternalSystem::class);
    }

    public function deliveries(): HasMany
    {
        return $this->hasMany(WebhookDelivery::class, 'endpoint_id');
    }
}

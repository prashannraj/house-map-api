<?php

namespace App\Models\Modules\Integration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ApiClient extends BaseUuidModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['deleted_at' => 'datetime'];
    }

    public function externalSystem(): BelongsTo
    {
        return $this->belongsTo(ExternalSystem::class);
    }

    public function accessLogs(): HasMany
    {
        return $this->hasMany(ApiAccessLog::class);
    }
}

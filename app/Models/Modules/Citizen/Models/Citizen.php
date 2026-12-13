<?php

namespace App\Models\Modules\Citizen\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Citizen extends BaseUuidModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'deleted_at' => 'datetime',
        ];
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(CitizenStatus::class, 'status_id');
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(CitizenAddress::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(CitizenContact::class);
    }

    public function identityReferences(): HasMany
    {
        return $this->hasMany(CitizenIdentityReference::class);
    }

    public function userMapping(): HasOne
    {
        return $this->hasOne(CitizenUserMapping::class);
    }

    public function documents(): HasMany
    {
        return $this->hasMany(CitizenDocument::class);
    }

    public function portalPreference(): HasOne
    {
        return $this->hasOne(CitizenPortalPreference::class);
    }

    public function portalDrafts(): HasMany
    {
        return $this->hasMany(CitizenPortalDraft::class);
    }

    public function portalAccessLogs(): HasMany
    {
        return $this->hasMany(CitizenPortalAccessLog::class);
    }
}

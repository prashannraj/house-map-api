<?php

namespace App\Models\Modules\Property\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\GIS\Models\LandParcelSpatialReference;
use App\Models\Modules\Organization\Models\Municipality;
use App\Models\Modules\Organization\Models\Ward;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class LandParcel extends BaseUuidModel
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['deleted_at' => 'datetime'];
    }

    public function municipality(): BelongsTo
    {
        return $this->belongsTo(Municipality::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }

    public function propertyRelationships(): HasMany
    {
        return $this->hasMany(PropertyParcelRelationship::class);
    }

    public function spatialReferences(): HasMany
    {
        return $this->hasMany(LandParcelSpatialReference::class);
    }
}

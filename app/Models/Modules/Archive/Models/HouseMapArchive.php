<?php

namespace App\Models\Modules\Archive\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Organization\Models\Organization;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class HouseMapArchive extends BaseUuidModel
{
    use SoftDeletes;

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(ArchiveRegistration::class, 'archive_id');
    }

    public function references(): HasMany
    {
        return $this->hasMany(ArchiveReference::class, 'archive_id');
    }

    public function metadata(): HasMany
    {
        return $this->hasMany(ArchiveMetadata::class, 'archive_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(ArchiveVersion::class, 'archive_id');
    }

    public function propertyRelationships(): HasMany
    {
        return $this->hasMany(ArchivePropertyRelationship::class, 'archive_id');
    }

    public function buildingRelationships(): HasMany
    {
        return $this->hasMany(ArchiveBuildingRelationship::class, 'archive_id');
    }
}

<?php

namespace App\Models\Modules\Document\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Document extends BaseUuidModel
{
    use SoftDeletes;

    public function type(): BelongsTo
    {
        return $this->belongsTo(DocumentType::class, 'document_type_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class, 'document_category_id');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DocumentVersion::class);
    }

    public function metadata(): HasMany
    {
        return $this->hasMany(DocumentMetadata::class);
    }

    public function accessPermissions(): HasMany
    {
        return $this->hasMany(DocumentAccessPermission::class);
    }

    public function downloadActivity(): HasMany
    {
        return $this->hasMany(DocumentDownloadActivity::class);
    }
}

<?php

namespace App\Models\Modules\Document\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DocumentVersion extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function storageReference(): HasOne
    {
        return $this->hasOne(DocumentStorageReference::class);
    }

    public function checksums(): HasMany
    {
        return $this->hasMany(DocumentChecksum::class);
    }
}

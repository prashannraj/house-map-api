<?php

namespace App\Models\Modules\Document\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentMetadata extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['value' => 'array'];
    }

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }
}

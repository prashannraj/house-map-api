<?php

namespace App\Models\Modules\SystemConfiguration\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReferenceSequence extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['next_value' => 'integer'];
    }

    public function numberingConfiguration(): BelongsTo
    {
        return $this->belongsTo(NumberingConfiguration::class);
    }
}

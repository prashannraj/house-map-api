<?php

namespace App\Models\Modules\Reporting\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportDefinition extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'parameter_schema' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function runs(): HasMany
    {
        return $this->hasMany(ReportRun::class);
    }
}

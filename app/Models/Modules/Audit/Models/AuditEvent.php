<?php

namespace App\Models\Modules\Audit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AuditEvent extends BaseUuidModel
{
    public function logs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }
}

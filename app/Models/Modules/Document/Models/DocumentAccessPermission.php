<?php

namespace App\Models\Modules\Document\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Identity\Models\Role;
use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DocumentAccessPermission extends BaseUuidModel
{
    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function ward(): BelongsTo
    {
        return $this->belongsTo(Ward::class);
    }
}

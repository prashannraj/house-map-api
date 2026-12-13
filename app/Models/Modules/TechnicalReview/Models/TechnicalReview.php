<?php

namespace App\Models\Modules\TechnicalReview\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Permit\Models\BuildingPermitApplication;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TechnicalReview extends BaseUuidModel
{
    use SoftDeletes;

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(ReviewAssignment::class, 'review_id');
    }

    public function findings(): HasMany
    {
        return $this->hasMany(ReviewFinding::class, 'review_id');
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ReviewComment::class, 'review_id');
    }
}

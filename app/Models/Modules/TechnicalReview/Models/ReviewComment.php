<?php

namespace App\Models\Modules\TechnicalReview\Models;

use App\Models\BaseUuidModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewComment extends BaseUuidModel
{
    public function review(): BelongsTo
    {
        return $this->belongsTo(TechnicalReview::class, 'review_id');
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }
}

<?php

namespace App\Models\Modules\TechnicalReview\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Workflow\Models\WorkflowInstance;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ApprovalDecision extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['decided_at' => 'datetime'];
    }

    public function workflowInstance(): BelongsTo
    {
        return $this->belongsTo(WorkflowInstance::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(ApprovalHistory::class);
    }
}

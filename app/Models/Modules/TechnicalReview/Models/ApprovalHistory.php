<?php

namespace App\Models\Modules\TechnicalReview\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\Workflow\Models\WorkflowInstance;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ApprovalHistory extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
            'metadata' => 'array',
        ];
    }

    public function decision(): BelongsTo
    {
        return $this->belongsTo(ApprovalDecision::class, 'approval_decision_id');
    }

    public function workflowInstance(): BelongsTo
    {
        return $this->belongsTo(WorkflowInstance::class);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }
}

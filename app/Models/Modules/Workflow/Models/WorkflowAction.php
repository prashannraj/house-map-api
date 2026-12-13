<?php

namespace App\Models\Modules\Workflow\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\HumanResource\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WorkflowAction extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['occurred_at' => 'datetime'];
    }

    public function workflowInstance(): BelongsTo
    {
        return $this->belongsTo(WorkflowInstance::class);
    }

    public function stage(): BelongsTo
    {
        return $this->belongsTo(WorkflowStage::class);
    }

    public function actorUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    public function actorEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'actor_employee_id');
    }
}

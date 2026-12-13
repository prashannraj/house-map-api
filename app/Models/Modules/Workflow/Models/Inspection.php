<?php

namespace App\Models\Modules\Workflow\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\HumanResource\Models\Employee;
use App\Models\Modules\Permit\Models\BuildingPermitApplication;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inspection extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function permitApplication(): BelongsTo
    {
        return $this->belongsTo(BuildingPermitApplication::class, 'permit_application_id');
    }

    public function workflowInstance(): BelongsTo
    {
        return $this->belongsTo(WorkflowInstance::class);
    }

    public function inspectionType(): BelongsTo
    {
        return $this->belongsTo(InspectionType::class);
    }

    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_user_id');
    }

    public function assignedEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'assigned_to_employee_id');
    }

    public function reports(): HasMany
    {
        return $this->hasMany(InspectionReport::class);
    }
}

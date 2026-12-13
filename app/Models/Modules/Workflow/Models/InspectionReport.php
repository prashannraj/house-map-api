<?php

namespace App\Models\Modules\Workflow\Models;

use App\Models\BaseUuidModel;
use App\Models\Modules\HumanResource\Models\Employee;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InspectionReport extends BaseUuidModel
{
    protected function casts(): array
    {
        return ['reported_at' => 'datetime'];
    }

    public function inspection(): BelongsTo
    {
        return $this->belongsTo(Inspection::class);
    }

    public function reportedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by_user_id');
    }

    public function reportedByEmployee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reported_by_employee_id');
    }
}

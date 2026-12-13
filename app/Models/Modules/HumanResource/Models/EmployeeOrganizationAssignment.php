<?php

namespace App\Models\Modules\HumanResource\Models;

use App\Models\Modules\Organization\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeOrganizationAssignment extends Model
{
    use HasUuids;

    protected $fillable = ['employee_id', 'organization_id', 'is_primary', 'effective_from', 'effective_to', 'assigned_by'];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean', 'effective_from' => 'date', 'effective_to' => 'date'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}

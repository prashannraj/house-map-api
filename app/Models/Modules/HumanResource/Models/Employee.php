<?php

namespace App\Models\Modules\HumanResource\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['employee_number', 'status_id', 'designation_id', 'full_name_en', 'full_name_ne', 'gender', 'date_of_birth', 'hire_date', 'termination_date'];

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
            'hire_date' => 'date',
            'termination_date' => 'date',
        ];
    }

    public function status(): BelongsTo
    {
        return $this->belongsTo(EmployeeStatus::class, 'status_id');
    }

    public function designation(): BelongsTo
    {
        return $this->belongsTo(EmployeeDesignation::class, 'designation_id');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(EmployeeStatusHistory::class);
    }

    public function departmentAssignments(): HasMany
    {
        return $this->hasMany(EmployeeDepartmentAssignment::class);
    }

    public function organizationAssignments(): HasMany
    {
        return $this->hasMany(EmployeeOrganizationAssignment::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(EmployeeContact::class);
    }

    public function userAccountMapping(): HasOne
    {
        return $this->hasOne(EmployeeUserAccountMapping::class);
    }
}

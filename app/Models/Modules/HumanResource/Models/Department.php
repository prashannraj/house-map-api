<?php

namespace App\Models\Modules\HumanResource\Models;

use App\Models\Modules\Organization\Models\Organization;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasUuids, SoftDeletes;

    protected $fillable = ['organization_id', 'code', 'name_en', 'name_ne', 'description', 'status'];

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function hierarchyRelations(): HasMany
    {
        return $this->hasMany(DepartmentHierarchy::class);
    }

    public function employeeAssignments(): HasMany
    {
        return $this->hasMany(EmployeeDepartmentAssignment::class);
    }
}

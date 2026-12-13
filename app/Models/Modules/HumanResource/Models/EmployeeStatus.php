<?php

namespace App\Models\Modules\HumanResource\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmployeeStatus extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'name_en', 'name_ne', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class, 'status_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(EmployeeStatusHistory::class, 'status_id');
    }
}

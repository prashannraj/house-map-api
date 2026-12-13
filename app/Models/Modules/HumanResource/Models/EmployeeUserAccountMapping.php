<?php

namespace App\Models\Modules\HumanResource\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeUserAccountMapping extends Model
{
    use HasUuids;

    protected $fillable = ['employee_id', 'user_id', 'mapped_at', 'unmapped_at', 'mapped_by'];

    protected function casts(): array
    {
        return ['mapped_at' => 'datetime', 'unmapped_at' => 'datetime'];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function mappedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mapped_by');
    }
}

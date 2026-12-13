<?php

namespace App\Models\Modules\Identity\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UserStatus extends Model
{
    use HasUuids;

    protected $fillable = ['code', 'name_en', 'name_ne', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'status_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(UserStatusHistory::class, 'status_id');
    }
}

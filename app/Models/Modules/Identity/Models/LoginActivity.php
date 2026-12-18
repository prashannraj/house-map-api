<?php

namespace App\Models\Modules\Identity\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoginActivity extends Model
{
    use HasUuids;

    protected $table = 'login_activity';

    public $timestamps = false;

    protected $fillable = ['user_id', 'email', 'successful', 'failure_reason', 'ip_address', 'user_agent', 'session_id', 'occurred_at', 'created_at'];

    protected function casts(): array
    {
        return [
            'successful' => 'boolean',
            'occurred_at' => 'datetime',
            'created_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

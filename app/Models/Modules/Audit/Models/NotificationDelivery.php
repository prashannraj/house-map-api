<?php

namespace App\Models\Modules\Audit\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotificationDelivery extends BaseUuidModel
{
    protected function casts(): array
    {
        return [
            'attempt_count' => 'integer',
            'attempted_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function recipient(): BelongsTo
    {
        return $this->belongsTo(NotificationRecipient::class, 'recipient_id');
    }
}

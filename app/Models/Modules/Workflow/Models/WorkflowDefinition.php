<?php

namespace App\Models\Modules\Workflow\Models;

use App\Models\BaseUuidModel;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkflowDefinition extends BaseUuidModel
{
    public function stages(): HasMany
    {
        return $this->hasMany(WorkflowStage::class);
    }

    public function transitions(): HasMany
    {
        return $this->hasMany(WorkflowTransition::class);
    }

    public function instances(): HasMany
    {
        return $this->hasMany(WorkflowInstance::class);
    }
}

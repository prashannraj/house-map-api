<?php

namespace App\Policies;

use App\Models\Modules\Citizen\Models\Citizen;
use App\Models\User;

class CitizenPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Citizen $citizen): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Citizen $citizen): bool
    {
        return true;
    }

    public function delete(User $user, Citizen $citizen): bool
    {
        return true;
    }
}

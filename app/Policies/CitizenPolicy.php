<?php

namespace App\Policies;

use App\Models\Modules\Citizen\Models\Citizen;
use App\Models\User;
use App\Services\AuthorizationScope;

class CitizenPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('citizens.view');
    }

    public function view(User $user, Citizen $citizen): bool
    {
        $scope = app(AuthorizationScope::class);
        $query = Citizen::query()->whereKey($citizen->getKey());
        $scope->scopeCitizen($query, $user);

        return $query->exists() && $user->can('citizens.view');
    }

    public function create(User $user): bool
    {
        return $user->can('citizens.create');
    }

    public function update(User $user, Citizen $citizen): bool
    {
        return $this->view($user, $citizen) && $user->can('citizens.update');
    }

    public function delete(User $user, Citizen $citizen): bool
    {
        return false;
    }
}

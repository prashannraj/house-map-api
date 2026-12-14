<?php

namespace App\Policies;

use App\Models\Modules\Property\Models\Property;
use App\Models\User;
use App\Services\AuthorizationScope;

class PropertyPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('properties.view');
    }

    public function view(User $user, Property $property): bool
    {
        $scope = app(AuthorizationScope::class);
        $query = Property::query()->whereKey($property->getKey());
        $scope->scopeProperty($query, $user);

        return $query->exists() && $user->can('properties.view');
    }

    public function create(User $user): bool
    {
        return $user->can('properties.create');
    }

    public function update(User $user, Property $property): bool
    {
        return $this->view($user, $property) && $user->can('properties.update');
    }

    public function delete(User $user, Property $property): bool
    {
        return false;
    }
}

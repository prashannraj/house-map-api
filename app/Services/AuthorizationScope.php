<?php

namespace App\Services;

use App\Models\Modules\Organization\Models\Organization;
use App\Models\Modules\Organization\Models\UserOrganizationAssignment;
use App\Models\Modules\Organization\Models\UserWardAssignment;
use App\Models\Modules\Organization\Models\Ward;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class AuthorizationScope
{
    public function canManageIdentity(User $user): bool
    {
        return $user->hasAnyRole(['Super Admin', 'Municipal Administrator'])
            || $user->canAny(['users.activate', 'users.suspend', 'roles.assign', 'permissions.assign']);
    }

    public function canManageUser(User $actor, User $target): bool
    {
        if (! $this->canManageIdentity($actor)) {
            return false;
        }

        if ($actor->hasRole('Super Admin')) {
            return $actor->id !== $target->id;
        }

        if ($actor->hasRole('Municipal Administrator')) {
            if ($actor->id === $target->id) {
                return false;
            }

            $actorMunicipalities = $this->assignedMunicipalityIds($actor);
            $targetMunicipalities = $this->assignedMunicipalityIds($target);

            return $actorMunicipalities !== []
                && array_intersect($actorMunicipalities, $targetMunicipalities) !== [];
        }

        return false;
    }

    public function canManageMunicipality(User $user, ?string $municipalityId = null): bool
    {
        if ($user->hasRole('Super Admin') && $municipalityId !== null) {
            return in_array($municipalityId, $this->assignedMunicipalityIds($user), true);
        }

        if ($user->hasRole('Municipal Administrator')) {
            return $municipalityId === null || in_array($municipalityId, $this->assignedMunicipalityIds($user), true);
        }

        return false;
    }

    public function activeOrganizationIds(User $user): array
    {
        return UserOrganizationAssignment::query()
            ->where('user_id', $user->id)
            ->where('effective_from', '<=', now()->toDateString())
            ->where(function (Builder $query): void {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now()->toDateString());
            })
            ->pluck('organization_id')
            ->unique()
            ->values()
            ->all();
    }

    public function activeWardIds(User $user): array
    {
        return UserWardAssignment::query()
            ->where('user_id', $user->id)
            ->where('effective_from', '<=', now()->toDateString())
            ->where(function (Builder $query): void {
                $query->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', now()->toDateString());
            })
            ->pluck('ward_id')
            ->unique()
            ->values()
            ->all();
    }

    public function assignedMunicipalityIds(User $user): array
    {
        $wardIds = $this->activeWardIds($user);
        $organizationIds = $this->activeOrganizationIds($user);

        $municipalityIds = [];

        if ($wardIds !== []) {
            $municipalityIds = array_merge(
                $municipalityIds,
                Ward::query()
                    ->whereIn('id', $wardIds)
                    ->pluck('municipality_id')
                    ->all(),
            );
        }

        if ($organizationIds !== []) {
            $municipalityIds = array_merge(
                $municipalityIds,
                Organization::query()
                    ->whereIn('id', $organizationIds)
                    ->pluck('municipality_id')
                    ->all(),
            );
        }

        return array_values(array_unique($municipalityIds));
    }

    public function canAccessContext(
        User $user,
        ?string $municipalityId,
        ?string $organizationId = null,
        ?string $wardId = null,
    ): bool {
        if ($municipalityId !== null && ! $this->canAccessMunicipality($user, $municipalityId)) {
            return false;
        }

        if ($organizationId !== null) {
            $organizationMunicipalityId = Organization::query()
                ->whereKey($organizationId)
                ->value('municipality_id');

            if ($organizationMunicipalityId === null
                || ($municipalityId !== null && $organizationMunicipalityId !== $municipalityId)
                || ! $this->canAccessMunicipality($user, $organizationMunicipalityId)) {
                return false;
            }

            if (! $user->hasRole('Municipal Administrator') && ! $user->hasRole('Super Admin')) {
                $organizationIds = $this->activeOrganizationIds($user);
                if ($organizationIds !== [] && ! in_array($organizationId, $organizationIds, true)) {
                    return false;
                }
            }
        }

        if ($wardId !== null) {
            $wardMunicipalityId = Ward::query()
                ->whereKey($wardId)
                ->value('municipality_id');

            if ($wardMunicipalityId === null
                || ($municipalityId !== null && $wardMunicipalityId !== $municipalityId)
                || ! $this->canAccessMunicipality($user, $wardMunicipalityId)) {
                return false;
            }

            if (! $user->hasRole('Municipal Administrator') && ! $user->hasRole('Super Admin')) {
                $wardIds = $this->activeWardIds($user);
                if ($wardIds === [] || ! in_array($wardId, $wardIds, true)) {
                    return false;
                }
            }
        }

        return true;
    }

    public function canAccessMunicipality(User $user, string $municipalityId): bool
    {
        if ($user->hasRole('Municipal Administrator')) {
            return in_array($municipalityId, $this->assignedMunicipalityIds($user), true);
        }

        if ($user->hasRole('Super Admin')) {
            return in_array($municipalityId, $this->assignedMunicipalityIds($user), true);
        }

        $wardMunicipalities = Ward::query()
            ->whereIn('id', $this->activeWardIds($user))
            ->pluck('municipality_id')
            ->all();
        $organizationMunicipalities = Organization::query()
            ->whereIn('id', $this->activeOrganizationIds($user))
            ->pluck('municipality_id')
            ->all();

        return in_array($municipalityId, array_unique(array_merge($wardMunicipalities, $organizationMunicipalities)), true);
    }

    public function scopeProperty(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Municipal Administrator')) {
            return $query->whereIn('municipality_id', $this->assignedMunicipalityIds($user));
        }

        $wardIds = $this->activeWardIds($user);
        if ($wardIds !== []) {
            return $query->whereIn('ward_id', $wardIds);
        }

        $organizationIds = $this->activeOrganizationIds($user);
        if ($organizationIds !== []) {
            return $query->whereIn('organization_id', $organizationIds);
        }

        return $query->whereRaw('1 = 0');
    }

    public function scopeLandParcel(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Municipal Administrator')) {
            return $query->whereIn('municipality_id', $this->assignedMunicipalityIds($user));
        }

        $wardIds = $this->activeWardIds($user);

        return $wardIds === []
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('ward_id', $wardIds);
    }

    public function scopeArchive(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Municipal Administrator')) {
            $municipalityIds = $this->assignedMunicipalityIds($user);

            return $query->whereHas('organization', function (Builder $organizationQuery) use ($municipalityIds): void {
                $organizationQuery->whereIn('municipality_id', $municipalityIds);
            });
        }

        $wardIds = $this->activeWardIds($user);
        if ($wardIds !== []) {
            return $query->whereIn('ward_id', $wardIds);
        }

        $organizationIds = $this->activeOrganizationIds($user);

        return $organizationIds === []
            ? $query->whereRaw('1 = 0')
            : $query->whereIn('organization_id', $organizationIds);
    }

    public function scopeCitizen(Builder $query, User $user): Builder
    {
        $wardIds = $this->activeWardIds($user);
        if ($wardIds === []) {
            return $user->hasRole('Municipal Administrator')
                ? $query
                : $query->whereRaw('1 = 0');
        }

        return $query->whereHas('addresses', function (Builder $addressQuery) use ($wardIds): void {
            $addressQuery->whereIn('ward_id', $wardIds);
        });
    }

    public function scopeBuilding(Builder $query, User $user): Builder
    {
        if ($user->hasRole('Municipal Administrator')) {
            $municipalityIds = $this->assignedMunicipalityIds($user);

            return $query->whereHas('propertyRelationships.property', function (Builder $propertyQuery) use ($municipalityIds): void {
                $propertyQuery->whereIn('municipality_id', $municipalityIds);
            });
        }

        $wardIds = $this->activeWardIds($user);
        if ($wardIds !== []) {
            return $query->whereHas('propertyRelationships.property', function (Builder $propertyQuery) use ($wardIds): void {
                $propertyQuery->whereIn('ward_id', $wardIds);
            });
        }

        return $query->whereRaw('1 = 0');
    }
}

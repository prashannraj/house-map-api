<?php

namespace App\Http\Controllers\Modules\Property\Http;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Property\Http\StorePropertyRequest;
use App\Http\Requests\Modules\Property\Http\UpdatePropertyRequest;
use App\Http\Resources\Modules\Property\Http\PropertyResource;
use App\Models\Modules\Property\Models\Property;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AuthorizationScope $scope): AnonymousResourceCollection
    {
        Gate::authorize('viewAny', Property::class);

        $properties = $scope->scopeProperty(Property::query()->with(['municipality', 'organization', 'ward']), $request->user())->paginate(25);

        return PropertyResource::collection($properties);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePropertyRequest $request): PropertyResource
    {
        $scope = app(AuthorizationScope::class);
        abort_unless($scope->canAccessContext(
            $request->user(),
            $request->string('municipality_id')->toString(),
            $request->string('organization_id')->toString(),
            $request->filled('ward_id') ? $request->string('ward_id')->toString() : null,
        ), 403);

        $property = Property::create($request->validated());

        return PropertyResource::make($property->load(['municipality', 'organization', 'ward']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property): PropertyResource
    {
        Gate::authorize('view', $property);

        return PropertyResource::make($property->load(['municipality', 'organization', 'ward', 'addresses', 'ownerRelationships', 'parcelRelationships']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePropertyRequest $request, Property $property): PropertyResource
    {
        Gate::authorize('update', $property);
        $property->update($request->validated());

        return PropertyResource::make($property->fresh(['municipality', 'organization', 'ward']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property): JsonResponse
    {
        $property->delete();

        return response()->json(['deleted' => true]);
    }
}

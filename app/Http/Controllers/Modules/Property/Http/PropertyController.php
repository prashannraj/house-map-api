<?php

namespace App\Http\Controllers\Modules\Property\Http;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Property\Http\StorePropertyRequest;
use App\Http\Requests\Modules\Property\Http\UpdatePropertyRequest;
use App\Http\Resources\Modules\Property\Http\PropertyResource;
use App\Models\Modules\Property\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PropertyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): AnonymousResourceCollection
    {
        $properties = Property::query()->with(['municipality', 'organization', 'ward'])->paginate(25);

        return PropertyResource::collection($properties);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StorePropertyRequest $request): PropertyResource
    {
        $property = Property::create($request->validated());

        return PropertyResource::make($property->load(['municipality', 'organization', 'ward']));
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property): PropertyResource
    {
        return PropertyResource::make($property->load(['municipality', 'organization', 'ward', 'addresses', 'ownerRelationships', 'parcelRelationships']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatePropertyRequest $request, Property $property): PropertyResource
    {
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

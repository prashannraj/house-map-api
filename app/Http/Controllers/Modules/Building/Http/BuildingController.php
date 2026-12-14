<?php

namespace App\Http\Controllers\Modules\Building\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Building\Models\Building;
use App\Services\AuthorizationScope;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AuthorizationScope $scope)
    {
        $query = $scope->scopeBuilding(Building::query()->with(['propertyRelationships', 'floors', 'units']), $request->user());

        return response()->json($query->paginate(25));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $building = Building::create($request->validate([
            'usage_type_id' => ['nullable', 'uuid', 'exists:building_usage_types,id'],
            'classification_id' => ['nullable', 'uuid', 'exists:building_classifications,id'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ]));

        return response()->json($building, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Building $building)
    {
        $scope = app(AuthorizationScope::class);
        $query = $scope->scopeBuilding(Building::query()->whereKey($building->getKey()), request()->user());
        abort_unless($query->exists(), 404);

        return response()->json($building->load(['propertyRelationships', 'floors', 'units', 'historicalRecords']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Building $building)
    {
        $building->update($request->validate([
            'usage_type_id' => ['sometimes', 'nullable', 'uuid', 'exists:building_usage_types,id'],
            'classification_id' => ['sometimes', 'nullable', 'uuid', 'exists:building_classifications,id'],
            'reference_number' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ]));

        return response()->json($building);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Building $building)
    {
        $building->delete();

        return response()->json(['deleted' => true]);
    }
}

<?php

namespace App\Http\Controllers\Modules\Property\Http;

use App\Http\Controllers\Controller;
use App\Http\Resources\Modules\Property\Http\LandParcelResource;
use App\Models\Modules\Property\Models\LandParcel;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LandParcelController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, AuthorizationScope $scope): AnonymousResourceCollection
    {
        $query = $scope->scopeLandParcel(LandParcel::query()->with(['municipality', 'ward']), $request->user());

        return LandParcelResource::collection(
            $query->paginate(25)
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): LandParcelResource
    {
        $validated = $request->validate([
            'municipality_id' => ['required', 'uuid', 'exists:municipalities,id'],
            'ward_id' => ['nullable', 'uuid', 'exists:wards,id'],
            'reference_number' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ]);
        $parcel = LandParcel::create($validated);

        return LandParcelResource::make($parcel->load(['municipality', 'ward']));
    }

    /**
     * Display the specified resource.
     */
    public function show(LandParcel $landParcel): LandParcelResource
    {
        $scope = app(AuthorizationScope::class);
        $query = $scope->scopeLandParcel(LandParcel::query()->whereKey($landParcel->getKey()), request()->user());
        abort_unless($query->exists(), 404);

        return LandParcelResource::make($landParcel->load(['municipality', 'ward', 'propertyRelationships']));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LandParcel $landParcel): LandParcelResource
    {
        $validated = $request->validate([
            'municipality_id' => ['sometimes', 'uuid', 'exists:municipalities,id'],
            'ward_id' => ['sometimes', 'nullable', 'uuid', 'exists:wards,id'],
            'reference_number' => ['sometimes', 'nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', 'max:30'],
        ]);
        $landParcel->update($validated);

        return LandParcelResource::make($landParcel->fresh(['municipality', 'ward']));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LandParcel $landParcel): JsonResponse
    {
        $landParcel->delete();

        return response()->json(['deleted' => true]);
    }
}

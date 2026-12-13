<?php

namespace App\Http\Controllers\Modules\Citizen\Http;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Citizen\Http\StoreCitizenRequest;
use App\Http\Requests\Modules\Citizen\Http\UpdateCitizenRequest;
use App\Http\Resources\Modules\Citizen\Http\CitizenResource;
use App\Models\Modules\Citizen\Models\Citizen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CitizenController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $citizens = Citizen::query()->with(['status', 'addresses', 'contacts'])->paginate(25);

        return CitizenResource::collection($citizens);
    }

    public function store(StoreCitizenRequest $request): CitizenResource
    {
        $citizen = Citizen::create($request->validated());

        return CitizenResource::make($citizen->load(['status', 'addresses', 'contacts']));
    }

    public function show(Citizen $citizen): CitizenResource
    {
        return CitizenResource::make($citizen->load(['status', 'addresses', 'contacts', 'identityReferences', 'documents']));
    }

    public function update(UpdateCitizenRequest $request, Citizen $citizen): CitizenResource
    {
        $citizen->update($request->validated());

        return CitizenResource::make($citizen->fresh(['status', 'addresses', 'contacts']));
    }

    public function destroy(Citizen $citizen): JsonResponse
    {
        $citizen->delete();

        return response()->json(['deleted' => true]);
    }
}

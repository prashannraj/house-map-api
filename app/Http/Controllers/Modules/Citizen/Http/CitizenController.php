<?php

namespace App\Http\Controllers\Modules\Citizen\Http;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\Citizen\Http\StoreCitizenRequest;
use App\Http\Requests\Modules\Citizen\Http\UpdateCitizenRequest;
use App\Http\Resources\Modules\Citizen\Http\CitizenResource;
use App\Models\Modules\Citizen\Models\Citizen;
use App\Services\AuthorizationScope;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Gate;

class CitizenController extends Controller
{
    public function index(Request $request, AuthorizationScope $scope): AnonymousResourceCollection
    {
        $citizens = $scope->scopeCitizen(Citizen::query()->with(['status', 'addresses', 'contacts']), $request->user())->paginate(25);

        return CitizenResource::collection($citizens);
    }

    public function store(StoreCitizenRequest $request): CitizenResource
    {
        $citizen = Citizen::create($request->validated());

        return CitizenResource::make($citizen->load(['status', 'addresses', 'contacts']));
    }

    public function show(Citizen $citizen): CitizenResource
    {
        Gate::authorize('view', $citizen);

        return CitizenResource::make($citizen->load(['status', 'addresses', 'contacts', 'identityReferences', 'documents']));
    }

    public function update(UpdateCitizenRequest $request, Citizen $citizen): CitizenResource
    {
        Gate::authorize('update', $citizen);
        $citizen->update($request->validated());

        return CitizenResource::make($citizen->fresh(['status', 'addresses', 'contacts']));
    }

    public function destroy(Citizen $citizen): JsonResponse
    {
        $citizen->delete();

        return response()->json(['deleted' => true]);
    }
}

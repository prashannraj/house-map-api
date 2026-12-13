<?php

namespace App\Http\Controllers\Modules\PublicVerification\Http;

use App\Http\Controllers\Controller;
use App\Http\Requests\Modules\PublicVerification\Http\VerifyPublicRecordRequest;
use App\Http\Resources\Modules\PublicVerification\Http\PublicVerificationResource;
use App\Services\PublicVerificationService;
use Illuminate\Http\JsonResponse;

class PublicVerificationController extends Controller
{
    public function __construct(private readonly PublicVerificationService $service) {}

    public function verify(VerifyPublicRecordRequest $request): PublicVerificationResource|JsonResponse
    {
        $result = $this->service->verify(
            $request->validated('token'),
            $request->ip(),
        );

        if (! $result) {
            return response()->json(['verified' => false], 404);
        }

        return PublicVerificationResource::make([
            'verified' => true,
            ...$result,
        ]);
    }
}

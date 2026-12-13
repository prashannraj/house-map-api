<?php

use App\Http\Controllers\Modules\Archive\Http\HouseMapArchiveController;
use App\Http\Controllers\Modules\Building\Http\BuildingController;
use App\Http\Controllers\Modules\Citizen\Http\CitizenController;
use App\Http\Controllers\Modules\Document\Http\DocumentController;
use App\Http\Controllers\Modules\GIS\Http\SpatialFeatureController;
use App\Http\Controllers\Modules\Permit\Http\BuildingPermitApplicationController;
use App\Http\Controllers\Modules\Property\Http\LandParcelController;
use App\Http\Controllers\Modules\Property\Http\PropertyController;
use App\Http\Controllers\Modules\PublicVerification\Http\PublicVerificationController;
use App\Http\Controllers\Modules\SystemConfiguration\Http\SystemSettingController;
use App\Http\Controllers\Modules\Workflow\Http\WorkflowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/public-verification/verify', [PublicVerificationController::class, 'verify']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::apiResource('citizens', CitizenController::class);
    Route::apiResource('properties', PropertyController::class);
    Route::apiResource('land-parcels', LandParcelController::class);
    Route::apiResource('system-settings', SystemSettingController::class);
    Route::get('buildings', [BuildingController::class, 'index']);
    Route::post('buildings', [BuildingController::class, 'store']);
    Route::get('archives', [HouseMapArchiveController::class, 'index']);
    Route::post('archives', [HouseMapArchiveController::class, 'store']);
    Route::get('documents', [DocumentController::class, 'index']);
    Route::get('permits', [BuildingPermitApplicationController::class, 'index']);
    Route::get('workflows', [WorkflowController::class, 'index']);
    Route::get('spatial-features', [SpatialFeatureController::class, 'index']);
});

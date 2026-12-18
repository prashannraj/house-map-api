<?php

use App\Http\Controllers\Auth\AuthenticationController;
use App\Http\Controllers\Modules\Archive\Http\HouseMapArchiveController;
use App\Http\Controllers\Modules\Building\Http\BuildingController;
use App\Http\Controllers\Modules\Citizen\Http\CitizenController;
use App\Http\Controllers\Modules\Document\Http\DocumentController;
use App\Http\Controllers\Modules\GIS\Http\SpatialFeatureController;
use App\Http\Controllers\Modules\Identity\Http\RolePermissionController;
use App\Http\Controllers\Modules\Identity\Http\UserAssignmentController;
use App\Http\Controllers\Modules\Identity\Http\UserLifecycleController;
use App\Http\Controllers\Modules\Permit\Http\BuildingPermitApplicationController;
use App\Http\Controllers\Modules\Property\Http\LandParcelController;
use App\Http\Controllers\Modules\Property\Http\PropertyController;
use App\Http\Controllers\Modules\PublicVerification\Http\PublicVerificationController;
use App\Http\Controllers\Modules\SystemConfiguration\Http\SystemSettingController;
use App\Http\Controllers\Modules\Workflow\Http\WorkflowController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/user', function (Request $request) {
        return $request->user();
    })->middleware('auth:sanctum');

    Route::prefix('auth')->group(function (): void {
        Route::post('login', [AuthenticationController::class, 'login'])
            ->middleware('throttle:login');
        Route::post('forgot-password', [AuthenticationController::class, 'forgotPassword'])
            ->middleware('throttle:forgot-password');
        Route::post('reset-password', [AuthenticationController::class, 'resetPassword'])
            ->middleware('throttle:forgot-password');

        Route::middleware(['auth:sanctum', 'account.status'])->group(function (): void {
            Route::post('logout', [AuthenticationController::class, 'logout']);
            Route::get('me', [AuthenticationController::class, 'me']);
            Route::post('change-password', [AuthenticationController::class, 'changePassword']);
        });
    });

    Route::middleware(['auth:sanctum', 'account.status'])->group(function (): void {
        Route::post('users/{user}/activate', [UserLifecycleController::class, 'activate']);
        Route::post('users/{user}/deactivate', [UserLifecycleController::class, 'deactivate']);
        Route::post('users/{user}/suspend', [UserLifecycleController::class, 'suspend']);
        Route::post('users/{user}/lock', [UserLifecycleController::class, 'lock']);
        Route::post('users/{user}/unlock', [UserLifecycleController::class, 'unlock']);

        Route::get('roles', [RolePermissionController::class, 'roles']);
        Route::get('permissions', [RolePermissionController::class, 'permissions']);
        Route::post('users/{user}/roles', [RolePermissionController::class, 'assignRoles']);
        Route::post('roles/{role}/permissions', [RolePermissionController::class, 'assignPermissions']);
        Route::get('users/{user}/access', [RolePermissionController::class, 'userAccess']);

        Route::get('users/{user}/organization-assignments', [UserAssignmentController::class, 'organizationAssignments']);
        Route::post('users/{user}/organization-assignments', [UserAssignmentController::class, 'assignOrganization']);
        Route::get('users/{user}/ward-assignments', [UserAssignmentController::class, 'wardAssignments']);
        Route::post('users/{user}/ward-assignments', [UserAssignmentController::class, 'assignWard']);
    });

    Route::post('public-verification/verify', [PublicVerificationController::class, 'verify']);

    Route::middleware(['auth:sanctum', 'account.status'])->group(function (): void {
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
});

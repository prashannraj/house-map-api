<?php

namespace App\Http\Controllers\Modules\Permit\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Permit\Models\BuildingPermitApplication;
use Illuminate\Http\Request;

class BuildingPermitApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(BuildingPermitApplication::query()->with(['applicantRelationships', 'submissionHistories', 'decisions'])->paginate(25));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

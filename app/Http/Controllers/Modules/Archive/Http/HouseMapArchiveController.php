<?php

namespace App\Http\Controllers\Modules\Archive\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\Archive\Models\HouseMapArchive;
use Illuminate\Http\Request;

class HouseMapArchiveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(HouseMapArchive::query()->with(['versions', 'propertyRelationships', 'buildingRelationships'])->paginate(25));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $archive = HouseMapArchive::create($request->validate([
            'organization_id' => ['required', 'uuid', 'exists:organizations,id'],
            'ward_id' => ['nullable', 'uuid', 'exists:wards,id'],
            'category_id' => ['nullable', 'uuid', 'exists:archive_categories,id'],
            'status_id' => ['required', 'uuid', 'exists:archive_statuses,id'],
            'classification_id' => ['nullable', 'uuid', 'exists:archive_classifications,id'],
            'archive_number' => ['nullable', 'string', 'max:100'],
        ]));

        return response()->json($archive, 201);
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

<?php

namespace App\Http\Controllers\Modules\SystemConfiguration\Http;

use App\Http\Controllers\Controller;
use App\Models\Modules\SystemConfiguration\Models\SystemSetting;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(SystemSetting::query()->paginate(25));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'scope_type' => ['required', 'string', 'max:100'],
            'scope_id' => ['nullable', 'uuid'],
            'key' => ['required', 'string', 'max:100'],
            'value' => ['required'],
            'value_type' => ['required', 'string', 'max:30'],
            'is_encrypted' => ['sometimes', 'boolean'],
        ]);
        $setting = SystemSetting::create($validated);

        return response()->json($setting, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(SystemSetting $systemSetting)
    {
        return response()->json($systemSetting);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SystemSetting $systemSetting)
    {
        $validated = $request->validate([
            'scope_type' => ['sometimes', 'string', 'max:100'],
            'scope_id' => ['sometimes', 'nullable', 'uuid'],
            'key' => ['sometimes', 'string', 'max:100'],
            'value' => ['sometimes'],
            'value_type' => ['sometimes', 'string', 'max:30'],
            'is_encrypted' => ['sometimes', 'boolean'],
        ]);
        $systemSetting->update($validated);

        return response()->json($systemSetting);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SystemSetting $systemSetting)
    {
        $systemSetting->delete();

        return response()->json(['deleted' => true]);
    }
}

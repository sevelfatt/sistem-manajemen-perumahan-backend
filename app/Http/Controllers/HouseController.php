<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HouseController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\House::with('currentResident')->get());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'house_code' => 'required|string|unique:houses,house_code',
            'status' => 'required|in:dihuni,tidak_dihuni',
            'current_resident_id' => 'nullable|exists:residents,id',
        ]);

        $house = \App\Models\House::create($validated);

        if ($house->current_resident_id) {
            \App\Models\HouseHistory::create([
                'house_id' => $house->id,
                'resident_id' => $house->current_resident_id,
                'start_date' => now()->toDateString(),
            ]);
        }

        return response()->json($house, 201);
    }

    public function show(\App\Models\House $house)
    {
        $house->load(['currentResident', 'histories.resident']);
        return response()->json($house);
    }

    public function update(Request $request, \App\Models\House $house)
    {
        $validated = $request->validate([
            'house_code' => 'sometimes|required|string|unique:houses,house_code,' . $house->id,
            'status' => 'sometimes|required|in:dihuni,tidak_dihuni',
            'current_resident_id' => 'nullable|exists:residents,id',
        ]);

        $oldResidentId = $house->current_resident_id;
        $house->update($validated);

        if (array_key_exists('current_resident_id', $validated) && $oldResidentId != $validated['current_resident_id']) {
            if ($oldResidentId) {
                // End previous history
                \App\Models\HouseHistory::where('house_id', $house->id)
                    ->where('resident_id', $oldResidentId)
                    ->whereNull('end_date')
                    ->update(['end_date' => now()->toDateString()]);
            }
            if ($validated['current_resident_id']) {
                // Start new history
                \App\Models\HouseHistory::create([
                    'house_id' => $house->id,
                    'resident_id' => $validated['current_resident_id'],
                    'start_date' => now()->toDateString(),
                ]);
            }
        }

        return response()->json($house);
    }

    public function destroy(\App\Models\House $house)
    {
        $house->delete();
        return response()->json(['message' => 'House deleted']);
    }
}

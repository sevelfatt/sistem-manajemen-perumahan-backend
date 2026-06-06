<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResidentController extends Controller
{
    public function index()
    {
        return response()->json(\App\Models\Resident::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'ktp_photo' => 'nullable|image|max:2048',
            'status' => 'required|in:tetap,kontrak',
            'phone_number' => 'required|string|max:20',
            'is_married' => 'required|boolean',
        ]);

        if ($request->hasFile('ktp_photo')) {
            $validated['ktp_photo'] = $request->file('ktp_photo')->store('ktp_photos', 'public');
        }

        $resident = \App\Models\Resident::create($validated);
        return response()->json($resident, 201);
    }

    public function show(\App\Models\Resident $resident)
    {
        return response()->json($resident);
    }

    public function update(Request $request, \App\Models\Resident $resident)
    {
        $validated = $request->validate([
            'full_name' => 'sometimes|required|string|max:255',
            'ktp_photo' => 'nullable|image|max:2048',
            'status' => 'sometimes|required|in:tetap,kontrak',
            'phone_number' => 'sometimes|required|string|max:20',
            'is_married' => 'sometimes|required|boolean',
        ]);

        if ($request->hasFile('ktp_photo')) {
            $validated['ktp_photo'] = $request->file('ktp_photo')->store('ktp_photos', 'public');
        }

        $resident->update($validated);
        return response()->json($resident);
    }

    public function destroy(\App\Models\Resident $resident)
    {
        $resident->delete();
        return response()->json(['message' => 'Resident deleted']);
    }
}

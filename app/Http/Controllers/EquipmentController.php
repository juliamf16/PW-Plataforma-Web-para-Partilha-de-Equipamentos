<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Equipment::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:200',
            'type' => 'required|enum: Sound System, Light System, Video System, Other',
            'reservation_price' => 'required|float',
        ]);

        $equipment = Equipment::create($validated);
        return response()->json($equipment, 201);
    }

    /**
     * Display the specified resource.
     */
    // GET/api/equipments/{id}
    public function show(string $id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['message' => 'Equipment not found'], 404);
        }
        return response()->json($equipment);
    }

    /**
     * Update the specified resource in storage.
     */
    // PUT/api/equipments/{id}
    public function update(Request $request, string $id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['error' => 'Equipment not found'], 404);
        }

        $equipment->update($request->all());
        return response()->json($equipment);
    }

    /**
     * Remove the specified resource from storage.
     */
    // DELETE/api/equipments/{id}
    public function destroy(string $id)
    {
        $equipment = Equipment::find($id);

        if (!$equipment) {
            return response()->json(['error' => 'Equipment not found'], 404);
        }

        $equipment->delete();
        return response()->json(null, 204);
    }
}

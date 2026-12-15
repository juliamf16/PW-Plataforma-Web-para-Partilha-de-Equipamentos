<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    private const TYPES = 'Sound System,Video System,Light System,Other';

    // GET /api/equipments  (filtro opcional: ?type=Sound System)
    public function index(Request $request)
    {
        $equipments = Equipment::query()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->type))
            ->orderBy('name')
            ->get();

        return response()->json($equipments);
    }

    // POST /api/equipments  (só administrador, via rota)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:200',
            'type' => 'required|in:'.self::TYPES,
            'reservation_price' => 'required|numeric|min:0',
        ]);

        return response()->json(Equipment::create($validated), 201);
    }

    // GET /api/equipments/{equipment}
    public function show(Equipment $equipment)
    {
        return response()->json($equipment);
    }

    // PUT/PATCH /api/equipments/{equipment}  (só administrador, via rota)
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name' => 'sometimes|string|max:45',
            'description' => 'sometimes|string|max:200',
            'type' => 'sometimes|in:'.self::TYPES,
            'reservation_price' => 'sometimes|numeric|min:0',
        ]);

        $equipment->update($validated);

        return response()->json($equipment);
    }

    // DELETE /api/equipments/{equipment}  (só administrador, via rota)
    public function destroy(Equipment $equipment)
    {
        if ($equipment->reservations()->exists()) {
            return response()->json(['message' => 'Não é possível apagar um equipamento que já tem reservas.'], 409);
        }

        $equipment->delete();

        return response()->json(null, 204);
    }
}

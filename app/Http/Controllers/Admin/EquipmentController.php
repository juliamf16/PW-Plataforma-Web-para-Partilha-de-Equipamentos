<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EquipmentController extends Controller
{
    private const TYPES = ['Sound System', 'Video System', 'Light System', 'Other'];

    // GET /admin/equipments
    public function index()
    {
        $equipments = Equipment::orderBy('name')->paginate(15);

        return view('admin.equipments.index', compact('equipments'));
    }

    // GET /admin/equipments/create
    public function create()
    {
        return view('admin.equipments.form', [
            'equipment' => new Equipment(),
            'tipos' => self::TYPES,
        ]);
    }

    // POST /admin/equipments
    public function store(Request $request)
    {
        Equipment::create($this->validated($request));

        return redirect()->route('admin.equipments.index')->with('msg', 'Equipamento criado com sucesso.');
    }

    // GET /admin/equipments/{equipment}/edit
    public function edit(Equipment $equipment)
    {
        return view('admin.equipments.form', [
            'equipment' => $equipment,
            'tipos' => self::TYPES,
        ]);
    }

    // PUT /admin/equipments/{equipment}
    public function update(Request $request, Equipment $equipment)
    {
        $equipment->update($this->validated($request));

        return redirect()->route('admin.equipments.index')->with('msg', 'Equipamento atualizado.');
    }

    // DELETE /admin/equipments/{equipment}
    public function destroy(Equipment $equipment)
    {
        if ($equipment->reservations()->exists()) {
            return back()->withErrors(['delete' => 'Não é possível apagar um equipamento que já tem reservas.']);
        }

        $equipment->delete();

        return redirect()->route('admin.equipments.index')->with('msg', 'Equipamento apagado.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:45',
            'description' => 'required|string|max:200',
            'type' => ['required', Rule::in(self::TYPES)],
            'reservation_price' => 'required|numeric|min:0',
        ]);
    }
}

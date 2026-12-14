<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Equipment;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $equipments = Equipment::query()
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->when($request->filled('tipo'), fn ($q) => $q->where('type', $request->tipo))
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();

        return view('equipments', compact('equipments'));
    }

    public function show(Equipment $equipment)
    {
        return view('equipments-show', compact('equipment'));
    }
}

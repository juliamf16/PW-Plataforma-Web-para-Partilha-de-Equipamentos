<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Record;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // GET /reservations: só as reservas do utilizador autenticado
    public function index(Request $request)
    {
        $reservations = $request->user()
            ->reservations()
            ->with(['equipments', 'record'])
            ->latest('reservation_date')
            ->get();

        return view('reservations', compact('reservations'));
    }

    // POST /reservations
    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'integer|distinct|exists:equipments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        // Equipamentos já reservados (e por devolver) nesse período
        $ocupados = Equipment::whereIn('id', $data['equipment_ids'])
            ->whereHas('reservations', fn ($q) => $q
                ->whereNull('return_date')
                ->where('start_date', '<=', $data['end_date'])
                ->where('end_date', '>=', $data['start_date']))
            ->pluck('name');

        if ($ocupados->isNotEmpty()) {
            return back()
                ->withInput()
                ->withErrors(['equipment_ids' => 'Indisponível nessas datas: '.$ocupados->implode(', ')]);
        }

        DB::transaction(function () use ($data, $request) {
            $reservation = Reservation::create([
                'user_id' => $request->user()->id,
                'reservation_date' => now()->toDateString(),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ]);

            $reservation->equipments()->attach($data['equipment_ids']);

            Record::create([
                'reservation_id' => $reservation->id,
                'type' => 'Reserved',
            ]);
        });

        return redirect()
            ->route('reservations.index')
            ->with('success', 'Reserva criada com sucesso.');
    }
}

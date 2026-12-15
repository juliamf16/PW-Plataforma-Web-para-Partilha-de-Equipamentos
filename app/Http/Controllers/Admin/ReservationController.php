<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Record;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservationController extends Controller
{
    // GET /admin/reservations (todas as reservas)
    public function index()
    {
        $reservations = Reservation::with(['user', 'equipments', 'record'])
            ->latest('reservation_date')
            ->latest('id')
            ->paginate(15);

        return view('admin.reservations.index', compact('reservations'));
    }

    // GET /admin/reservations/create
    public function create()
    {
        return view('admin.reservations.form', $this->formData(new Reservation()));
    }

    // POST /admin/reservations
    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'integer|distinct|exists:equipments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $ocupados = $this->occupied($data['equipment_ids'], $data['start_date'], $data['end_date']);

        if ($ocupados->isNotEmpty()) {
            return back()->withInput()->withErrors([
                'equipment_ids' => 'Indisponível nessas datas: '.$ocupados->implode(', '),
            ]);
        }

        DB::transaction(function () use ($data) {
            $reservation = Reservation::create([
                'user_id' => $data['user_id'],
                'reservation_date' => now()->toDateString(),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ]);

            $reservation->equipments()->attach($data['equipment_ids']);

            Record::create(['reservation_id' => $reservation->id, 'type' => 'Reserved']);
        });

        return redirect()->route('admin.reservations.index')->with('msg', 'Reserva criada com sucesso.');
    }

    // GET /admin/reservations/{reservation}/edit
    public function edit(Reservation $reservation)
    {
        $reservation->load('equipments');

        return view('admin.reservations.form', $this->formData($reservation));
    }

    // PUT /admin/reservations/{reservation}
    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'user_id' => 'required|integer|exists:users,id',
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'integer|distinct|exists:equipments,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'return_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Só verifica conflitos se a reserva continua por devolver
        if (empty($data['return_date'])) {
            $ocupados = $this->occupied($data['equipment_ids'], $data['start_date'], $data['end_date'], $reservation->id);

            if ($ocupados->isNotEmpty()) {
                return back()->withInput()->withErrors([
                    'equipment_ids' => 'Indisponível nessas datas: '.$ocupados->implode(', '),
                ]);
            }
        }

        DB::transaction(function () use ($reservation, $data) {
            $reservation->update([
                'user_id' => $data['user_id'],
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'return_date' => $data['return_date'] ?? null,
            ]);

            $reservation->equipments()->sync($data['equipment_ids']);

            // Mantém o estado do record coerente com as datas
            $reservation->refresh();
            Record::updateOrCreate(
                ['reservation_id' => $reservation->id],
                ['type' => $this->stateFor($reservation)]
            );
        });

        return redirect()->route('admin.reservations.index')->with('msg', 'Reserva atualizada.');
    }

    // PATCH /admin/reservations/{reservation}/return (marcar como devolvida)
    public function markReturned(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {
            $reservation->update(['return_date' => now()->toDateString()]);

            Record::updateOrCreate(
                ['reservation_id' => $reservation->id],
                ['type' => 'Returned']
            );
        });

        return back()->with('msg', 'Devolução registada.');
    }

    // DELETE /admin/reservations/{reservation}
    public function destroy(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {
            $reservation->record()->delete();
            $reservation->equipments()->detach();
            $reservation->delete();
        });

        return redirect()->route('admin.reservations.index')->with('msg', 'Reserva apagada.');
    }

    private function formData(Reservation $reservation): array
    {
        return [
            'reservation' => $reservation,
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'equipments' => Equipment::orderBy('name')->get(['id', 'name', 'type']),
        ];
    }

    /** Nomes dos equipamentos já reservados (e por devolver) nesse período. */
    private function occupied(array $equipmentIds, string $start, string $end, ?int $ignoreId = null)
    {
        return Equipment::whereIn('id', $equipmentIds)
            ->whereHas('reservations', fn ($q) => $q
                ->whereNull('return_date')
                ->where('start_date', '<=', $end)
                ->where('end_date', '>=', $start)
                ->when($ignoreId, fn ($q) => $q->where('reservations.id', '!=', $ignoreId)))
            ->pluck('name');
    }

    private function stateFor(Reservation $reservation): string
    {
        if ($reservation->return_date) {
            return 'Returned';
        }

        return $reservation->start_date->isFuture() ? 'Reserved' : 'In use';
    }
}

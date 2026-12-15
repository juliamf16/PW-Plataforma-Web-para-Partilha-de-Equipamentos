<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Record;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReservationController extends Controller
{
    // GET /api/reservations  (cliente: só as suas; administrador: todas)
    public function index(Request $request)
    {
        $reservations = Reservation::with(['equipments', 'record'])
            ->when(! $request->user()->isAdmin(), fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest('reservation_date')
            ->get();

        return response()->json($reservations);
    }

    // POST /api/reservations  (cliente: para si; administrador: pode indicar user_id)
    public function store(Request $request)
    {
        $data = $request->validate([
            'equipment_ids' => 'required|array|min:1',
            'equipment_ids.*' => 'integer|distinct|exists:equipments,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'user_id' => 'nullable|integer|exists:users,id',
        ]);

        // Autorização inline: reservar em nome de outro utilizador é uma regra pontual
        // (só aqui), por isso não precisa de um Gate com nome.
        if (isset($data['user_id']) && (int) $data['user_id'] !== $request->user()->id) {
            Gate::allowIf(fn (User $user) => $user->isAdmin());
        }

        $userId = $data['user_id'] ?? $request->user()->id;

        $ocupados = $this->occupied($data['equipment_ids'], $data['start_date'], $data['end_date']);

        if ($ocupados->isNotEmpty()) {
            return $this->unavailable($ocupados);
        }

        $reservation = DB::transaction(function () use ($data, $userId) {
            $reservation = Reservation::create([
                'user_id' => $userId,
                'reservation_date' => now()->toDateString(),
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ]);

            $reservation->equipments()->attach($data['equipment_ids']);

            Record::create(['reservation_id' => $reservation->id, 'type' => 'Reserved']);

            return $reservation;
        });

        return response()->json($reservation->load(['equipments', 'record']), 201);
    }

    // GET /api/reservations/{reservation}
    // A autorização é feita na rota: can:view-reservation,reservation
    public function show(Reservation $reservation)
    {
        return response()->json($reservation->load(['equipments', 'record']));
    }

    // PUT/PATCH /api/reservations/{reservation}  (só administrador, via rota)
    public function update(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'user_id' => 'sometimes|integer|exists:users,id',
            'equipment_ids' => 'sometimes|array|min:1',
            'equipment_ids.*' => 'integer|distinct|exists:equipments,id',
            'start_date' => 'sometimes|date',
            'end_date' => 'sometimes|date',
            'return_date' => 'sometimes|nullable|date',
        ]);

        $start = $data['start_date'] ?? $reservation->start_date->toDateString();
        $end = $data['end_date'] ?? $reservation->end_date->toDateString();

        if ($end < $start) {
            return response()->json(['message' => 'A data de fim não pode ser anterior à de início.'], 422);
        }

        $ids = $data['equipment_ids'] ?? $reservation->equipments()->pluck('equipments.id')->all();
        $ocupados = $this->occupied($ids, $start, $end, $reservation->id);

        if ($ocupados->isNotEmpty()) {
            return $this->unavailable($ocupados);
        }

        DB::transaction(function () use ($reservation, $data) {
            $reservation->update(Arr::except($data, ['equipment_ids']));

            if (isset($data['equipment_ids'])) {
                $reservation->equipments()->sync($data['equipment_ids']);
            }

            // Mantém o estado do record coerente com as datas
            $reservation->refresh();
            Record::updateOrCreate(
                ['reservation_id' => $reservation->id],
                ['type' => $this->stateFor($reservation)]
            );
        });

        return response()->json($reservation->load(['equipments', 'record']));
    }

    // DELETE /api/reservations/{reservation}  (só administrador, via rota)
    public function destroy(Reservation $reservation)
    {
        DB::transaction(function () use ($reservation) {
            $reservation->record()->delete();
            $reservation->equipments()->detach();
            $reservation->delete();
        });

        return response()->json(null, 204);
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

    private function unavailable($equipments)
    {
        return response()->json([
            'message' => 'Há equipamentos indisponíveis nessas datas.',
            'equipments' => $equipments,
        ], 422);
    }

    private function stateFor(Reservation $reservation): string
    {
        if ($reservation->return_date) {
            return 'Returned';
        }

        return $reservation->start_date->isFuture() ? 'Reserved' : 'In use';
    }
}

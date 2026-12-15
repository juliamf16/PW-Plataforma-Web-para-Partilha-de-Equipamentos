<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Record;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RecordController extends Controller
{
    private const TYPES = ['Reserved', 'In use', 'Returned'];

    // GET /admin/records
    public function index()
    {
        $records = Record::with(['reservation.user', 'reservation.equipments'])
            ->latest('id')
            ->paginate(15);

        return view('admin.records.index', compact('records'));
    }

    // GET /admin/records/create (só reservas que ainda não têm record)
    public function create()
    {
        return view('admin.records.form', [
            'record' => new Record(),
            'reservations' => Reservation::with('user')->doesntHave('record')->orderByDesc('id')->get(),
            'tipos' => self::TYPES,
        ]);
    }

    // POST /admin/records
    public function store(Request $request)
    {
        $data = $request->validate([
            'reservation_id' => 'required|integer|exists:reservations,id|unique:records,reservation_id',
            'type' => ['required', Rule::in(self::TYPES)],
        ]);

        Record::create($data);

        return redirect()->route('admin.records.index')->with('msg', 'Registo criado com sucesso.');
    }

    // GET /admin/records/{record}/edit
    public function edit(Record $record)
    {
        $record->load('reservation.user');

        return view('admin.records.form', [
            'record' => $record,
            'reservations' => collect(),
            'tipos' => self::TYPES,
        ]);
    }

    // PUT /admin/records/{record}
    public function update(Request $request, Record $record)
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(self::TYPES)],
        ]);

        DB::transaction(function () use ($record, $data) {
            $record->update(['type' => $data['type']]);

            // Mantém a data de devolução coerente com o estado
            $reservation = $record->reservation;

            if ($data['type'] === 'Returned' && ! $reservation->return_date) {
                $reservation->update(['return_date' => now()->toDateString()]);
            } elseif ($data['type'] !== 'Returned' && $reservation->return_date) {
                $reservation->update(['return_date' => null]);
            }
        });

        return redirect()->route('admin.records.index')->with('msg', 'Registo atualizado.');
    }

    // DELETE /admin/records/{record}
    public function destroy(Record $record)
    {
        $record->delete();

        return redirect()->route('admin.records.index')->with('msg', 'Registo apagado.');
    }
}

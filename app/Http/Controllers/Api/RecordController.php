<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RecordController extends Controller
{
    private const TYPES = 'Reserved,In use,Returned';

    // GET /api/records  (cliente: só os das suas reservas; administrador: todos)
    public function index(Request $request)
    {
        $records = Record::with('reservation')
            ->when(! $request->user()->isAdmin(), fn ($q) => $q
                ->whereHas('reservation', fn ($r) => $r->where('user_id', $request->user()->id)))
            ->get();

        return response()->json($records);
    }

    // GET /api/records/{record}  (o Gate é verificado aqui, no controlador)
    public function show(Record $record)
    {
        Gate::authorize('view-record', $record);

        return response()->json($record->load('reservation'));
    }

    // POST /api/records  (só administrador, via rota; um record por reserva)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|integer|exists:reservations,id|unique:records,reservation_id',
            'type' => 'required|in:'.self::TYPES,
        ]);

        return response()->json(Record::create($validated), 201);
    }

    // PUT/PATCH /api/records/{record}  (só administrador, via rota)
    public function update(Request $request, Record $record)
    {
        $validated = $request->validate([
            'type' => 'required|in:'.self::TYPES,
        ]);

        $record->update($validated);

        return response()->json($record);
    }

    // DELETE /api/records/{record}  (só administrador, via rota)
    public function destroy(Record $record)
    {
        $record->delete();

        return response()->json(null, 204);
    }
}

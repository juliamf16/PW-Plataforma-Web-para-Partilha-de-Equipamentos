<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class RecordController extends Controller
{
    // GET /records: só os records das reservas do utilizador
    public function index(Request $request)
    {
        $records = Record::with('reservation.equipments')
            ->whereHas('reservation', fn ($q) => $q->where('user_id', $request->user()->id))
            ->latest()
            ->get();

        return view('records', compact('records'));
    }

    // GET /records/{record}
    public function show(Record $record)
    {
        Gate::authorize('view-record', $record); // 403 se não for o dono nem admin

        $record->load('reservation.equipments');

        return view('records-show', compact('record'));
    }
}

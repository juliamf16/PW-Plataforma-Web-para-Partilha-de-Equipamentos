<?php

namespace App\Http\Controllers;

use App\Models\Record;
use Illuminate\Http\Request;

class RecordController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Record::all());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'reservation_id' => 'required|integer',
            'type' => 'required|enum:Reserved, In Use, Returned',
        ]);

        $record = Record::create($validated);
        return response()->json($record, 201);
    }

    /**
     * Display the specified resource.
     */
    // GET/api/records/{id}
    public function show(string $id)
    {
        $record = Record::find($id);

        if (!$record) {
            return response()->json(['message' => 'Record not found'], 404);
        }
        return response()->json($record);
    }

    /**
     * Update the specified resource in storage.
     */
    // PUT/api/records/{id}
    public function update(Request $request, string $id)
    {
        $record = Record::find($id);

        if (!$record) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $record->update($request->all());
        return response()->json($record);
    }

    /**
     * Remove the specified resource from storage.
     */
    // DELETE/api/records/{id}
    public function destroy(string $id)
    {
        $record = Record::find($id);

        if (!$record) {
            return response()->json(['error' => 'Record not found'], 404);
        }

        $record->delete();
        return response()->json(null, 204);
    }
}

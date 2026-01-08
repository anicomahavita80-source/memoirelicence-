<?php

namespace App\Http\Controllers;

use App\Models\Voyage;
use Illuminate\Http\Request;

class VoyageController extends Controller
{
    public function index()
    {
        return response()->json(Voyage::with('vehicule')->get());
    }

    public function show($id)
    {
        return response()->json(Voyage::with('vehicule')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'vehicule_id' => 'required|exists:vehicules,id',
            'region_depart' => 'required|string',
            'region_arrivee' => 'required|string',
            'date_depart' => 'required|date',
            'date_arrivee' => 'nullable|date',
            'places_totales' => 'required|integer|min:1',
            'places_reservees' => 'integer|min:0',
            'statut' => 'in:prévu,en_cours,terminé',
        ]);

        $voyage = Voyage::create($request->all());
        return response()->json($voyage, 201);
    }

    public function update(Request $request, $id)
    {
        $voyage = Voyage::findOrFail($id);
        $voyage->update($request->all());
        return response()->json($voyage);
    }

    public function destroy($id)
    {
        Voyage::destroy($id);
        return response()->json(['message' => 'Voyage supprimé']);
    }
}

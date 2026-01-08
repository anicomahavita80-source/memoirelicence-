<?php

namespace App\Http\Controllers;

use App\Models\Vehicule;
use Illuminate\Http\Request;

class VehiculeController extends Controller
{
    public function index()
    {
        return response()->json(Vehicule::all());
    }

    public function show($id)
    {
        return response()->json(Vehicule::findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'marque' => 'required|string',
            'modele' => 'required|string',
            'immatriculation' => 'required|string|unique:vehicules',
            'nombre_places' => 'required|integer|min:1',
            'statut' => 'in:disponible,maintenance,indisponible',
        ]);

        $vehicule = Vehicule::create($request->all());
        return response()->json($vehicule, 201);
    }

    public function update(Request $request, $id)
    {
        $vehicule = Vehicule::findOrFail($id);
        $vehicule->update($request->all());
        return response()->json($vehicule);
    }

    public function destroy($id)
    {
        Vehicule::destroy($id);
        return response()->json(['message' => 'Véhicule supprimé']);
    }
}

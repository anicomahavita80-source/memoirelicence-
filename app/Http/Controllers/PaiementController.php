<?php

namespace App\Http\Controllers;

use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        return response()->json(Paiement::with('reservation')->get());
    }

    public function show($id)
    {
        return response()->json(Paiement::with('reservation')->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0',
            'mode_paiement' => 'nullable|string',
            'statut' => 'in:en_attente,effectué,échoué',
        ]);

        $paiement = Paiement::create($request->all());
        return response()->json($paiement, 201);
    }

    public function update(Request $request, $id)
    {
        $paiement = Paiement::findOrFail($id);
        $paiement->update($request->all());
        return response()->json($paiement);
    }

    public function destroy($id)
    {
        Paiement::destroy($id);
        return response()->json(['message' => 'Paiement supprimé']);
    }
}

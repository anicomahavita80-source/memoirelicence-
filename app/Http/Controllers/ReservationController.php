<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    public function index()
    {
        return response()->json(Reservation::with(['utilisateur','voyage'])->get());
    }

    public function show($id)
    {
        return response()->json(Reservation::with(['utilisateur','voyage'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
            'voyage_id' => 'required|exists:voyages,id',
            'nombre_places' => 'integer|min:1',
            'statut' => 'in:en_attente,confirmée,annulée',
        ]);

        $reservation = Reservation::create([
            'utilisateur_id' => $request->utilisateur_id,
            'voyage_id' => $request->voyage_id,
            'nombre_places' => $request->nombre_places ?? 1,
            'statut' => $request->statut ?? 'en_attente',
        ]);

        return response()->json($reservation, 201);
    }

    public function update(Request $request, $id)
    {
        $reservation = Reservation::findOrFail($id);
        $reservation->update($request->all());
        return response()->json($reservation);
    }

    public function destroy($id)
    {
        Reservation::destroy($id);
        return response()->json(['message' => 'Réservation supprimée']);
    }
}

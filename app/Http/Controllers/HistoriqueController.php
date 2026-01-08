<?php

namespace App\Http\Controllers;

use App\Models\Historique;
use Illuminate\Http\Request;

class HistoriqueController extends Controller
{
    public function index()
    {
        return response()->json(Historique::with(['utilisateur','reservation'])->get());
    }

    public function show($id)
    {
        return response()->json(Historique::with(['utilisateur','reservation'])->findOrFail($id));
    }

    public function store(Request $request)
    {
        $request->validate([
            'utilisateur_id' => 'required|exists:utilisateurs,id',
            'reservation_id' => 'nullable|exists:reservations,id',
            'type_action' => 'required|string',
            'description' => 'nullable|string',
        ]);

        $historique = Historique::create([
            'utilisateur_id' => $request->utilisateur_id,
            'reservation_id' => $request->reservation_id,
            'type_action' => $request->type_action,
            'description' => $request->description,
        ]);

        return response()->json($historique, 201);
    }

    public function update(Request $request, $id)
    {
        $historique = Historique::findOrFail($id);
        $historique->update($request->all());
        return response()->json($historique);
    }

    public function destroy($id)
    {
        Historique::destroy($id);
        return response()->json(['message' => 'Historique supprimé']);
    }
}

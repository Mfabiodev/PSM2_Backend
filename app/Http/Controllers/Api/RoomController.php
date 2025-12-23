<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class RoomController extends Controller
{
    /**
     * Afficher la liste des chambres.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Room::class);

        $rooms = Room::all();
        return response()->json($rooms);
    }

    /**
     * Afficher une chambre spécifique.
     */
    public function show(Room $room): JsonResponse
    {
        $this->authorize('view', $room);

        return response()->json($room);
    }

    /**
     * Créer une nouvelle chambre.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Room::class);

        $validator = Validator::make($request->all(), [
            'reference_code' => 'required|unique:rooms,reference_code',
            'nom' => 'required|string|max:255',
            'type' => 'required|in:simple,double,suite,autre',
            'description' => 'nullable|string',
            'capacite_personnes' => 'required|integer|min:1',
            'etage' => 'required|integer|min:0',
            'numero' => 'required|string|max:50',
            'superficie_m2' => 'nullable|numeric|min:0',
            'etat' => 'required|in:libre,occupee,en_maintenance,reserve',
            'statut_nettoyage' => 'required|in:a_faire,termine',
            'prix_nuit_HT' => 'required|numeric|min:0',
            'prix_nuit_TTC' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'photos' => 'nullable|json',
            'amenities' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $room = Room::create($validator->validated());
        return response()->json($room, 201);
    }

    /**
     * Mettre à jour une chambre existante.
     */
    public function update(Request $request, Room $room): JsonResponse
    {
        $this->authorize('update', $room);

        $validator = Validator::make($request->all(), [
            'reference_code' => 'required|unique:rooms,reference_code,' . $room->id,
            'nom' => 'required|string|max:255',
            'type' => 'required|in:simple,double,suite,autre',
            'description' => 'nullable|string',
            'capacite_personnes' => 'required|integer|min:1',
            'etage' => 'required|integer|min:0',
            'numero' => 'required|string|max:50',
            'superficie_m2' => 'nullable|numeric|min:0',
            'etat' => 'required|in:libre,occupee,en_maintenance,reserve',
            'statut_nettoyage' => 'required|in:a_faire,termine',
            'prix_nuit_HT' => 'required|numeric|min:0',
            'prix_nuit_TTC' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'photos' => 'nullable|json',
            'amenities' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $room->update($validator->validated());
        return response()->json($room);
    }

    /**
     * Supprimer une chambre.
     */
    public function destroy(Room $room): JsonResponse
    {
        $this->authorize('delete', $room);

        $room->delete();
        return response()->json(['message' => 'Chambre supprimée avec succès']);
    }
}

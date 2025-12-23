<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ConferenceRoom;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ConferenceRoomController extends Controller
{
    /**
     * Afficher la liste des salles de conférence.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', ConferenceRoom::class);

        $conferenceRooms = ConferenceRoom::all();
        return response()->json($conferenceRooms);
    }

    /**
     * Afficher une salle de conférence spécifique.
     */
    public function show(ConferenceRoom $conferenceRoom): JsonResponse
    {
        $this->authorize('view', $conferenceRoom);

        return response()->json($conferenceRoom);
    }

    /**
     * Créer une nouvelle salle de conférence.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', ConferenceRoom::class);

        $validator = Validator::make($request->all(), [
            'reference_code' => 'required|unique:conference_rooms,reference_code',
            'nom' => 'required|string|max:255',
            'capacite_personnes' => 'required|integer|min:1',
            'equipements' => 'nullable|json',
            'surface_m2' => 'nullable|numeric|min:0',
            'etat' => 'required|in:libre,occupee,en_maintenance',
            'tarif_par_heure_HT' => 'required|numeric|min:0',
            'tarif_par_jour_HT' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'photos' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $conferenceRoom = ConferenceRoom::create($validator->validated());
        return response()->json($conferenceRoom, 201);
    }

    /**
     * Mettre à jour une salle de conférence existante.
     */
    public function update(Request $request, ConferenceRoom $conferenceRoom): JsonResponse
    {
        $this->authorize('update', $conferenceRoom);

        $validator = Validator::make($request->all(), [
            'reference_code' => 'required|unique:conference_rooms,reference_code,' . $conferenceRoom->id,
            'nom' => 'required|string|max:255',
            'capacite_personnes' => 'required|integer|min:1',
            'equipements' => 'nullable|json',
            'surface_m2' => 'nullable|numeric|min:0',
            'etat' => 'required|in:libre,occupee,en_maintenance',
            'tarif_par_heure_HT' => 'required|numeric|min:0',
            'tarif_par_jour_HT' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'photos' => 'nullable|json',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $conferenceRoom->update($validator->validated());
        return response()->json($conferenceRoom);
    }

    /**
     * Supprimer une salle de conférence.
     */
    public function destroy(ConferenceRoom $conferenceRoom): JsonResponse
    {
        $this->authorize('delete', $conferenceRoom);

        $conferenceRoom->delete();
        return response()->json(['message' => 'Salle de conférence supprimée avec succès']);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ReservationController extends Controller
{
    /**
     * Afficher la liste des réservations.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Reservation::class);

        $reservations = Reservation::with(['client', 'lead', 'user'])->get();
        return response()->json($reservations);
    }

    /**
     * Afficher une réservation spécifique.
     */
    public function show(Reservation $reservation): JsonResponse
    {
        $this->authorize('view', $reservation);

        $reservation->load(['client', 'lead', 'user', 'rooms', 'conferenceRooms', 'serviceItems']);
        return response()->json($reservation);
    }

    /**
     * Créer une nouvelle réservation.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Reservation::class);

        $validator = Validator::make($request->all(), [
            'reference' => 'required|unique:reservations,reference',
            'client_id' => 'nullable|exists:clients,id',
            'lead_id' => 'nullable|exists:leads,id',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'details_rooms' => 'nullable|json',
            'details_conference_rooms' => 'nullable|json',
            'details_services' => 'nullable|json',
            'total_remise' => 'required|numeric|min:0',
            'total_tva' => 'required|numeric|min:0',
            'total_HT' => 'required|numeric|min:0',
            'total_TTC' => 'required|numeric|min:0',
            'created_by' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reservation = Reservation::create($validator->validated());
        return response()->json($reservation, 201);
    }

    /**
     * Mettre à jour une réservation existante.
     */
    public function update(Request $request, Reservation $reservation): JsonResponse
    {
        $this->authorize('update', $reservation);

        $validator = Validator::make($request->all(), [
            'reference' => 'required|unique:reservations,reference,' . $reservation->id,
            'client_id' => 'nullable|exists:clients,id',
            'lead_id' => 'nullable|exists:leads,id',
            'status' => 'required|in:pending,confirmed,checked_in,checked_out,cancelled',
            'date_debut' => 'required|date',
            'date_fin' => 'required|date|after_or_equal:date_debut',
            'details_rooms' => 'nullable|json',
            'details_conference_rooms' => 'nullable|json',
            'details_services' => 'nullable|json',
            'total_remise' => 'required|numeric|min:0',
            'total_tva' => 'required|numeric|min:0',
            'total_HT' => 'required|numeric|min:0',
            'total_TTC' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reservation->update($validator->validated());
        return response()->json($reservation);
    }

    /**
     * Supprimer une réservation.
     */
    public function destroy(Reservation $reservation): JsonResponse
    {
        $this->authorize('delete', $reservation);

        $reservation->delete();
        return response()->json(['message' => 'Réservation supprimée avec succès']);
    }

    /**
     * Annuler une réservation.
     */
    public function cancel(Reservation $reservation): JsonResponse
    {
        $this->authorize('cancel', $reservation);

        $reservation->update(['status' => 'cancelled']);
        return response()->json(['message' => 'Réservation annulée avec succès', 'reservation' => $reservation]);
    }

    /**
     * Effectuer un check-in pour une réservation.
     */
    public function checkIn(Request $request, Reservation $reservation): JsonResponse
    {
        $this->authorize('checkIn', $reservation);

        $validator = Validator::make($request->all(), [
            'num_piece' => 'required|string',
            'photo_piece' => 'required|string', // Chemin de l'image ou base64
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $reservation->update([
            'status' => 'checked_in',
            'identite_client' => [
                'num_piece' => $request->num_piece,
                'photo_piece' => $request->photo_piece
            ]
        ]);

        return response()->json(['message' => 'Check-in effectué avec succès', 'reservation' => $reservation]);
    }

    /**
     * Effectuer un check-out pour une réservation.
     */
    public function checkOut(Reservation $reservation): JsonResponse
    {
        $this->authorize('checkOut', $reservation);

        $reservation->update(['status' => 'checked_out']);
        return response()->json(['message' => 'Check-out effectué avec succès', 'reservation' => $reservation]);
    }

    /**
     * Réouvrir une réservation (fonctionnalité limitée pour SuperAdmin).
     */
    public function reopen(Reservation $reservation): JsonResponse
    {
        $this->authorize('reopen', $reservation);

        $reservation->update(['status' => 'confirmed']);
        return response()->json(['message' => 'Réservation réouverte avec succès', 'reservation' => $reservation]);
    }
}

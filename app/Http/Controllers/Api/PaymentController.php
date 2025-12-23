<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class PaymentController extends Controller
{
    /**
     * Afficher la liste des paiements.
     */
    public function index(): JsonResponse
    {
        $payments = Payment::all();
        return response()->json($payments);
    }

    /**
     * Afficher un paiement spécifique.
     */
    public function show(Payment $payment): JsonResponse
    {
        return response()->json($payment);
    }

    /**
     * Créer un nouveau paiement.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|max:3',
            'mode' => 'required|in:especes,cb,transfert,cheque',
            'reference_transaction' => 'nullable|string|max:255',
            'date' => 'required|date',
            'partiel_ou_total' => 'required|in:partiel,total',
            'commentaire' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $payment = Payment::create($validator->validated());
        return response()->json($payment, 201);
    }

    /**
     * Mettre à jour un paiement existant.
     */
    public function update(Request $request, Payment $payment): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'reservation_id' => 'required|exists:reservations,id',
            'montant' => 'required|numeric|min:0',
            'devise' => 'required|string|max:3',
            'mode' => 'required|in:especes,cb,transfert,cheque',
            'reference_transaction' => 'nullable|string|max:255',
            'date' => 'required|date',
            'partiel_ou_total' => 'required|in:partiel,total',
            'commentaire' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $payment->update($validator->validated());
        return response()->json($payment);
    }

    /**
     * Supprimer un paiement.
     */
    public function destroy(Payment $payment): JsonResponse
    {
        $payment->delete();
        return response()->json(['message' => 'Paiement supprimé avec succès']);
    }
}

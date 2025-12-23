<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class LeadController extends Controller
{
    /**
     * Afficher la liste des prospects.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Lead::class);

        $leads = Lead::all();
        return response()->json($leads);
    }

    /**
     * Afficher un prospect spécifique.
     */
    public function show(Lead $lead): JsonResponse
    {
        $this->authorize('view', $lead);

        return response()->json($lead);
    }

    /**
     * Créer un nouveau prospect.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Lead::class);

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'source' => 'required|in:site_web,app,agence,autre',
            'notes' => 'nullable|string',
            'statut' => 'required|in:nouveau,contacte,qualifie',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead = Lead::create($validator->validated());
        return response()->json($lead, 201);
    }

    /**
     * Mettre à jour un prospect existant.
     */
    public function update(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('update', $lead);

        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'source' => 'required|in:site_web,app,agence,autre',
            'notes' => 'nullable|string',
            'statut' => 'required|in:nouveau,contacte,qualifie',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $lead->update($validator->validated());
        return response()->json($lead);
    }

    /**
     * Convertir un prospect en client.
     */
    public function convertToClient(Request $request, Lead $lead): JsonResponse
    {
        $this->authorize('convertToClient', $lead);

        $client = $lead->convertToClient();
        return response()->json($client, 201);
    }

    /**
     * Supprimer un prospect.
     */
    public function destroy(Lead $lead): JsonResponse
    {
        $this->authorize('delete', $lead);

        $lead->delete();
        return response()->json(['message' => 'Prospect supprimé avec succès']);
    }
}

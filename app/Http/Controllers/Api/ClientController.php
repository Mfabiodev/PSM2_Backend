<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ClientController extends Controller
{
    /**
     * Afficher la liste des clients.
     */
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', Client::class);

        $clients = Client::all();
        return response()->json($clients);
    }

    /**
     * Afficher un client spécifique.
     */
    public function show(Client $client): JsonResponse
    {
        $this->authorize('view', $client);

        return response()->json($client);
    }

    /**
     * Créer un nouveau client.
     */
    public function store(Request $request): JsonResponse
    {
        $this->authorize('create', Client::class);

        $validator = Validator::make($request->all(), [
            'code_client' => 'required|unique:clients,code_client',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'type_client' => 'required|in:particulier,entreprise',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'documents' => 'nullable|json',
            'facturation_adresse' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $client = Client::create($validator->validated());
        return response()->json($client, 201);
    }

    /**
     * Mettre à jour un client existant.
     */
    public function update(Request $request, Client $client): JsonResponse
    {
        $this->authorize('update', $client);

        $validator = Validator::make($request->all(), [
            'code_client' => 'required|unique:clients,code_client,' . $client->id,
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'type_client' => 'required|in:particulier,entreprise',
            'email' => 'nullable|email|max:255',
            'telephone' => 'nullable|string|max:20',
            'adresse' => 'nullable|string',
            'documents' => 'nullable|json',
            'facturation_adresse' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $client->update($validator->validated());
        return response()->json($client);
    }

    /**
     * Supprimer un client.
     */
    public function destroy(Client $client): JsonResponse
    {
        $this->authorize('delete', $client);

        $client->delete();
        return response()->json(['message' => 'Client supprimé avec succès']);
    }
}

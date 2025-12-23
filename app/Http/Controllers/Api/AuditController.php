<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Audit;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class AuditController extends Controller
{
    /**
     * Afficher la liste des audits.
     */
    public function index(): JsonResponse
    {
        $audits = Audit::with('user')->get();
        return response()->json($audits);
    }

    /**
     * Afficher un audit spécifique.
     */
    public function show(Audit $audit): JsonResponse
    {
        $audit->load('user');
        return response()->json($audit);
    }

    /**
     * Créer un nouvel audit.
     * NOTE: Cette fonctionnalité est généralement gérée automatiquement par le système
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'entity_type' => 'required|string|max:255',
            'entity_id' => 'required|integer',
            'action' => 'required|string|max:255',
            'ancien_valeur' => 'nullable|json',
            'nouvelle_valeur' => 'nullable|json',
            'user_id' => 'required|exists:users,id',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $audit = Audit::create($validator->validated());
        return response()->json($audit, 201);
    }

    /**
     * Supprimer un audit.
     * NOTE: Généralement, les audits ne sont pas supprimés pour des raisons de traçabilité
     */
    public function destroy(Audit $audit): JsonResponse
    {
        // Pour des raisons de conformité, les audits ne devraient généralement pas être supprimés
        // Nous pouvons implémenter une suppression conditionnelle ou une désactivation
        $audit->delete();
        return response()->json(['message' => 'Audit supprimé avec succès']);
    }
}

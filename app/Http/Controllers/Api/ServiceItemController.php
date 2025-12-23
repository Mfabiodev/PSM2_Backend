<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ServiceItem;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;

class ServiceItemController extends Controller
{
    /**
     * Afficher la liste des services additionnels.
     */
    public function index(): JsonResponse
    {
        $serviceItems = ServiceItem::all();
        return response()->json($serviceItems);
    }

    /**
     * Afficher un service additionnel spécifique.
     */
    public function show(ServiceItem $serviceItem): JsonResponse
    {
        return response()->json($serviceItem);
    }

    /**
     * Créer un nouveau service additionnel.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unite' => 'required|in:forfait,heure,jour',
            'prix_unit_HT' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'category' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $serviceItem = ServiceItem::create($validator->validated());
        return response()->json($serviceItem, 201);
    }

    /**
     * Mettre à jour un service additionnel existant.
     */
    public function update(Request $request, ServiceItem $serviceItem): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'nom' => 'required|string|max:255',
            'description' => 'nullable|string',
            'unite' => 'required|in:forfait,heure,jour',
            'prix_unit_HT' => 'required|numeric|min:0',
            'taxes_applicables' => 'nullable|json',
            'category' => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $serviceItem->update($validator->validated());
        return response()->json($serviceItem);
    }

    /**
     * Supprimer un service additionnel.
     */
    public function destroy(ServiceItem $serviceItem): JsonResponse
    {
        $serviceItem->delete();
        return response()->json(['message' => 'Service additionnel supprimé avec succès']);
    }
}

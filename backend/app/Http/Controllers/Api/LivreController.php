<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Livre;

class LivreController extends Controller
{
    // Consulter tous les livres
    public function index()
    {
        $livres = Livre::all();

        return response()->json($livres, 200);
    }

    // Consulter un livre par son ID
    public function show($id)
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        return response()->json($livre, 200);
    }

    // Ajouter un nouveau livre
    public function store(\Illuminate\Http\Request $request)
    {
        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:150',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre = Livre::create($validated);

        return response()->json([
            'message' => 'Livre ajouté avec succès',
            'livre' => $livre
        ], 201);
    }

    // Modifier intégralement un livre
    public function update(\Illuminate\Http\Request $request, $id)
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        $validated = $request->validate([
            'titre' => 'required|string|max:255',
            'auteur' => 'required|string|max:150',
            'prix' => 'required|numeric|min:0',
            'quantite' => 'required|integer|min:0',
        ]);

        $livre->update($validated);

        return response()->json([
            'message' => 'Livre modifié avec succès',
            'livre' => $livre
        ], 200);
    }

    // Modifier partiellement un livre
    public function patch(\Illuminate\Http\Request $request, $id)
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        $validated = $request->validate([
            'titre' => 'sometimes|required|string|max:255',
            'auteur' => 'sometimes|required|string|max:150',
            'prix' => 'sometimes|required|numeric|min:0',
            'quantite' => 'sometimes|required|integer|min:0',
        ]);

        $livre->update($validated);

        return response()->json([
            'message' => 'Livre modifié partiellement avec succès',
            'livre' => $livre
        ], 200);
    }

    // Supprimer un livre
    public function destroy($id)
    {
        $livre = Livre::find($id);

        if (!$livre) {
            return response()->json([
                'message' => 'Livre introuvable'
            ], 404);
        }

        $livre->delete();

        return response()->json([
            'message' => 'Livre supprimé avec succès'
        ], 200);
    }

}


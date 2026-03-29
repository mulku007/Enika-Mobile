<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\CreateActualitiesRequest;
use App\Models\actualities;

class apiActualitiesController extends Controller
{
    public function store(CreateActualitiesRequest $request)
    {
        $actualities = new actualities();

        $id_actuality = uniqid();
        $actualities->id_actuality = $id_actuality;
        $actualities->titre = $request->titre;
        $actualities->date = $request->date;
        $actualities->groupe_id = $request->id_groupe;

       // Vérifier si un fichier a été téléchargé
    if ($request->hasFile('images')) {
        $image = $request->file('images');
        $imageName = $id_actuality . '.' . $image->getClientOriginalExtension();
        $image->storeAs('actualites', $imageName, 'public');
        $actualities->images = $imageName;
    }

        $actualities->description = $request->description;

        // Enregistrer la nouvelle actualité dans la base de données
        $actualities->save();

        // Retourner une réponse JSON avec l'actualité créée
        return response()->json([
            'success' => true,
            'message' => 'Actualité créée avec succès!',
            'data' => $actualities,
        ], 201);
    }


    public function delete($id)
    {
        // Récupérer l'actualité à partir de l'ID fourni
        $actuality = actualities::find($id);

        // Vérifier si l'actualité existe
        if (!$actuality) {
            return response()->json([
                'success' => false,
                'message' => 'Actualité introuvable. L\'actualité avec l\'ID spécifié n\'existe pas.'
            ], 404);
        }

        // Supprimer l'actualité
        $actuality->delete();

        return response()->json([
            'success' => true,
            'redirect' => url()->previous(), // Renvoyer l'URL de la page précédente
            'message' => 'L\'actualité a été supprimée avec succès.'
        ], 200);
    }
}

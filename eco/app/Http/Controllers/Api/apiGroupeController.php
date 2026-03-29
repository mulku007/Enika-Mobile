<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\createGroupesRequest;
use App\Models\groupes;
use Illuminate\Http\Request;

class apiGroupeController extends Controller
{
    //

    public function store(createGroupesRequest $request){
        $groupes = new groupes;

        $id_groupe = uniqid();

        $groupes->id_groupe = $id_groupe;
        $groupes->nom = $request->nom;
        $groupes->taches = $request->taches; // Correction : le champ "taches" doit être rempli avec "$request->taches" 
        $groupes->id_prestataire = $request->id_prestataire;  
        $groupes->localite = $request->localite;
    

         // Enregistrer le nouveau groupe dans la base de données
         $groupes->save();

         // Retourner une réponse JSON avec le groupe créé
         return response()->json([
             'success' => true,
             'message' => 'Groupe créé avec succès!',
             'data' => $groupes,
         ], 201);
    }

    
    public function changestate($id, $statut)
    {
        // Récupérer l'alerte à partir de l'ID fourni
        $alerte = groupes::find($id);
    
        // Vérifier si l'alerte existe
        if (!$alerte) {
            return response()->json([
                'success' => false,
                'message' => 'Alerte introuvable. L\'alerte avec l\'ID spécifié n\'existe pas.'
            ], 404);
        }
    
        // Mettre à jour le statut de l'alerte avec la valeur du paramètre de statut
        $alerte->statut = $statut;
    
        $alerte->save();
    
        return response()->json([
            'success' => true,
            'redirect' => '/admin/groupes',
            'message' => 'Le statut a été mis à jour avec succès.',
            'data' => $alerte
        ], 200);
    }
    
}

<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\createAdhesionsRequest;
use App\Models\adhesions;
use App\Models\groupes;

class apiAdhesionsController extends Controller
{
   

    /**
     * Gère le formulaire d'adhésion et enregistre les données dans la base de données.
     *
     * @param  \App\Http\Requests\createAdhesionsRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(createAdhesionsRequest $request)
    {
        // Vérifier si le numéro de téléphone est déjà associé au même groupe
        $groupeId = $request->id_groupe;
        $phoneNumber = $request->phone_number;

        $existingAdhesion = Adhesions::where('groupe_id', $groupeId)
            ->where('phone_number', $phoneNumber)
            ->first();

        if ($existingAdhesion) {
            return response()->json([
                'success' => false,
                'message' => 'Vous avez déjà intégré  ce groupe.'
            ], 400);
        }

        // Crée une nouvelle instance d'Adhesion avec les données validées du formulaire
        $adhesion = new Adhesions();
        $adhesion->id_adhesion = uniqid();
        $adhesion->noms = $request->noms;
        $adhesion->phone_number = $phoneNumber;
        $adhesion->message = $request->message;

        // Vérifie si l'ID du groupe est valide
        $groupe = groupes::find($groupeId);
        if (!$groupe) {
            return response()->json([
                'success' => false,
                'message' => 'ID de groupe invalide. Le groupe n\'existe pas.'
            ], 400);
        }

        // Associe l'adhésion au groupe en utilisant la clé étrangère
        $adhesion->groupe_id = $groupeId;

        // Sauvegarde l'adhésion dans la base de données
        $adhesion->save();

        return response()->json([
            'success' => true,
            'message' => 'Votre demande d\'adhésion a été soumise avec succès',
            'data' => $adhesion
        ], 201);
    }
}

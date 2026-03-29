<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\createDemandesRequest;
use App\Models\demandes;

class demandesController extends Controller
{
    public function store(createDemandesRequest $request) // Il est préférable de suivre les conventions de nommage, utilisez plutôt CreateAlertLaunchersRequest au lieu de CreatalertLauchersRequest
    {
        // La validation a déjà été effectuée grâce à la classe de requête.
        // Vous pouvez accéder aux données validées directement à partir de $request.
        $demande = new demandes(); // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
        $id_demande = uniqid();
        $demande->id_demandes = $id_demande; // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
        $demande->noms = $request->noms;
        $demande->phone_number = $request->phone_number;
        $demande->localisation = $request->localisation;
        $demande->message = $request->message;
        $demande->save();


        return response()->json([
            'success' => true,
            'message' => 'Votre demande a été envoyé avec  succès!',
            'data' => $demande // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
        ], 201);
    }
}

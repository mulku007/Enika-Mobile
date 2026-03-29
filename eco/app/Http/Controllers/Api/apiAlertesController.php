<?php

namespace App\Http\Controllers\Api;

use App\Models\alertes;
use App\Models\moderateurs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\CreateAlerteRequest;

class apiAlertesController extends Controller
{

    /**
     * Récupère le groupe associé au modérateur connecté.
     *
     * @return mixed
     */
    private function getGroupeFromModerateur()
    {
        

        return Auth::guard('moderateur')->user(); // Aucun groupe associé au modérateur
    }


    /**
     * Récupérer tous les enregistrements d'alerte.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function index()
    {
        // Récupérer tous les enregistrements d'alerte
        $alertes = Alertes::where('statut', '<>', 'valide')->get();


        // Retourner les alertes en tant que réponse JSON
        return response()->json([
            'success' => true,
            'data' => $alertes
        ], 200);
    }

    public function create(CreateAlerteRequest $request)
    {
        // Créer une nouvelle instance d'alerte en utilisant les données validées du formulaire
        $alertes = new alertes();
        $id_alerte = uniqid();
        $alertes->id_alertes = $id_alerte;
        $alertes->type_alerte = $request->type_alerte;
        $alertes->message	 = $request->message;
        $alertes->geo_pointer = $request->geo_pointer;

        // Enregistrement des fichiers téléchargés et mise à jour des chemins dans la base de données
        $files = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                // Générez un nom unique pour chaque fichier
                $fileName = uniqid() . '.' . $file->getClientOriginalExtension();

                // Stockez le fichier dans le dossier de stockage "alertes"
                $file->storeAs('alertes', $fileName, 'public');

                // Ajoutez le chemin d'accès du fichier à la liste des fichiers
                $files[] = $fileName;
            }
        }

        // Mettez à jour la colonne "files" dans la base de données avec les chemins d'accès des fichiers
        $alertes->files = json_encode($files);
        $alertes->save();

        return response()->json([
            'success' => true,
            'message' => 'Votre alerte a été envoyée avec succès!',
            'data' => $alertes
        ], 201);
    }
    
    public function changestate($id,$statut)
    {
        // Récupérer l'alerte à partir de l'ID fourni
        $alerte = Alertes::find($id);
    
        // Vérifier si l'alerte existe
        if (!$alerte) {
            return response()->json([
                'success' => false,
                'message' => 'Alerte introuvable. L\'alerte avec l\'ID spécifié n\'existe pas.'
            ], 404);
        }
    
        // Mettre à jour le statut de l'alerte (ici, on change le statut pour "valide")
        $alerte->statut = $statut;

        
        $alerte->save();
    
        return response()->json([
            'success' => true,
            'redirect' => '/admin/alertes',
            'message' => 'Le statut de l\'alerte a été mis à jour avec succès.',
            'data' => $alerte
        ], 200);
    }
    
    /**
     * Récupérer les 5 dernières alertes.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getLastAlertes()
    {
        // Récupérer les 5 dernières alertes
        $lastAlertes = Alertes::orderBy('created_at', 'desc')->take(5)->get();

        // Retourner les alertes en tant que réponse JSON
        return response()->json([
            'success' => true,
            'data' => $lastAlertes
        ], 200);
    }
}

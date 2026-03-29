<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\ModerateurLoginRequest;
use App\Models\alertLauchers; // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
use App\Http\Requests\CreatalertLauchersRequest; // Il est préférable de suivre les conventions de nommage, utilisez plutôt CreateAlertLaunchersRequest au lieu de CreatalertLauchersRequest

class AlertLaunchersController extends Controller // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLaunchersController au lieu de alertLaunchersController
{


    public function store(CreatalertLauchersRequest $request) // Il est préférable de suivre les conventions de nommage, utilisez plutôt CreateAlertLaunchersRequest au lieu de CreatalertLauchersRequest
    {
        // La validation a déjà été effectuée grâce à la classe de requête.
        // Vous pouvez accéder aux données validées directement à partir de $request.
        $launcher = new AlertLauchers(); // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
        $launcher->phone_number = $request->phone_number;
        $launcher->save();

        Auth::loginUsingId($launcher->alertLauchers); // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers

        return response()->json([
            'success' => true,
            'message' => 'Nouveau lanceur d\'alerte ajouté avec succès!',
            'data' => $launcher // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
        ], 201);
    }

    public function showUserInfo()
    {
        // Vérifier si l'utilisateur est connecté
        if (Auth::check()) {
            // Utilisateur connecté, récupérer l'instance de l'utilisateur
            $user = Auth::uAlertLauchersser();

            // Vous pouvez maintenant accéder aux propriétés de l'utilisateur
            $alertLauncher = $user->alertLauchers; // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
            $phone_number = $user->phone_number;

            // Afficher les informations de l'utilisateur
            return response()->json([
                'success' => true,
                'user_id' => $alertLauncher, // Il est préférable de suivre les conventions de nommage, utilisez plutôt AlertLauncher au lieu de alertLauchers
                'user_phone_number' => $phone_number,
            ]);
        } else {
            // Aucun utilisateur connecté
            return response()->json([
                'success' => false,
                'message' => 'Aucun utilisateur connecté'
            ], 401); // 401 Unauthorized status code pour l'accès non autorisé
        }
    }


    public function changestate($id, $statut)
    {
        // Récupérer l'alerte à partir de l'ID fourni
        $alerte = AlertLauchers::find($id);
    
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
            'redirect' => '/admin/utilisateurs',
            'message' => 'Le statut a été mis à jour avec succès.',
            'data' => $alerte
        ], 200);
    }
    


    public function create(CreatalertLauchersRequest $request)
    {
        // Vérifier si l'utilisateur existe déjà dans la base de données en utilisant le numéro de téléphone
        $user = AlertLauchers::where('phone_number', $request->phone_number)->first();

        if ($user) {
            // L'utilisateur existe déjà, tentons de le connecter
            if (Auth::guard('alertLaucher')->loginUsingId($user->id)) {
                // L'utilisateur est connecté avec succès
                $user = Auth::guard('alertLaucher')->user();

                // Créer le token d'API
                $token = $user->createToken('api-token', ['server:alertLaucher']);

                // Définir la date d'expiration (1 heure à partir de maintenant)
                $expiresAt = now()->addHour();

                // Utiliser le modèle PersonalAccessToken pour définir la date d'expiration
                $personalAccessToken = PersonalAccessToken::findToken($token->plainTextToken);
                $personalAccessToken->forceFill([
                    'expires_at' => $expiresAt,
                ])->save();

                // Enregistrer le token dans la session
                Session::put('api_token', $token->plainTextToken);

                // Utilisez 'intended()' pour obtenir l'URL de la page précédente ou '/' par défaut
                $redirectUrl = redirect()->intended('/')->getTargetUrl();

                return response()->json([
                    'success' => true,
                    'message' => 'Vous êtes maintenant connecté!',
                    'redirect' => $redirectUrl,
                    'token' => $token->plainTextToken,
                ], 201);
            }
        } else {
            // L'utilisateur n'existe pas, créons un nouvel utilisateur
            $launcher = new AlertLauchers();
            $launcher->phone_number = $request->phone_number;
            $launcher->password = bcrypt(''); // Utilisez un mot de passe vide pour le mot de passe par défaut
            $launcher->save();

            // Connecter le nouvel utilisateur
            Auth::guard('alertLaucher')->loginUsingId($launcher->id);

            return response()->json([
                'success' => true,
                'message' => 'Nouveau lanceur d\'alerte ajouté avec succès!',
                'data' => $launcher
            ], 201);
        }
    }
}

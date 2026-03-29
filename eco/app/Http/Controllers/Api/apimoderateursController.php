<?php

namespace App\Http\Controllers\Api;

use App\Models\moderateurs;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\updateProfileRequest;
use App\Http\Requests\ModerateurLoginRequest;
use App\Http\Requests\CreateModerateurRequest;

class apimoderateursController extends Controller
{



    public function store(CreateModerateurRequest $request)
    {
        // Créer un nouvel objet Moderateur avec les données du formulaire
        $moderateur = new moderateurs();
        $moderateur->noms = $request->noms;
        $moderateur->phone_number = $request->phone_number;
        $moderateur->password = Hash::make($request->password); // Hacher le mot de passe avant de l'enregistrer
        $moderateur->groupe_id =  $request->id_groupe; // Hacher le mot de passe avant de l'enregistrer

        // Enregistrer le nouveau modérateur dans la base de données
        $moderateur->save();

        // Retourner une réponse JSON avec le modérateur créé
        return response()->json([
            'success' => true,
            'message' => 'Modérateur créé avec succès!',
            'data' => $moderateur,
        ], 201);
    }



    public function authentificate(ModerateurLoginRequest $request)
    {
        $credentials = $request->only('phone_number', 'password');
        if (Auth::guard('moderateur')->attempt($credentials)) {
            $user = Auth::guard('moderateur')->user();

            // Créer le token d'API
            $token = $user->createToken('api-token', ['server:moderateur']);

            // Définir la date d'expiration (1 heure à partir de maintenant)
            $expiresAt = now()->addHour();

            // Utiliser le modèle PersonalAccessToken pour définir la date d'expiration
            $personalAccessToken = PersonalAccessToken::findToken($token->plainTextToken);
            $personalAccessToken->forceFill([
                'expires_at' => $expiresAt,
            ])->save();

            // Enregistrer le token dans la session
            Session::put('api_token', $token->plainTextToken);

            // Utilisez 'intended()' pour obtenir l'URL de la page précédente ou '/admin' par défaut
            $redirectUrl = redirect()->intended('/prestataires')->getTargetUrl();

            // Utilisez la fonction externe pour obtenir l'URL de redirection appropriée
            $redirectUrl = $this->redirectToDashboard($redirectUrl);


            return response()->json([
                'success' => true,
                'message' => 'Nouvel administrateur ajouté avec succès!',
                'redirect' => $redirectUrl,
                'token' => $token->plainTextToken,
            ], 201);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Identifiant ou mot de passe incorrect',
            ], 401);
        }
    }



    function redirectToDashboard($intended = '/admin')
    {
        // Obtenir le tableau de bord de l'utilisateur connecté
        $dashboard = 'prestataires'; // Remplacez cette ligne par la logique pour récupérer le tableau de bord de l'utilisateur connecté

        // Vérifier si l'URL de redirection appartient au groupe de contrôleurs du dash
        if (strpos($intended, $dashboard) !== false) {
            return $intended;
        }

        // Sinon, retourner l'URL de l'index du tableau de bord par défaut du groupe
        return route($dashboard . '.index');
    }


    public function updateProfile(updateProfileRequest $request)
    {
        // Récupérer l'utilisateur modérateur connecté
        $moderateur = Auth::guard('moderateur')->user();

        // Vérifier si l'ancien mot de passe est saisi et si le mot de passe correspond à l'ancien mot de passe enregistré
        $oldPassword = $request->old_password;
        if (!empty($oldPassword) && Hash::check($oldPassword, $moderateur->password)) {
            // Mettre à jour les données du profil modérateur
            $moderateur->noms = $request->noms;
            $moderateur->phone_number = $request->phone_number;

            // Vérifier si un nouveau mot de passe est saisi et le mettre à jour s'il existe
            $newPassword = $request->password_confirmation;
            if (!empty($newPassword)) {
                $moderateur->password = Hash::make($newPassword);
            }

            // Enregistrer les modifications dans la base de données
            $moderateur->save();

            // Rediriger l'utilisateur vers une page appropriée après la mise à jour du profil
            return response()->json([
                'success' => true,
                'message' => 'Nouvel administrateur ajouté avec succès!',
            ], 201);
        } else {
            // Si l'ancien mot de passe n'est pas correct, rediriger avec un message d'erreur
            // Rediriger l'utilisateur vers une page appropriée après la mise à jour du profil
            return response()->json([
                'success' => false,
                'message' => 'Le mot de passe saisi est incorrect!',
            ], 422);
        }
    }

    public function changestate($id, $statut)
    {
        // Récupérer l'alerte à partir de l'ID fourni
        $alerte = moderateurs::find($id);
    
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
            'redirect' => '/admin/prestataires',
            'message' => 'Le statut a été mis à jour avec succès.',
            'data' => $alerte
        ], 200);
    }
}

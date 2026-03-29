<?php

namespace App\Http\Controllers\Api;

use App\Models\admins;
use Illuminate\Http\Request;
use App\Http\Requests\loginRequest;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\updateAdminProfileRequest;
use App\Http\Requests\CreateAdminsRequest; // Assurez-vous que vous avez le bon fichier de requête (CreateAdminsRequest) importé ici

class CreateAdminsController extends Controller
{
    /**
     * Create a new admin.
     *
     * @param  \App\Http\Requests\CreateAdminsRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(CreateAdminsRequest $request)
    {
        // Créez un nouvel administrateur en utilisant les données validées du formulaire
        $admin = new admins();
        $admin->nom = $request->nom;
        $admin->prenom = $request->prenom;
        $admin->date_naiss = $request->date_naiss;
        $admin->sexe = $request->sexe;
        $admin->localisation = $request->localisation;
        $admin->role = $request->role;
        $admin->email = $request->email;
        $admin->password = bcrypt($request->password); // Assurez-vous que vous avez activé le chiffrement de mot de passe dans le modèle Admin

        // Enregistrez le nouvel administrateur dans la base de données
        $admin->save();

        return response()->json([
            'success' => true,
            'message' => 'Nouvel administrateur ajouté avec succès!',
            'data' => $admin
        ], 201);
    }

    // public function authentificate(loginRequest $request){
    //     $user = admins::where('email', $request->email)->first();

    //     if ($user && Hash::check($request->password, $user->password)) {
    //         $token = $user->createToken(uniqid()); // Remove the second argument (abilities)
    //         return response()->json([
    //             'token' => $token->plainTextToken
    //         ]);
    //     } else {
    //         return json_encode(['message' => 'email ou mot de passe incorrect']);
    //     }
    // }


    public function authentificate(loginRequest $request)
    {
        $credentials = $request->only('email', 'password');
        if (Auth::guard('admin')->attempt($credentials)) {
            $user = Auth::guard('admin')->user();

            // Créer le token d'API
            $token = $user->createToken('api-token', ['server:admin']);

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
            $redirectUrl = redirect()->intended('/admin')->getTargetUrl();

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
                'message' => 'Email ou mot de passe incorrect',
            ], 401);
        }
    }


    function redirectToDashboard($intended = '/admin')
    {
        // Obtenir le tableau de bord de l'utilisateur connecté
        $dashboard = 'admin'; // Remplacez cette ligne par la logique pour récupérer le tableau de bord de l'utilisateur connecté
    
        // Vérifier si l'URL de redirection appartient au groupe de contrôleurs du dash
        if (strpos($intended, $dashboard) !== false) {
            return $intended;
        }
    
        // Sinon, retourner l'URL de l'index du tableau de bord par défaut du groupe
        return route($dashboard . '.index');
    }
    

    public function logout()
    {
        Auth::guard('admin')->logout(); // Déconnecter l'administrateur
        Session::forget('api_token'); // Supprimer le token d'API enregistré dans la session
        Session::flush();

        // Rediriger l'administrateur vers la page de connexion (remplacez '/admin/login' par le chemin de la page de connexion)
        return redirect('/admin/login');
    }


    public function updateProfile(updateAdminProfileRequest $request)
    {
        // Récupérer l'utilisateur modérateur connecté
        $admin = Auth::guard('admin')->user();

        // Vérifier si l'ancien mot de passe est saisi et si le mot de passe correspond à l'ancien mot de passe enregistré
        $oldPassword = $request->old_password;
        if (!empty($oldPassword) && Hash::check($oldPassword, $admin->password)) {
            // Mettre à jour les données du profil modérateur
            $admin->nom = $request->nom;
            $admin->prenom = $request->prenom;
            $admin->date_naiss = $request->date_naiss;
            $admin->sexe = $request->sexe;
            $admin->localisation = $request->localisation;
            $admin->email = $request->email;

            // Vérifier si un nouveau mot de passe est saisi et le mettre à jour s'il existe
            $newPassword = $request->password_confirmation;
            if (!empty($newPassword)) {
                $admin->password = Hash::make($newPassword);
            }

            // Enregistrer les modifications dans la base de données
            $admin->save();

            // Rediriger l'utilisateur vers une page appropriée après la mise à jour du profil
            return response()->json([
                'success' => true,
                'message' => 'Les information pn été mise a jour  avec succès!',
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
        $alerte = admins::find($id);
    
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

    // public function authentificate(loginRequest $request)
    // {
    //     // Vérifiez les identifiants de connexion
    //     if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
    //         // Récupérez l'utilisateur authentifié (administrateur)
    //         $user = Auth::admins();

    //         // Créez un jeton d'accès pour l'utilisateur authentifié
    //         $token = $user->createToken(uniqid());

    //         return response()->json([
    //             'token' => $token->plainTextToken
    //         ]);
    //     } else {
    //         return json_encode(['message' => 'email ou mot de passe incorrect']);
    //     }
    // }


    // 

    // public function authentificate(loginRequest $request)
    // {
    //     // Authentification des administrateurs
    //     if (Auth::guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
    //         // L'authentification a réussi pour les administrateurs
    //         // Vous pouvez maintenant effectuer des opérations supplémentaires si nécessaire

    //         return response()->json([
    //             'message' => 'Authentification réussie pour les administrateurs',
    //             'user' => Auth::guard('admin')->user() // Récupérez les informations de l'administrateur authentifié
    //         ]);
    //     } else {
    //         // L'authentification a échoué pour les administrateurs
    //         return response()->json([
    //             'message' => 'email ou mot de passe incorrect pour les administrateurs'
    //         ], 401); // Utilisez le code d'état 401 (Unauthorized) pour indiquer une authentification incorrecte
    //     }
    // }


    // public function authentificate(loginRequest $request)
    // {
    //     // Authentification des administrateurs
    //     if (auth()->guard('admin')->attempt(['email' => $request->email, 'password' => $request->password])) {
    //         // L'authentification a réussi pour les administrateurs
    //         // Vous pouvez maintenant effectuer des opérations supplémentaires si nécessaire
    //         $request->session()->regenerate();
    //         return response()->json([
    //             'message' => 'Authentification réussie pour les administrateurs',
    //             'user' => auth()->guard('admin')->user() // Récupérez les informations de l'administrateur authentifié
    //         ]);
    //     } else {
    //         // L'authentification a échoué pour les administrateurs
    //         return response()->json([
    //             'message' => 'email ou mot de passe incorrect pour les administrateurs'
    //         ], 401); // Utilisez le code d'état 401 (Unauthorized) pour indiquer une authentification incorrecte
    //     }
    // }
}

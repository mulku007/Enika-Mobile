<?php

namespace App\Http\Controllers\api;

use App\Models\AuthKey;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Laravel\Sanctum\PersonalAccessToken;
use App\Http\Requests\authMinistereRequest;


class apiAuthKeysController extends Controller
{
    public function createOrUpdateAuthKey(Request $request)
    {
        // Vérifier si la table auth_keys est vide
        if (AuthKey::count() === 0) {
            // Si la table est vide, créer un nouvel élément
            $authKey = new AuthKey();
            $authKey->key = Str::random(50); // Génère une clé aléatoire de 30 caractères
            $authKey->device = $request->ip(); // Utilise l'adresse IP de l'appareil
            $authKey->save();

            return response()->json([
                'success' => true,
                'redirect' => '/admin/auth_keys',
                'message' => 'La clé de securité a été crée avec succès.',
                'data' => $authKey
            ], 200);
        } else {
            // Si la table n'est pas vide, récupérer le dernier élément
            $lastAuthKey = AuthKey::latest()->first();

            // Vérifier si le dernier élément a la même clé et le même dispositif
            if ($lastAuthKey->key === $request->input('key') && $lastAuthKey->device === $request->ip()) {

                return response()->json([
                    'success' => true,
                    'redirect' => '/admin/auth_keys',
                    'message' => 'Auth key already exists.',
                ], 200);
            }

            // Ajouter un nouvel élément avec la clé aléatoire et l'adresse IP
            $newAuthKey = new AuthKey();
            $newAuthKey->key = Str::random(50);
            $newAuthKey->device = $request->ip();
            $newAuthKey->save();

            return response()->json([
                'success' => true,
                'redirect' => '/admin/auth_keys',
                'message' => 'La clé de securité a été mise à jour avec succès.',
                'data' => $newAuthKey
            ], 200);
        }
    }

    public function authenticate(Request $request)
    {
        $providedKey = $request->input('key');

        // Vérifiez si la clé et le dispositif correspondent à un enregistrement dans la table
        $authKey = DB::table('auth_keys')
            ->where('key', $providedKey)
            ->first();

        if ($authKey) {
            // Authentification réussie
            return response()->json([
                'success' => true,
                'message' => 'Authentication successful.',
            ], 200);
        } else {
            // Authentification échouée
            return response()->json([
                'success' => false,
                'message' => 'Authentication failed. Invalid key or device.',
            ], 401);
        }
    }



public function authenticates(authMinistereRequest $request)
{
   
    $user = AuthKey::where('key', $request->key)->first();

    // Authentification basée sur la clé
    if ($user) {
        // Vérifiez également le dispositif (adresse IP)
        $user = Auth::guard('ministere')->user();
            // Créer le token d'API
            $token = $user->createToken('api-token', ['server:ministere']);

            // Définir la date d'expiration (1 heure à partir de maintenant)
            $expiresAt = now()->addHour();

            // Utiliser le modèle PersonalAccessToken pour définir la date d'expiration
            $personalAccessToken = PersonalAccessToken::findToken($token->plainTextToken);
            $personalAccessToken->forceFill([
                'expires_at' => $expiresAt,
            ])->save();

            // Enregistrer le token dans la session
            Session::put('api_token', $token->plainTextToken);

            // Utilisez la fonction 'intended()' pour obtenir l'URL de la page précédente ou '/admin' par défaut
            $redirectUrl = redirect()->intended('/ministere')->getTargetUrl();

            // Utilisez la fonction 'redirectToDashboard()' pour obtenir l'URL de redirection appropriée
            $redirectUrl = $this->redirectToDashboard($redirectUrl);

            return response()->json([
                'success' => true,
                'message' => 'Authentification réussie!',
                'redirect' => $redirectUrl,
                'token' => $token->plainTextToken,
            ], 200);
    }

    // En cas d'échec de l'authentification
    return response()->json([
        'success' => false,
        'message' => 'Clé de securité incorrect.',
    ], 401);
}

}

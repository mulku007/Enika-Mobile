<?php

namespace App\Http\Middleware;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Support\Facades\Auth;

class Authenticate extends Middleware
{
    // protected function redirectTo($request)
    // {
    //     // Vérifiez si la requête est destinée à l'API (utilisation de Sanctum)
    //     if ($this->isApiRoute($request)) {
    //         // Si la requête est destinée à l'API, renvoyer une réponse JSON non authentifiée
    //         return response()->json(['error' => 'Unauthenticated.'], 401);
    //     }

    //     // Tableau des préfixes de "dash" et des noms de guards associés
    //     $dashPrefixes = [
    //         'admin' => 'admin',
    //         'prestataires' => 'moderateur',
    //     ];

    //     // Vérifiez si l'utilisateur est connecté pour chaque "dash" de l'application
    //     foreach ($dashPrefixes as $prefix => $guardName) {
    //         if (Str::startsWith($request->path(), $prefix . '/') || Str::startsWith($request->path(), $prefix)) {
    //             // Vérifiez si l'utilisateur est connecté au guard correspondant
    //             if (!auth()->guard($guardName)->check()) {
    //                 // Redirigez l'utilisateur vers la page de connexion du "dash" approprié
    //                 return route($prefix . '.login');
    //             }
    //         }
    //     }

    //     // Si l'utilisateur est déjà connecté, continuez normalement vers la route demandée
    //     return null;
    // }
    protected function redirectTo($request)
    {
        // Vérifiez si la requête est destinée à l'API (utilisation de Sanctum)
        if ($this->isApiRoute($request)) {
            // Si la requête est destinée à l'API, renvoyer une réponse JSON non authentifiée
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        // Tableau des préfixes de "dash" et des noms de guards associés
        $dashPrefixes = [
            'prestataires' => 'moderateur',
        ];
        // $dashPrefixes = [
        //     'prestataires' => 'moderateur',
        //     'admin' => 'admin',
        // ];

        // Variables pour stocker les informations sur le dash non authentifié
        $unauthenticatedDash = null;
        $unauthenticatedGuard = null;

        // Vérifiez si l'utilisateur est connecté pour le "dash" demandé
        foreach ($dashPrefixes as $prefix => $guardName) {
            if (Str::startsWith($request->path(), $prefix . '/') || Str::startsWith($request->path(), $prefix)) {
                // Vérifiez si l'utilisateur est connecté au guard correspondant
                if (!Auth::guard($guardName)->user()) {
                    // L'utilisateur n'est pas connecté au guard, on sauvegarde le dash et le guard correspondant
                    $unauthenticatedDash = $prefix;
                    $unauthenticatedGuard = $guardName;
                    // break; // On sort de la boucle dès qu'on trouve un dash non authentifié
                }
            }
        }

        // Si on a détecté un dash non authentifié, on redirige l'utilisateur vers la page de connexion appropriée
        if (isset($unauthenticatedDash) && isset($unauthenticatedGuard)) {
            return route($unauthenticatedDash . '.login');
        }

        // Si l'utilisateur n'est pas autorisé à accéder au "dash" demandé, redirigez-le vers une page appropriée
        return null; // Laissez Laravel continuer normalement
    }




    /**
     * Vérifie si la requête est destinée à une route de l'API.
     */
    protected function isApiRoute($request)
    {
        return Route::is('sanctum.*') || $request->is('api/*');
    }
}

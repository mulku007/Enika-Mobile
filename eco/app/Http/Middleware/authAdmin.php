<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Route; // Ajout de l'import pour la classe Route
use Illuminate\Support\Str; // Ajout de l'import pour la classe Str
use Illuminate\Support\Facades\Auth;

class AuthAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifiez si la requête est destinée à l'API (utilisation de Sanctum)
        if ($this->isApiRoute($request)) {
            // Si la requête est destinée à l'API, renvoyer une réponse JSON non authentifiée
            return response()->json(['error' => 'Unauthenticated.'], 401);
        }

        // Tableau des préfixes de "dash" et des noms de guards associés
        $dashPrefixes = [
            'admin' => 'admin',
        ];

        // Variables pour stocker les informations sur le dash non authentifié
        $unauthenticatedDash = null;
        $unauthenticatedGuard = null;

        // Vérifiez si l'utilisateur est connecté pour le "dash" demandé
        foreach ($dashPrefixes as $prefix => $guardName) {
            if (Str::startsWith($request->path(), $prefix . '/') || Str::startsWith($request->path(), $prefix)) {
                // Vérifiez si l'utilisateur est connecté au guard correspondant
                if (!Auth::guard($guardName)->check()) {
                    // L'utilisateur n'est pas connecté au guard, on sauvegarde le dash et le guard correspondant
                    $unauthenticatedDash = $prefix;
                    $unauthenticatedGuard = $guardName;
                    break; // On sort de la boucle dès qu'on trouve un dash non authentifié
                }
            }
        }

       

        // Si on a détecté un dash non authentifié, on redirige l'utilisateur vers la page de connexion appropriée
        if ($unauthenticatedDash !== null && $unauthenticatedGuard !== null) {
            return redirect()->route($unauthenticatedDash . '.login');
        }

        // Si l'utilisateur n'est pas autorisé à accéder au "dash" demandé, redirigez-le vers une page appropriée
        return $next($request);
    }

    /**
     * Vérifie si la requête est destinée à une route de l'API.
     */
    protected function isApiRoute($request)
    {
        return Route::is('sanctum.*') || $request->is('api/*');
    }
}

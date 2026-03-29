<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAdminAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifier si l'administrateur est déjà authentifié
        if (Auth::guard('admin')->check()) {
            return redirect()->intended('/admin'); // Remplacez '/admin' par le chemin de la page où vous souhaitez rediriger les administrateurs déjà authentifiés
        }

        return $next($request);
    }
}

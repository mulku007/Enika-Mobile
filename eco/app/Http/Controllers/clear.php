<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class clear extends Controller
{
    //

    public function checkAlertLauncher()
    {
        // Récupère l'utilisateur connecté au guard 'alertLaucher'
        $client = Auth::guard('alertLaucher')->user();
        $connected = false;

        // Vérifie si le modérateur est lié à un groupe
        if ($client) {
            // Récupère le groupe associé au modérateur (vous devrez remplacer 'user_group' par le nom de la relation de votre modèle User)

            // Modificateur lié à un groupe
            $connected = true;
        }

        return $connected;
    }

    public function logout(Request $request)
    {
        Auth::guard('alertLaucher')->logout(); // Déconnecter l'administrateur

        // Rediriger l'administrateur vers la page de connexion (remplacez '/admin/login' par le chemin de la page de connexion)
        return redirect('/');
    }

    public function signaler(Request $request):View
    {
        return view('welcome',[
            'statut' => $this->checkAlertLauncher()
        ]);
    }

}

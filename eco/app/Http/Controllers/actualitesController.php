<?php

namespace App\Http\Controllers;

use App\Models\actualities;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class actualitesController extends Controller
{
    // creation du controller index pour afficher la liste des actualités 
    public function index(): View
    {

        return view('actualites.index', [
            'lastActualities' => actualities::orderBy('created_at', 'desc')->take(10)->get(),
            'statut' => $this->checkAlertLauncher()
        ]);
    }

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
}

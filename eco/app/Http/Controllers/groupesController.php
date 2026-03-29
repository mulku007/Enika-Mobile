<?php

namespace App\Http\Controllers;

use App\Models\groupes;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class groupesController extends Controller
{
    // creation du controller index pour afficher la liste des groupes 
    public function index(): View
    {
        return view('groupes.index',[
            'teams' => groupes::all(),
            'statut' => $this->checkAlertLauncher()
        ]);
    }

    
    // Fonction pour afficher les détails d'un groupe en utilisant son slug et son ID
  // Fonction pour afficher les détails d'un groupe en utilisant le slug et l'ID
  public function showGroupDetails($slug, $id): View
  {
      // Re-construire le slug en utilisant le nom du groupe (remplacer les espaces par des tirets)
      $slug = strtolower(str_replace('-', ' ', $slug));

      // Récupérer les détails du groupe à partir du slug et de l'ID fournis
      $groupe = groupes::where('nom', $slug)->where('id_groupe', $id)->first();

      // Vérifier si le groupe existe
      if (!$groupe) {
          abort(404, "Le groupe n'a pas été trouvé.");
      }

      // Passer les détails du groupe à la vue "groupes.adhesion"
      return view('groupes.adhesion', [
          'groupe' => $groupe,
          'id' => $id,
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


    public function joinTeamRequest(): View {

        return view('groupes.adhesion');

    }

    public function createTeamRequest(): View {

        return view('groupes.demandes',[
          'statut' => $this->checkAlertLauncher()

        ]);

    }
}

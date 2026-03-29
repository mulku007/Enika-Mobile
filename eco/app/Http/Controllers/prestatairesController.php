<?php

namespace App\Http\Controllers;

use App\Models\alertes;
use App\Models\groupes;
use App\Models\actualities;
use Illuminate\Http\Request;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use App\Models\adhesions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class prestatairesController extends Controller
{
    /**
     * Récupère le groupe associé au modérateur connecté.
     *
     * @return mixed
     */
    private function getGroupeFromModerateur()
    {
        $moderateur = auth()->user();

        // Vérifie si le modérateur est lié à un groupe
        if ($moderateur->groupe_id) {
            // Récupère le groupe associé au modérateur
            return groupes::find($moderateur->groupe_id);
        }

        return null; // Aucun groupe associé au modérateur
    }

    public function index(): View
    {
        // Session::flush();
        // Obtenir l'instance de l'utilisateur actuellement connecté
        $ordures =  $this->countAlertesByType('Ordures');
        $caniveaux_bouches =  $this->countAlertesByType('Caniveaux bouchés');
        $eaux_des_regards =  $this->countAlertesByType('Eaux des Regards');
        $autres =  $this->countAlertesByType('Autres');

        $groupe = $this->getGroupeFromModerateur();

        $countTask =  alertes::where('groupe_id', $groupe['id_groupe'])->count();

        $countGroupDetails = $this->countGroupDetails($groupe->id_groupe);

        return view('prestataires.index', [
            'ordures' =>  $ordures,
            'autres' =>  $autres,
            'caniveaux_bouches' => $caniveaux_bouches,
            'eaux_des_regards' => $eaux_des_regards,
            'groupe' => $groupe,
            'countTask' => $countTask,
            'countGroupDetails' => $countGroupDetails,
            'activities' => alertes::orderBy('created_at', 'desc')->where('groupe_id', $groupe['id_groupe'])->take(3)->get()
        ]);
    }


    public function activites(): View
    {
        // Session::flush();
        // Obtenir l'instance de l'utilisateur actuellement connecté

        $groupe = $this->getGroupeFromModerateur();

        $countTask =  alertes::where('groupe_id', $groupe['id_groupe'])->count();

        $countGroupDetails = $this->countGroupDetails($groupe->id_groupe);

        return view('prestataires.activites', [
            'groupe' => $groupe,
            'countTask' => $countTask,
            'countGroupDetails' => $countGroupDetails,
            'activities' => alertes::orderBy('created_at', 'desc')->where('groupe_id', $groupe['id_groupe'])->get()
        ]);
    }


    public function login(): View
    {
        return view('prestataires.login');
    }

    public function account(): View
    {
        $moderateur = auth()->user();

        return view('prestataires.profile', [
            'moderateur' => $moderateur
        ]);
    }

    public function task($slug, $id): View
    {
        // Re-construire le slug en utilisant le nom du groupe (remplacer les espaces par des tirets)
        $slug = strtolower(str_replace('-', ' ', $slug));

        // Récupérer les détails du groupe à partir du slug et de l'ID fournis
        $alerte = alertes::where('type_alerte', $slug)->where('id_alertes', $id)->first();

        // Vérifier si le groupe existe
        if (!$alerte) {
            abort(404, "Acune alerte atrouvé.");
        }

        // Passer les détails du groupe à la vue "groupes.adhesion"
        return view('prestataires.taches', [
            'alerte' => $alerte,
            'id' => $id
        ]);
    }

    public function team(): View
    {
        $groupe = $this->getGroupeFromModerateur();

        $memberswaiting = adhesions::where('groupe_id', $groupe->id_groupe)->where('statut', 'en attente')->get();
        $members = adhesions::where('groupe_id', $groupe->id_groupe)->where('statut', 'approuvé')->get();
        return view('prestataires.equipe', [
            'memberswaiting' => $memberswaiting,
            'members' => $members
        ]);
    }

    public function alerts(): View
    {
        return view('prestataires.alertes', [
            'lastAlertes' => alertes::orderBy('created_at', 'desc')->where('statut', 'en attente')->get(),
            'countwaiting' => alertes::where('statut', 'en attente')->count()
        ]);
    }

    public function actualities(): View
    {
        $groupe = $this->getGroupeFromModerateur();

        $actualities = actualities::where('groupe_id', $groupe->id_groupe)->get();
        $countactualities = actualities::where('groupe_id', $groupe->id_groupe)->count();
        return view('prestataires.actualites', [
            'actualities' => $actualities,
            'countactualities' => $countactualities
        ]);
    }

    public function createactualities(): View
    {
        $groupe = $this->getGroupeFromModerateur();
        return view('prestataires.createactualites', [
            'id' => $groupe->id_groupe
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('moderateur')->logout(); // Déconnecter l'administrateur

        // Rediriger l'administrateur vers la page de connexion (remplacez '/admin/login' par le chemin de la page de connexion)
        return redirect('/prestataires/login');
    }

    /**
     * Compter le nombre d'alertes par type.
     *
     * @param string $type_alerte Le type d'alerte à compter
     * @return mixed
     */
    public function countAlertesByType($type_alerte)
    {
        // Récupérer le nombre d'alertes pour le type_alerte spécifié
        $alertesCounts = Alertes::select(\DB::raw('count(*) as count'))
            ->where('type_alerte', $type_alerte)
            ->first();

        // Retourner le nombre d'alertes pour le type d'alerte spécifié
        return $alertesCounts['count'];
    }



    public function countGroupDetails($id_groupe)
    {
        // Compter le nombre de membres du groupe
        $nombreMembres = adhesions::where('groupe_id', $id_groupe)->where('statut', 'approuvé')->count();

        // Compter le nombre d'actualités du groupe
        $nombreActualites = actualities::where('groupe_id', $id_groupe)->count();

        // Compter le nombre de demandes d'adhésion en attente pour le groupe
        $nombreAdhesionsEnAttente = adhesions::where('groupe_id', $id_groupe)->where('statut', 'en attente')->count();

        return [
            'nombreMembres' => $nombreMembres,
            'nombreActualites' => $nombreActualites,
            'nombreAdhesionsEnAttente' => $nombreAdhesionsEnAttente,
        ];
    }


    public function validemember($id)
    {
        // Trouver l'enregistrement d'adhésion correspondant par son ID
        $adhesion = adhesions::where('id_adhesion', $id)->first();

        // Vérifier si l'adhésion existe
        if (!$adhesion) {
            // Gérer le cas où l'adhésion n'existe pas (par exemple, afficher un message d'erreur)
            return abort(404);
        }

        // Mettre à jour le statut de l'adhésion
        $adhesion->statut = 'approuvé';
        $adhesion->save();

        // Rediriger l'utilisateur vers une page appropriée après la mise à jour
        return redirect()->route('prestataires.equipe');
    }

    public function deniedmember($id)
    {
        // Trouver l'enregistrement d'adhésion correspondant par son ID
        $adhesion = adhesions::where('id_adhesion', $id)->first();

        // Vérifier si l'adhésion existe
        if (!$adhesion) {
            // Gérer le cas où l'adhésion n'existe pas (par exemple, afficher un message d'erreur)
            return abort(404);
        }

        // Mettre à jour le statut de l'adhésion
        $adhesion->statut = 'refusé';
        $adhesion->save();

        // Rediriger l'utilisateur vers une page appropriée après la mise à jour
        return redirect()->route('prestataires.equipe');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\admins;
use App\Models\alertes;
use App\Models\AuthKey;
use App\Models\groupes;
use App\Models\demandes;
use App\Models\actualities;
use App\Models\moderateurs;
use Illuminate\Http\Request;
use App\Models\alertLauchers;
use App\Http\Requests\loginRequest;
use Illuminate\Contracts\View\View;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Session;

class adminController extends Controller
{
    public function index(): View
    {
        // dd(Session::get('api_token'));

        // Session::flush();

        $alertes = Alertes::whereIn('statut', ['en attente', 'valide'])->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.index', [
            'lastAlertes' => $alertes,
            'countwaiting' => Alertes::where('statut', 'en attente')->count(),
            'countuser' => alertLauchers::count(),
            'countprestataires' => moderateurs::count(),
        ]);
    }

    public function login(): View
    {

        // dd(Auth::guard('admin')->check());

        return view('admin.login');
    }

    public function profile(): View
    {
        $profile = auth()->user();

        return view('admin.profile', [
            'profile' => $profile
        ]);
    }

    public function users(): View
    {
        return view('admin.utilisateurs', [
            'users' => alertLauchers::all()
        ]);
    }

    public function teams(): View
    {
        return view('admin.groupes', [
            'teams' => groupes::all()
        ]);
    }

    public function admins(): View
    {
        return view('admin.admins', [
            'admins' => admins::all()
        ]);
    }
    public function service_providers(): View
    {
        return view('admin.prestataires', [
            'moderateurs' => moderateurs::all()
        ]);
    }

    public function actualities(): View
    {
        return view('admin.actualites', [
            'actualities' => actualities::all()
        ]);
    }

    public function alert(): View
    {
        $alertes = Alertes::whereIn('statut', ['en attente', 'valide'])->get();

        return view('admin.alertes', [
            'alertes' => $alertes
        ]);
    }

    public function archive_alertes(): View
    {
        $alertes = Alertes::whereIn('statut', ['traitée', 'delete'])->get();

        return view('admin.archivealertes', [
            'alertes' => $alertes
        ]);
    }

    public function request(): View
    {
        return view('admin.demandes', [
            'demandes' => demandes::all()
        ]);
    }

    public function auth_keys(): View
    {
        $lastAuthKey = AuthKey::latest()->first();
        
    // Passer le dernier enregistrement à la vue admin.auth_keys
    return view('admin.auth_keys', [
        'lastAuthKey' => $lastAuthKey,
    ]);
    }
    


    public function logout(Request $request)
    {
        Auth::guard('admin')->logout(); // Déconnecter l'administrateur

        // Rediriger l'administrateur vers la page de connexion (remplacez '/admin/login' par le chemin de la page de connexion)
        return redirect('/admin/login');
    }
}

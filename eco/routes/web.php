<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $client = Auth::guard('alertLaucher')->user();
    $connected = false;
    // Vérifie si le modérateur est lié à un groupe
    if ($client) {
        // Récupère le groupe associé au modérateur
        $connected = true; // Aucun groupe associé au modérateur
    }

    return view('groupes.demo', [
        'statut' => $connected
    ]);
});

Route::get('/logout', [App\Http\controllers\clear::class, 'logout'])->name('logout');
Route::get('/signaler', [App\Http\controllers\clear::class, 'signaler'])->name('signaler');


// le routeur des actualités : Site

Route::prefix('groupes')->name('groupes.')->controller(App\Http\Controllers\groupesController::class)->group(function () {
    // Définissez ici vos routes pour le groupe "groupes"

    Route::get('/', 'index')->name('index');
    Route::get('/{slug}-{id}', 'showGroupDetails')
        ->where([
            'slug' => '[a-zA-Z0-9-_]+', // Vérification pour le slug : caractères alphanumériques, tirets et underscores
            'id' => '[a-zA-Z0-9]+' // Vérification pour l'id : lettres et chiffres
        ])
        ->name('details');
    Route::get('/demandes', 'createTeamRequest')->name('demandes');
    Route::get('/adhesion', 'joinTeamRequest')->name('adhesion');
});

// le routeur des actualités : Site

Route::prefix('actualites')->name('actualites.')->controller(App\Http\Controllers\actualitesController::class)->group(function () {
    Route::get('/', 'index')->name('index');
});


// Le routeur des prestataires
Route::prefix("prestataires")->name('prestataires.')->controller(App\Http\Controllers\prestatairesController::class)->group(function () {

    Route::get('/login', 'login')->name('login');
});

// Le routeur des prestataires
Route::prefix("prestataires")->name('prestataires.')->controller(App\Http\Controllers\prestatairesController::class)->middleware('auth:sanctum')->group(function () {
    // Route::get('/login', 'login')->name('login');

    Route::get('/', 'index');
    Route::get('/logout', 'logout')->name('logout');
    Route::get('/profile', 'account')->name('profile');
    Route::get('/equipe', 'team')->name('equipe');
    Route::get('/alertes', 'alerts')->name('alertes');
    Route::get('/activites', 'activites')->name('activites');
    Route::get('/actualites', 'actualities')->name('actualites');
    Route::get('/createactualites', 'createactualities')->name('createactualites');
    

    // Les routeurs à parametre

    Route::get('/{slug}-{id}', 'task')
        ->where([
            'slug' => '[a-zA-Z0-9-_]+', // Vérification pour le slug : caractères alphanumériques, tirets et underscores
            'id' => '[a-zA-Z0-9]+' // Vérification pour l'id : lettres et chiffres
        ])
        ->name('taches');
   
    Route::get('/validemember/{id}', 'validemember')->where([
        'id' => '[a-zA-Z0-9]+' // Vérification pour l'id : lettres et chiffres
    ])->name('validemember');
    Route::get('/deniedmember/{id}', 'deniedmember')->where([
        'id' => '[a-zA-Z0-9]+' // Vérification pour l'id : lettres et chiffres
    ])->name('deniedmember');

   
});


// le routeur du ministere 

Route::prefix('ministere')->name('ministere.')->controller(App\Http\Controllers\ministereController::class)->group(function () {
    Route::get('/', 'index');
    Route::get('/authentification', 'auth')->name('authentification');
});



// les routes pour les admins

Route::prefix('admin')->name('admin.')->controller(App\http\controllers\adminController::class)->middleware('admin.guest')->group(function () {
    Route::get('/login', 'login')->name('login');
});


// Routes pour les admins
Route::prefix('admin')->name('admin.')->middleware('admin.auth')->group(function () {
    Route::get('/', [App\http\controllers\adminController::class, 'index'])->name('index');
    Route::get('/logout', [App\Http\controllers\adminController::class, 'logout'])->name('logout');

    // Routes protégées pour les admins authentifiés (peu importe l'authentification par API ou par web)
    Route::get('/utilisateurs', [App\http\controllers\adminController::class, 'users'])->name('utilisateurs');
    Route::get('/profile', [App\http\controllers\adminController::class, 'profile'])->name('profile');
    Route::get('/groupes', [App\http\controllers\adminController::class, 'teams'])->name('groupes');
    Route::get('/admins', [App\http\controllers\adminController::class, 'admins'])->name('admins');
    Route::get('/prestataires', [App\http\controllers\adminController::class, 'service_providers'])->name('prestataires');
    Route::get('/actualites', [App\http\controllers\adminController::class, 'actualities'])->name('actualites');
    Route::get('/alertes', [App\http\controllers\adminController::class, 'alert'])->name('alertes');
    Route::get('/archive_alertes', [App\http\controllers\adminController::class, 'archive_alertes'])->name('archive_alertes');
    Route::get('/demandes', [App\http\controllers\adminController::class, 'request'])->name('demandes');
    Route::get('/auth_keys', [App\http\controllers\adminController::class, 'auth_keys'])->name('auth_keys');
});

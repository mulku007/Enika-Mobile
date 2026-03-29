<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\demandesController;
use App\Http\Controllers\Api\apiGroupeController;
use App\Http\Controllers\Api\apiAlertesController;
use App\Http\Controllers\api\apiAuthKeysController;
use App\Http\Controllers\Api\apiAdhesionsController;
use App\Http\Controllers\Api\CreateAdminsController;
use App\Http\Controllers\Api\alertLaunchersController;
use App\Http\Controllers\Api\apiActualitiesController;
use App\Http\Controllers\Api\apimoderateursController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/



Route::prefix('alertLauncher')->controller(alertLaunchersController::class)->group(function () {
    Route::get('/', 'showUserInfo');
    // creation des utilisateurs des lanceurs d'alertes
    Route::post('/create', 'create');
    Route::put('/changestate/{id}/{statut}', 'changestate')->name('changestate');

});


Route::prefix('demandes')->controller(demandesController::class)->group(function () {
    Route::post('/create', 'store');
});


Route::prefix('Keysecure')->controller(apiAuthKeysController::class)->group(function () {
    Route::post('/generateKey', 'createOrUpdateAuthKey')->name('createOrUpdateAuthKey');
    Route::post('/authKey', 'authenticates')->name('authKey');

});


Route::prefix('alertes')->controller(apiAlertesController::class)->group(function () {
    Route::post('/create', 'create');
    Route::get('/fetch', 'index');
    Route::get('/last', 'getLastAlertes');
    Route::put('/changestate/{id}/{statut}', 'changestate')->name('changestate');
});



Route::prefix('admins')->controller(CreateAdminsController::class)->group(function () {

    Route::post('/create', 'store');
    Route::post('/login', 'authentificate');
    Route::post('/update', 'updateProfile');
    Route::put('/changestate/{id}/{statut}', 'changestate')->name('changestate');


});




Route::prefix('adhesions')->controller(apiAdhesionsController::class)->group(function () {

    Route::post('/create', 'store');
});


Route::prefix('groupes')->controller(apiGroupeController::class)->group(function () {

    Route::post('/create', 'store');
    Route::put('/changestate/{id}/{statut}', 'changestate')->name('changestate');

});


Route::prefix('moderateur')->controller(apimoderateursController::class)->group(function () {

    Route::post('/create', 'store');
    Route::post('/login', 'authentificate');
    Route::post('/update', 'updateProfile');
    Route::put('/changestate/{id}/{statut}', 'changestate')->name('changestate');

});



Route::prefix('actualities')->controller(apiActualitiesController::class)->group(function () {

    Route::post('/create', 'store');
    Route::delete('/delete/{id}', 'delete')->name('actualities.delete');

});


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

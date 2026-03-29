<?php

use Laravel\Sanctum\Sanctum;

return [

    /*
|--------------------------------------------------------------------------
| Domaines avec État
|--------------------------------------------------------------------------
|
| Les requêtes provenant des domaines / hôtes suivants recevront des cookies
| d'authentification avec état pour l'API. En règle générale, cela devrait inclure
| vos domaines locaux et de production qui accèdent à votre API via une application frontend SPA.
|
*/

    'stateful' => explode(',', env('SANCTUM_STATEFUL_DOMAINS', sprintf(
        '%s%s',
        'localhost,localhost:3000,127.0.0.1,127.0.0.1:8000,::1',
        Sanctum::currentApplicationUrlWithPort()
    ))),

    /*
    |--------------------------------------------------------------------------
    | Gardes Sanctum
    |--------------------------------------------------------------------------
    |
    | Cet tableau contient les gardes d'authentification qui seront vérifiées lorsque
    | Sanctum tente d'authentifier une requête. Si aucun de ces gardes
    | n'est capable d'authentifier la requête, Sanctum utilisera le jeton Bearer
    | présent dans une requête entrante pour l'authentification.
    |
    */

    'guard' => ['web','admin','moderateur'],

  /*
    |--------------------------------------------------------------------------
    | Durée d'expiration en minutes
    |--------------------------------------------------------------------------
    |
    | Cette valeur contrôle le nombre de minutes jusqu'à ce qu'un jeton émis soit
    | considéré comme expiré. Si cette valeur est null, les jetons d'accès personnels
    | n'expirent pas. Cela n'affecte pas la durée de vie des sessions de première partie.
    |
    */


    'expiration' => 60,

    /*
    |--------------------------------------------------------------------------
    | Middleware Sanctum
    |--------------------------------------------------------------------------
    |
    | Lors de l'authentification de votre SPA de première partie avec Sanctum, vous devrez
    | personnaliser certains des middlewares utilisés par Sanctum lors du traitement de la
    | requête. Vous pouvez modifier les middlewares listés ci-dessous selon vos besoins.
    |
    */

    'middleware' => [
        'verify_csrf_token' => App\Http\Middleware\VerifyCsrfToken::class,
        'encrypt_cookies' => App\Http\Middleware\EncryptCookies::class,
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Server Requirements
    |--------------------------------------------------------------------------
    |
    | This is the default Laravel server requirements, you can add as many
    | as your application require, we check if the extension is enabled
    | by looping through the array and run "extension_loaded" on it.
    |
    */
    'core' => [
        'minPhpVersion' => '8.4'
    ],

    'requirements' => [
        'curl',
        'ldap',
        'mbstring',
        'pdo_mysql',
        'xml',
        'gd',
        'fileinfo'
    ],

    /*
    |--------------------------------------------------------------------------
    | Folders Permissions
    |--------------------------------------------------------------------------
    |
    | This is the default Laravel folders permissions, if your application
    | requires more permissions just add them to the array list bellow.
    |
    */
    'permissions' => [
        '.env'                          => '775',
        'storage'                       => '775',
        'storage/app/'                  => '775',
        'storage/framework/'            => '775',
        'storage/logs/'                 => '775',
        'bootstrap/cache/'              => '775',
        'public/booked/logs'            => '775',
        'public/booked/Web/cfms_logs'   => '775'
    ],
     /*
    |--------------------------------------------------------------------------
    | Étapes de l'installateur
    |--------------------------------------------------------------------------
    |
    | Chaque entrée crée une route GET et une pastille dans la barre
    | d'avancement de master.blade.php. L'ordre du tableau = l'ordre d'affichage.
    |
    | - key      : nom de la route (ex. route('LaravelEasyInstaller::license'))
    | - uri      : chemin de l'URL (relatif au préfixe "install")
    | - action   : [ClasseDuControleur::class, 'methode']
    | - icon     : classe CSS de l'icône dans la barre d'étapes
    |
    | Vous pouvez ajouter autant d'étapes que nécessaire, y compris des
    | contrôleurs de VOTRE application (namespace App\...).
    |
    */

    'steps' => [
        [
            'key'    => 'welcome',
            'uri'    => '/',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\WelcomeController::class, 'welcome'],
            'icon'   => 'welcome',
        ],
        [
            'key'    => 'requirements',
            'uri'    => 'requirements',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\RequirementsController::class, 'requirements'],
            'icon'   => 'requirements',
        ],
        [
            'key'    => 'permissions',
            'uri'    => 'permissions',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\PermissionsController::class, 'permissions'],
            'icon'   => 'permissions',
        ],
        [
            'key'    => 'environment',
            'uri'    => 'environment',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\EnvironmentController::class, 'environment'],
            'icon'   => 'update',
        ],
        [
            'key'    => 'database',
            'uri'    => 'database',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'database'],
            'icon'   => 'database',
        ],

        // ----- Vos étapes personnalisées : ajoutez simplement des entrées ici -----
        // [
        //     'key'    => 'license',
        //     'uri'    => 'license',
        //     'action' => [\App\Http\Controllers\Installer\LicenseController::class, 'show'],
        //     'icon'   => 'database', // ou votre propre classe d'icône
        // ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Routes annexes (sans pastille dans la barre d'étapes)
    |--------------------------------------------------------------------------
    |
    | Mêmes champs que "steps", mais rien ne s'affiche dans master.blade.php.
    |
    */

    'extra_routes' => [
        [
            'key'    => 'environmentSave',
            'uri'    => 'environment/save',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\EnvironmentController::class, 'save'],
        ],
        [
            'key'    => 'final',
            'uri'    => 'final',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\FinalController::class, 'finish'],
        ],
    ],
];

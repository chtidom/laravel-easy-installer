<?php

use Chtidom\LaravelEasyInstaller\Controllers\DatabaseController;
use Chtidom\LaravelEasyInstaller\Controllers\EnvironmentController;
use Chtidom\LaravelEasyInstaller\Controllers\LdapController;
use Chtidom\LaravelEasyInstaller\Controllers\MailController;
use Chtidom\LaravelEasyInstaller\Controllers\PermissionsController;
use Chtidom\LaravelEasyInstaller\Controllers\RequirementsController;
use Chtidom\LaravelEasyInstaller\Controllers\SettingsController;
use Chtidom\LaravelEasyInstaller\Controllers\WelcomeController;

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
    | Étapes de l'installeur
    |--------------------------------------------------------------------------
    |
    | Chaque entrée crée une route GET et une pastille dans la barre
    | d'avancement de master.blade.php. L'ordre du tableau = l'ordre d'affichage.
    |
    | - key      : nom de la route (ex. route('LaravelEasyInstaller::license'))
    | - uri      : chemin de l'URL (relatif au préfixe "install")
    | - action   : [ClasseDuControleur::class, 'methode']
    | - icon     : classe CSS de l'icône dans la barre d'étapes
    | - tooltip  : texte du tooltip
    | - showLink : boolen ou tableau des steps à avoir accompli pour afficher le lien
    |
    | Vous pouvez ajouter autant d'étapes que nécessaire, y compris des
    | contrôleurs de VOTRE application (namespace App\...).
    |
    */

    'steps' => [
        [
            'key'       => 'welcome',
            'uri'       => '/',
            'action'    => [WelcomeController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-info',
            'tooltip'   => null,
            'showLink'  => false,
        ],
        [
            'key'       => 'requirements',
            'uri'       => 'requirements',
            'action'    => [RequirementsController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-list-check',
            'tooltip'   => 'requirements.title',
            'showLink'  => true,
        ],
        [
            'key'       => 'permissions',
            'uri'       => 'permissions',
            'action'    => [PermissionsController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-pen-to-square',
            'tooltip'   => 'permissions.title',
            'showLink'  => [
                'requirements',
            ]
        ],
        [
            'key'       => 'environment',
            'nextRoute' => 'settings',
            'uri'       => 'environment',
            'action'    => [EnvironmentController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-house-laptop',
            'tooltip'   => 'environment.title',
            'showLink'  => [
                'requirements',
                'permissions'
            ]
        ],
        [
            'key'       => 'settings',
            'nextRoute' => 'database',
            'uri'       => 'settings',
            'action'    => [SettingsController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-gears',
            'tooltip'   => 'settings.title',
            'showLink'  => [
                'requirements',
                'permissions',
                'environment'
            ]
        ],
        [
            'key'       => 'database',
            'nextRoute' => 'ldap',
            'uri'       => 'database',
            'action'    => [DatabaseController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-database',
            'tooltip'   => 'database.title',
            'showLink'  => [
                'requirements',
                'permissions',
                'environment',
                'settings'
            ]
        ],
        [
            'key'       => 'ldap',
            'nextRoute' => 'mail',
            'uri'       => 'ldap',
            'action'    => [LdapController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-address-book',
            'tooltip'   => 'ldap.title',
            'showLink'  => [
                'requirements',
                'permissions',
                'environment',
                'settings'
            ]
        ],
        [
            'key'       => 'mail',
            'nextRoute' => 'final',
            'uri'       => 'mail',
            'action'    => [MailController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-envelopes-bulk',
            'tooltip'   => 'mail.title',
            'showLink'  => [
                'requirements',
                'permissions',
                'environment',
                'settings'
            ]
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
            'method' => "post"
        ],
        [
            'key'    => 'settingsSave',
            'uri'    => 'settings/save',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\SettingsController::class, 'save'],
            'method' => "post"
        ],
        [
            'key'    => 'databaseSave',
            'uri'    => 'database/save',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'save'],
            'method' => "post"
        ],
        [
            'key'    => 'databaseTest',
            'uri'    => 'database/test',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'test'],
            'method' => "post"
        ],
        [
            'key'    => 'databaseCreate',
            'uri'    => 'database/create',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'createDatabases'],
            'method' => "post"
        ],
        [
            'key'    => 'databaseStatus',
            'uri'    => 'database/status',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'databasesStatus'],
            'method' => "get"
        ],
        [
            'key'    => 'databaseReset',
            'uri'    => 'database/reset',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\DatabaseController::class, 'databasesReset'],
            'method' => "post"
        ],
        [
            'key'    => 'ldapSave',
            'uri'    => 'ldap/save',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\LdapController::class, 'save'],
            'method' => "post"
        ],
         [
            'key'    => 'ldapTest',
            'uri'    => 'ldap/test',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\LdapController::class, 'test'],
            'method' => "post"
        ],
        [
            'key'    => 'mailSave',
            'uri'    => 'mail/save',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\MailController::class, 'save'],
            'method' => "post"
        ],
        [
            'key'    => 'mailTest',
            'uri'    => 'mail/test',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\MailController::class, 'test'],
            'method' => "post"
        ],
        [
            'key'    => 'final',
            'uri'    => 'final',
            'action' => [\Chtidom\LaravelEasyInstaller\Controllers\FinalController::class, 'finish'],
            'method' => "get"
        ],
    ],
];

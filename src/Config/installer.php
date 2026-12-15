<?php

use Chtidom\LaravelEasyInstaller\Controllers\DatabaseController;
use Chtidom\LaravelEasyInstaller\Controllers\EnvironmentController;
use Chtidom\LaravelEasyInstaller\Controllers\MailController;
use Chtidom\LaravelEasyInstaller\Controllers\PermissionsController;
use Chtidom\LaravelEasyInstaller\Controllers\RequirementsController;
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
        'welcome' => [
            'uri'       => '/',
            'action'    => [WelcomeController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-info',
            'tooltip'   => null,
            'showLink'  => false,
        ],
        'requirements' => [
            'uri'       => 'requirements',
            'action'    => [RequirementsController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-list-check',
            'tooltip'   => 'requirements.title',
            'showLink'  => true,
        ],
        'permissions' => [
            'uri'       => 'permissions',
            'action'    => [PermissionsController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-pen-to-square',
            'tooltip'   => 'permissions.title',
            'showLink'  => true,
        ],
        'environment' => [
            'nextRoute' => 'settings',
            'uri'       => 'environment',
            'action'    => [EnvironmentController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-house-laptop',
            'tooltip'   => 'environment.title',
            'showLink'  => true,
            'form' => [
                [
                    'id' => 'main',
                    'rows' => [
                        [
                            [
                                'name'      => 'APP_LANGUAGE', 
                                'type'      => 'select', 
                                'label'     => 'environment.default_language',
                                'col'       => 'col-4 mb-3', 
                                'options'   => [
                                    'fr' => 'french', 
                                    'en' => 'english'
                                ]
                            ],
                            [
                                'name'  => 'APP_NAME', 
                                'label' => 'environment.application_name',
                                'col'   => 'col-8 mb-3', 
                                'help'  => 'environment.application_name_help'
                            ],
                        ],
                        [
                            [
                                'name'      => 'ENCRYPTION_KEY', 
                                'type'      => 'generated', 
                                'charset'   => 'alnum',
                                'label'     => 'environment.crypting_key', 
                                'help'      => 'environment.crypting_key_help'
                            ],
                            [
                                'name'      => 'ENCRYPTION_IV', 
                                'type'      => 'generated', 
                                'charset'   => 'digits',
                                'label'     => 'environment.init_crypting_vector', 
                                'help'      => 'environment.init_crypting_vector_help'
                            ],
                        ],
                        [
                            [
                                'name'  => 'ADMIN_LOGIN', 
                                'label' => 'environment.application_admin_id',
                                'help'  => 'environment.application_admin_id_help'
                            ],
                            [
                                'name'  => 'ADMIN_EMAIL', 
                                'label' => 'environment.application_admin_mail',
                                'help'  => 'environment.application_admin_mail_help'
                            ],
                        ],
                        [
                            [
                                'name'      => 'ADMIN_PASSWORD', 
                                'type'      => 'password', 
                                'confirmed' => true, 
                                'prefill'   => false,
                                'label'     => 'environment.application_admin_password',
                                'help'      => 'environment.application_admin_password_help', 
                                'help_html' => true
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'database' => [
            'nextRoute' => 'ldap',
            'uri'       => 'database',
            'action'    => [DatabaseController::class, 'getScreen'],
            'icon'      => 'fa-solid fa-database',
            'tooltip'   => 'database.title',
            'showLink'  => true,
            'notice'    => 'database.warning',
            'test'      => true,
            'form'      => [
                [
                    'rows'  => [
                        [
                            [
                                'name'  => 'DB_HOST', 
                                'label' => 'database.host', 
                                'col'   => 'col-4 mb-3',
                                'class' => 'test-connexion', 
                                'help'  => 'database.host_help'
                            ],
                            [
                                'name'  => 'DB_PORT', 
                                'type'  => 'number', 
                                'label' => 'database.port', 
                                'col'   => 'col-4 mb-3',
                                'class' => 'test-connexion', 
                                'help'  => 'database.port_help'
                            ],
                            [
                                'name'  => 'db_admin', 
                                'env'   => false, 
                                'label' => 'database.admin', 
                                'col'   => 'col-4 mb-3',
                                'class' => 'test-connexion'
                            ],
                        ],
                        [
                            [
                                'name'      => 'db_admin_password', 
                                'type'      => 'password', 
                                'confirmed' => true, 
                                'env'       => false,
                                'label'     => 'database.admin_password', 
                                'col'       => 'col-4 mb-3', 
                                'class'     => 'test-connexion'
                            ],
                            [
                                'type'      => 'button', 
                                'label'     => 'check', 
                                'btn'       => 'btn-success',
                                'onclick'   => 'checkConnexion()', 
                                'col'       => 'col-4 text-end'
                            ],
                        ],
                        [
                            [
                                'name'  => 'DB_DATABASE', 
                                'label' => 'database.db'],
                            [
                                'name'  => 'DB_USERNAME', 
                                'label' => 'database.username', 
                                'help'  => 'database.username_help'
                            ],
                        ],
                        [
                            [   
                                'name'      => 'DB_PASSWORD', 
                                'type'      => 'password', 
                                'confirmed' => true, 
                                'label'     => 'database.password'
                            ],
                        ],
                    ],
                ],
                [
                    'id'    => 'options', 
                    'class' => 'mt-2',
                    'rows'  => [
                        [
                            [
                                'name'      => 'FILL_DATABASE', 
                                'type'      => 'checkbox', 
                                'env'       => false,
                                'label'     => 'database.fill_with_data', 
                                'required'  => false
                            ],
                        ],
                    ],
                ],
            ],
        ],
        'mail' => [
            'nextRoute'         => 'final',
            'uri'               => 'mail',
            'action'            => [MailController::class, 'getScreen'],
            'icon'              => 'fa-solid fa-envelopes-bulk',
            'tooltip'           => 'mail.title',
            'showLink'          => true,
            'test'              => true,
            'message_position'  => 'inline',
            'form'              => [
                [
                    'id' => 'main',
                    'rows' => [
                        [
                            [
                                'name'  => 'MAIL_MAILER', 
                                'label' => 'mail.mailer', 
                                'col'   => 'col-4 mb-3', 
                                'help'  => 'mail.mailer_help'
                            ],
                            [
                                'name'  => 'MAIL_HOST',
                                'label' => 'mail.host', 
                                'col'   => 'col-4 mb-3', 
                                'help'  => 'mail.host_help'
                            ],
                            [
                                'name'  => 'MAIL_PORT', 
                                'type'  => 'number', 
                                'label' => 'mail.port', 
                                'col'   => 'col-4 mb-3',
                                'help'  => 'mail.port_help'
                            ],
                        ],
                        [
                            [
                                'name'  => 'MAIL_FROM_ADDRESS', 
                                'label' => 'mail.from_address', 
                                'col'   => 'col-4 mb-3'
                            ],
                            [
                                'name'      => 'MAIL_FROM_NAME', 
                                'label'     => 'mail.from_name', 
                                'required'  => false,
                                'col'       => 'col-4 mb-3', 
                                'help'      => 'mail.from_name_help'
                            ],
                            [
                                'name'  => 'MAIL_DEBUG_TO', 
                                'label' => 'mail.debug_to', 
                                'col'   => 'col-4 mb-3',
                                'help'  => 'mail.debug_to_help'
                            ],
                        ],
                        [
                            [
                                'type'  => 'alert', 
                                'level' => 'warning', 
                                'label' => 'mail.admin_help'
                            ],
                        ],
                        [
                            [
                                'name'      => 'MAIL_USERNAME', 
                                'label'     => 'mail.username', 
                                'required'  => false, 
                                'col'       => 'col-3 mb-3'
                            ],
                            [
                                'name'      => 'MAIL_PASSWORD', 
                                'type'      => 'password', 
                                'confirmed' => true, 
                                'required'  => false,
                                'label'     => 'mail.password', 
                                'col'       => 'col-3 mb-3'
                            ],
                            [
                                'name'      => 'MAIL_ENCRYPTION', 
                                'label'     => 'mail.encryption', 
                                'required'  => false, 
                                'col'       => 'col-3 mb-3'
                            ],
                        ],
                        [
                            [
                                'type'      => 'button', 
                                'label'     => 'check', 
                                'btn'       => 'btn-success', 
                                'onclick'   => 'checkConnexion()'
                            ],
                        ],
                    ],
                ],
            ],
        ],

        // ----- Vos étapes personnalisées : ajoutez simplement des entrées ici -----
        //     'key'    => [
        //          'uri'    => 'license',
        //          'action' => [\App\Http\Controllers\Installer\LicenseController::class, 'show'],
        //          'icon'   => 'database', // ou votre propre classe d'icône
        //      ],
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

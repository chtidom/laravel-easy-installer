<?php

return [

    /**
     *
     * Shared translations.
     *
     */
    
    'compulsory_fields' => "Champs obligatoires",
    'english' => "Anglais",
    'finish' => 'Installer',
    'fix_the_errors' => 'Merci de corriger les erreurs et de cliquer sur',
    'french' => "Français",
    'generate' => 'Générer',
    'next' => 'Suivant',
    'title' => 'Installeur de CFMS',


    /**
     *
     * Home page translations.
     *
     */
    'welcome' => [
        'message' => "Le projet CFMS sert à gérer des plateaux de matériels scientifiques<br>et les réservations des matériels par des utilisateurs qualifiés, déclarés dans un serveur LDAP. 
						<br><br>C'est un ensemble de 4 composants principaux : <ul><li>un client JAVA de comptage à installer sur les ordinateurs,</li><li>un serveur LDAP,</li><li>une application Web d'administration basée sur Laravel 10 & livewire 2</li> <li>et l'application web de réservation, dérivée du projet PHP OpenSource LibreBooking.</li></ul></p>",
        'title'   => 'Bienvenue dans l’installeur de CFMS',
    ],


    /**
     *
     * Requirements page translations.
     *
     */
    'requirements' => [
        'php_extensions' => "Extensions PHP",
        'title' => 'Prérequis PHP'
    ],


    /**
     *
     * Permissions page translations.
     *
     */
    'permissions' => [
        'checkPermissionAgain' => 'Vérifier les permissions',
        'title' => 'Permissions',
    ],


    /**
     *
     * Environment page translations.
     *
     */
    'environment' => [
        'application_admin_id' => "Identifiant de l'administrateur",
        'application_admin_id_help' => 'Sera enregistré comme administrateur dans les bases de données CFMS & réservation',
        "application_admin_mail" => "Mail de l'administrateur",
        "application_admin_mail_help" => "Doit être un mail valide",
        "application_admin_password" => "Mot de passe de l'administrateur",
        "application_admin_password_confirmation" => "Confirmation du mot de passe de l'administrateur",
        "application_admin_password_help" => "Sera crypté dans le fichier de configuration par AES-128-CTR.<br>Le mot de passe doit contenir<ul><li>au moins 8 caractères</li><li>au moins une lettre minuscule</li>
            <li>au moins une lettre majuscule</li><li>au moins un chiffre</li><li>au moins un symbole parmi @$!%*#?&^-</li></ul>",
        'application_name' => "Nom",
        'application_name_help' => "Affiché sur le site et utilisé pour envoyer mails et factures",
        'crypting_key' => "Clé de cryptage",
        "crypting_key_help" => "16 caractères alphanumériques",
        'default_language' => "Langue par défaut", 
        'errors' => 'Impossible d’enregistrer le fichier .env, il faut que vous le créiez manuellement.',
        'init_crypting_vector' => "Vecteur d'initialisation de cryptage",
        "init_crypting_vector_help" => "16 chiffres",
        'save' => 'Enregistrer .env',
        'success' => 'Votre fichier .env a été sauvegardé.',
        'title' => "Paramètres de l'application",
    ],

    /**
     *
     * Database page translations.
     *
     */
    'database' => [
        'admin'                         => "Administrateur du serveur",
        'admin_password'                => "Mot de passe de l'administrateur du serveur",
        'admin_password_confirmation'   => "Confirmation du mot de passe",
        'booked'                        => "Booked",
        'booked_db'                     => "Nom de la base de données",
        'booked_password'               => "Mot de passe de l'utilisateur de la base de données",
        'booked_password_confirmation'  => "Confirmation du mot de passe",
        'booked_username'               => "Nom de l'utilisateur de la base de données",
        'booked_username_help'          => "Eviter root (dangereux)",
        'cfms'                          => "Application CFMS",
        'cfms_db'                       => "Nom de la base de données",
        'cfms_password'                 => "Mot de passe de l'utilisateur de la base de données",
        'cfms_password_confirmation'    => "Confirmation du mot de passe",
        'cfms_username'                 => "Nom de l'utilisateur de la base de données",
        'cfms_username_help'            => "Eviter root (dangereux)",
        'errors'                        => 'Impossible d’enregistrer le fichier .env, il faut que vous le modifiez manuellement.',
        'fill_with_data'                => "Remplir les bases de données avec un jeu de test",
        'host'                          => "Hôte du serveur",
        'host_help'                     => "Ex:localhost",
        'port'                          => "Port du serveur",
        'port_help'                     => "Ex:3306",
        'server'                        => "Serveur",
        'success'                       => 'Votre fichier .env a été sauvegardé.',
        'title'                         => 'Bases de données',
        'warning'                       => "Assurez-vous de posséder l'accès administrateur de ce serveur"
    ],

    /**
     *
     * LDAP page translations.
     *
     */
    'ldap' => [
        'admin_password'                => "Mot de passe de l'administrateur",
        'admin_password_confirmation'   => "Confirmation du mot de passe",
        'admin_username'                => "Nom de l'administrateur",
        'admin_username_help'           => "Laisser vide les champs suivants pour autoriser les appels anonymes",
        'basename'                      => 'Nom de base',
        'group'                         => 'Groupe',
        'host'                          => "Adresse du serveur",
        'port'                          => "Port du serveur",
        'protocol'                      => "Protocole",
        'title'                         => 'Serveur LDAP',
        'version'                       => 'Version du protocole'
    ],

    /**
     *
     * Mail page translations.
     *
     */
    'mail' => [
        'title' => 'Serveur mail',
    ],


    /**
     *
     * Final page translations.
     *
     */
    'final' => [
        'exit' => 'Cliquez ici pour quitter',
        'finished' => 'L’application a été installée avec succès.',
        'title' => 'Terminé',
    ],
];

<?php

return [

    /**
     *
     * Shared translations.
     *
     */
    
    'check' => 'Vérifier la connexion',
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
     * Settings page translations.
     *
     */
    'settings' => [
        'billing_min_booking' => "Durée minimum d'une réservation",
        'billing_mode' => "Mode de facturation",
        'billing_mode_consumption' => "Consommation",
        'billing_mode_reservation' => "Réservation",
        'delay_min_tariff' => "Etiquette prix réduit après durée",
        'delay_reduction_factor' => "Facteur de réduction",
        'delay_reduction_factor_help' => "Le montant sera divisé par",
        'delay_start' => "Durée donnant droit au prix réduit",
        "java_client" => [
            "delay_before_logout" => "Délai entre 2 sessions (s)",
            "delay_before_logout_help" => "2 sessions ouvertes dans ce laps de temps seront identiques",
            "time_to_select_credit" => "Temps accordé pour choisir ses crédits (s)",
            "time_to_select_credit_help" => "Temps après lequel le client coupera la session",
            "title" => "Client Java",
            "transaction_interval" => "Durée d'une transaction (min)",
            "transaction_interval_help" => "Intervalle entre 2 connexions à l'API CFMS",
        ],
        'reduced_prices' => "L'application est fournie avec 2 \"étiquettes\" de prix réduits. La première pour le travail de nuit et le week-end, la seconde après une durée.",
        'reservation_default_language' => "Langue par défaut",
        'reservation_default_timezone' => "Fuseau horaire par défaut",
        'show_disabled_menus' => "Afficher les menus désactivés ?",
        'timelapse_end' => "Fin de la période à prix réduit",
        'timelapse_end_help' => "Finit tous les jours ouvrés à",
        'timelapse_reduction_factor' => "Facteur de réduction",
        'timelapse_reduction_factor_help' => "Le montant sera divisé par",
        'timelapse_start' => "Début de la période à prix réduit",
        'timelapse_start_help' => "Commence tous les jours ouvrés à",
        "timelapse_tariff" => "Etiquette période à tarif réduit",
        'title' => "Réglages de l'application",
    ],

    /**
     *
     * Database page translations.
     *
     */
    'database' => [
        'admin'                         => "Administrateur",
        'admin_password'                => "Mot de passe de l'administrateur",
        'admin_password_confirmation'   => "Confirmation du mot de passe",
        'booked'                        => "Application Booked",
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
        'created'                       => "Les bases de données ont été créées",
        'errors'                        => 'Impossible d’enregistrer le fichier .env, il faut que vous le modifiez manuellement.',
        'fill_with_data'                => "Remplir les bases de données avec un jeu de test",
        'host'                          => "Hôte",
        'host_help'                     => "Ex:localhost",
        'port'                          => "Port",
        'port_help'                     => "Ex:3306",
        "seeded"                        => "Les bases de données ont été remplies avec le jeu de test",
        'server'                        => "Serveur",
        'success'                       => 'Votre fichier .env a été sauvegardé.',
        "test_not_possible"             => "Test impossible sans l'intégralité des données serveur",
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
        'fill_in_all_required_fields'   => "Merci de remplir tous les champs obligatoires",
        'group'                         => 'Groupe',
        'host'                          => "Adresse du serveur",
        "ignore_certificat"             => "Ne pas vérifier les certificats TLS ?",
        'port'                          => "Port du serveur",
        'protocol'                      => "Protocole",
        "test_not_possible"             => "Test impossible",
        'title'                         => 'Serveur LDAP',
        'version'                       => 'Version du protocole'
    ],

    /**
     *
     * Mail page translations.
     *
     */
    'mail' => [
        'admin_help' => "Laisser vide les champs suivants pour autoriser la connexion anonyme",
        'debug_to' => "Email de debug envoyé à",
        'debug_to_help' => "Notamment les résultats des crons",
        "encryption" => "Cryptage",
        'from_address' => "Adresse de l'envoyeur",
        'from_name' => "Nom de l'envoyeur",
        'from_name_help' => "Si vide, le nom de l'application sera utilisé",
        'host' => "Hôte",
        'host_help' => "",
        'mailer' => 'Service de mail',
        'mailer_help' => 'ex: smtp',
        "password" => "Mot de passe",
        'password_confirmation' => "Confirmation du mot de passe",
        'port' => "Port",
        'port_help' => "ex: 1025",
        'title' => 'Serveur mail',
        'username' => "Nom de l'utilisateur",
    ],


    /**
     *
     * Final page translations.
     *
     */
    'final' => [
        'complete' => "Compléter",
        'exit' => 'Cliquez ici pour quitter',
        'finished' => "L'application a été installée avec succès.<br>Vous allez être redirigé dans quelques secondes.",
        'not_finished' => "L’application n'a pas pu être installée.<br>Il y encore des étapes à compléter.<br>Vous allez être redirigé dans quelques secondes.",
        'title' => "Bilan de l'installation",
    ],
];

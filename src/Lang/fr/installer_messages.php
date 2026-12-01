<?php

return [

    /**
     *
     * Shared translations.
     *
     */
    'title' => 'Installeur de CFMS',
    'next' => 'Suivant',
    'finish' => 'Installer',
    'fix_the_errors' => 'Merci de corriger les erreurs et de cliquer sur',


    /**
     *
     * Home page translations.
     *
     */
    'welcome' => [
        'title'   => 'Bienvenue dans l’installeur de CFMS',
        'message' => "Le projet CFMS sert à gérer des plateaux de matériels scientifiques et les réservations des matériels par des utilisateurs qualifiés, déclarés dans un serveur LDAP. 
						<br><br>C'est un ensemble de 4 composants principaux : <ul><li>un client JAVA de comptage à installer sur les ordinateurs,</li><li>un serveur LDAP,</li><li>une application Web d'administration basée sur Laravel 10 & livewire 2</li> <li>et l'application web de réservation, dérivée du projet PHP OpenSource LibreBooking.</li></ul></p>",
    ],


    /**
     *
     * Requirements page translations.
     *
     */
    'requirements' => [
        'title' => 'Prérequis PHP',
        'php_extensions' => "Extensions PHP"
    ],


    /**
     *
     * Permissions page translations.
     *
     */
    'permissions' => [
        'title' => 'Permissions',
        'checkPermissionAgain' => 'Vérifier les permissions'
    ],


    /**
     *
     * Environment page translations.
     *
     */
    'environment' => [
        'title' => 'Paramètres d’environnement',
        'save' => 'Enregistrer .env',
        'success' => 'Votre fichier .env a été sauvegardé.',
        'errors' => 'Impossible d’enregistrer le fichier .env, il faut que vous le créiez manuellement.',
    ],

    /**
     *
     * Database page translations.
     *
     */
    'database' => [
        'title' => 'Bases de données',
    ],

    /**
     *
     * LDAP page translations.
     *
     */
    'ldap' => [
        'title' => 'Serveur LDAP',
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
        'title' => 'Terminé',
        'finished' => 'L’application a été installée avec succès.',
        'exit' => 'Cliquez ici pour quitter',
    ],
];

<?php

include 'functions.php';

Route::group([
    'prefix'     => 'install',
    'as'         => 'LaravelInstaller::',
    'middleware' => ['web', 'install'],
], function () {

    // Étapes visibles dans la barre de progression
    foreach (config('installer.steps', []) as $step) {
        Route::get($step['uri'], $step['action'])
            ->name($step['key']);
    }

    // Routes annexes (soumissions, finalisation, etc.)
    foreach (config('installer.extra_routes', []) as $route) {
        $method = $route['method'] ?? 'get';
        $r = Route::{$method}($route['uri'], $route['action'])->name($route['key']);

        if (! empty($route['middleware'])) {
            $r->middleware($route['middleware']);
        }
    }
});
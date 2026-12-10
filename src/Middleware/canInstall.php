<?php

namespace Chtidom\LaravelEasyInstaller\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Class canInstall
 * @package Chtidom\LaravelEasyInstaller\Middleware
 */

class canInstall
{
    protected array $except = [
        'install',
        'install/*',
        '*/install',
        '*/install/*',
    ];

    public function handle(Request $request, Closure $next)
    {
        // App installée : on ne bloque rien, le site tourne normalement
        // Routes d'installation : toujours accessibles tant que non installé
        if ($this->alreadyInstalled() || $this->shouldPassThrough($request)) {
            return $next($request);
        }

        return redirect()->route('LaravelInstaller::welcome');
    }

    public function alreadyInstalled(): bool
    {
        return File::exists(storage_path('installed'));
    }

    protected function shouldPassThrough(Request $request): bool
    {
        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return true;
            }
        }

        return false;
    }
}
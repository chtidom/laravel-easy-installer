<?php

namespace Chtidom\LaravelEasyInstaller\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

/**
 * Class canInstall
 * @package Chtidom\LaravelEasyInstaller\Middleware
 */

class canReInstall
{
    protected array $except = [
        'install',
        'install/*',
        '*/install',
        '*/install/*',
    ];

    public function handle(Request $request, Closure $next)
    {
        if (! File::exists(storage_path('installed'))) {
            return $next($request);
        }

        foreach ($this->except as $pattern) {
            if ($request->is($pattern)) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
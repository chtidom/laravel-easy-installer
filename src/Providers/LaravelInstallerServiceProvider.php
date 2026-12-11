<?php

namespace Chtidom\LaravelEasyInstaller\Providers;

use Chtidom\LaravelEasyInstaller\Helpers\DatabaseManager;
use Chtidom\LaravelEasyInstaller\Helpers\EnvironmentManager;
use Chtidom\LaravelEasyInstaller\Middleware\canInstall;
use Chtidom\LaravelEasyInstaller\Middleware\canReinstall;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;

class LaravelInstallerServiceProvider extends ServiceProvider
{
    /**
     * Indicates if loading of the provider is deferred.
     *
     * @var bool
     */
    protected $defer = false;

    /**
     * Register the service provider.
     *
     * @return void
     */
    public function register()
    {
        $this->publishFiles();
        $this->mergeConfigFrom(__DIR__.'/../Config/installer.php', 'installer');

        $this->app->bind(EnvironmentManager::class, function ($app) {
            $class = config('installer.environment_manager', 'App\\Installer\\EnvironmentManager');
 
            if (!class_exists($class)) {
                $class = EnvironmentManager::class;
            }
 
            // build() et non make(), pour éviter une récursion sur ce binding
            return $app->build($class);
        });

        $this->app->bind(DatabaseManager::class, function ($app) {
            $class = config('installer.database_manager', 'App\\Installer\\DatabaseManager');
 
            if (!class_exists($class)) {
                $class = DatabaseManager::class;
            }
 
            // build() et non make(), pour éviter une récursion sur ce binding
            return $app->build($class);
        });

        include __DIR__ . '/../routes.php';
    }

    /**
     * Bootstrap the application events.
     *
     * @param \Illuminate\Routing\Router $router
     * @return void
     */
    public function boot(Router $router)
    {
        $this->publishFiles();
        $this->loadTranslationsFrom(__DIR__.'/../Lang', 'installer');
        $this->loadViewsFrom(__DIR__.'/../Views', 'installer');
        $router->middlewareGroup('install', [canInstall::class]);

        // Pile globale : s'applique à TOUTES les requêtes
        $kernel = $this->app->make(HttpKernel::class);
        $kernel->pushMiddleware(canInstall::class); // bloque tout si non installé et redirige vers /install
        $kernel->pushMiddleware(canReinstall::class);  // ferme /install si installé et redirige vers /
    }

    /**
     * Publish config file for the installer.
     *
     * @return void
     */
    protected function publishFiles()
    {
        $this->publishes([
            __DIR__.'/../Stubs/EnvironmentManager.stub' => app_path('Installer/EnvironmentManager.php'),
        ], 'installer-environment');

        $this->publishes([
            __DIR__.'/../Stubs/DatabaseManager.stub' => app_path('Installer/DatabaseManager.php'),
        ], 'installer-database');

        $this->publishes([
            __DIR__.'/../Config/installer.php' => config_path('installer.php'),
        ], 'installer-config');

        $this->publishes([
            __DIR__.'/../assets' => public_path('installer'),
        ], 'installer-assets');

        $this->publishes([
            __DIR__.'/../Views' => resource_path('views/vendor/installer'),
        ], 'installer-views');

        $this->publishes([
            __DIR__.'/../Lang' => $this->app->langPath('vendor/installer'),
        ], 'installer-lang');
    }
}

<?php

namespace Chtidom\LaravelEasyInstaller\Providers;

use Illuminate\Routing\Router;
use Illuminate\Support\ServiceProvider;
use Chtidom\LaravelEasyInstaller\Middleware\canInstall;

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
        $this->loadTranslationsFrom(__DIR__.'/../Lang', 'installer');
        $this->loadViewsFrom(__DIR__.'/../Views', 'installer');
        $router->middlewareGroup('install', [canInstall::class]);
    }

    /**
     * Publish config file for the installer.
     *
     * @return void
     */
    protected function publishFiles()
    {
        $this->publishes([
            __DIR__.'/../Config/installer.php' => config_path('installer.php'),
        ], 'installer-config');

        $this->publishes([
            __DIR__.'/../assets' => public_path('installer'),
        ], 'public');

        $this->publishes([
            __DIR__.'/../Views' => resource_path('views/vendor/installer'),
        ], 'installer-views');

        $this->publishes([
            __DIR__.'/../Lang' => $this->app->langPath('vendor/installer'),
        ], 'installer-lang');
    }
}

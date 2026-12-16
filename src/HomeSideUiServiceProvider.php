<?php

namespace HomeSide\NativeUi;

use HomeSide\NativeUi\Console\DoctorCommand;
use HomeSide\NativeUi\Console\InstallAssetsCommand;
use HomeSide\NativeUi\Support\Components;
use Illuminate\Support\ServiceProvider;
use Native\Mobile\Edge\ComponentRegistry;

final class HomeSideUiServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/homeside-ui.php',
            'homeside-ui',
        );
    }

    public function boot(): void
    {
        $this->loadViewsFrom(
            __DIR__.'/../resources/views',
            'homeside-ui',
        );

        ComponentRegistry::components(Components::map());

        if ($this->app->runningInConsole()) {
            $this->commands([
                DoctorCommand::class,
                InstallAssetsCommand::class,
            ]);

            $this->publishes([
                __DIR__.'/../config/homeside-ui.php' => config_path('homeside-ui.php'),
            ], 'homeside-ui-config');
        }
    }
}
